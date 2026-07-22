<?php

namespace Dev3bdulrahman\Helpdesk\Services;

use Dev3bdulrahman\Helpdesk\Models\EmailAccount;
use Dev3bdulrahman\Helpdesk\Models\Ticket;
use Dev3bdulrahman\Helpdesk\Models\TicketCategory;
use Dev3bdulrahman\Helpdesk\Models\TicketPriority;
use Dev3bdulrahman\Helpdesk\Models\TicketStatus;
use Dev3bdulrahman\Helpdesk\Services\HelpdeskService;
use Illuminate\Support\Facades\Log;

class EmailTicketService
{
    protected HelpdeskService $helpdeskService;

    public function __construct(HelpdeskService $helpdeskService)
    {
        $this->helpdeskService = $helpdeskService;
    }

    public function fetchEmails(int $accountId): array
    {
        $account = EmailAccount::findOrFail($accountId);
        $emails = [];

        try {
            $mailbox = imap_open(
                "{{$account->host}:{$account->port}/{$account->encryption}}INBOX",
                $account->username,
                decrypt($account->password)
            );

            if (!$mailbox) {
                Log::error('EmailTicket: Failed to connect to IMAP', ['host' => $account->host, 'error' => imap_last_error()]);
                return [];
            }

            $unseen = imap_search($mailbox, 'UNSEEN');

            if ($unseen) {
                foreach ($unseen as $msgNo) {
                    $header = imap_headerinfo($mailbox, $msgNo);
                    $body = imap_fetchbody($mailbox, $msgNo, 1);

                    if ($body) {
                        $emails[] = [
                            'from' => $header->from[0]->mailbox . '@' . $header->from[0]->host,
                            'from_name' => $header->from[0]->personal ?? '',
                            'subject' => $header->subject ?? '(No Subject)',
                            'body' => $this->decodeBody($body, $header),
                            'date' => $header->udate ?? time(),
                            'message_id' => $header->message_id ?? '',
                        ];
                    }
                }
            }

            imap_close($mailbox);
        } catch (\Exception $e) {
            Log::error('EmailTicket: IMAP fetch error', ['account' => $accountId, 'error' => $e->getMessage()]);
        }

        return $emails;
    }

    public function createTicketFromEmail(array $emailData, int $companyId): ?Ticket
    {
        try {
            $defaultCategory = TicketCategory::where('company_id', $companyId)->first();
            $defaultPriority = TicketPriority::where('company_id', $companyId)->first();
            $defaultStatus = TicketStatus::where('company_id', $companyId)->where('is_default', true)->first()
                ?? TicketStatus::where('company_id', $companyId)->where('is_closed', false)->first();

            $ticketData = [
                'company_id' => $companyId,
                'subject' => mb_substr($emailData['subject'], 0, 255),
                'description' => mb_substr($emailData['body'], 0, 65535),
                'category_id' => $defaultCategory?->id ?? 1,
                'priority_id' => $defaultPriority?->id ?? 1,
                'status_id' => $defaultStatus?->id ?? 1,
            ];

            $ticket = $this->helpdeskService->createTicket($ticketData);

            Log::info('EmailTicket: Created ticket from email', [
                'ticket' => $ticket->ticket_number,
                'from' => $emailData['from'],
                'subject' => $emailData['subject'],
            ]);

            return $ticket;
        } catch (\Exception $e) {
            Log::error('EmailTicket: Failed to create ticket from email', [
                'error' => $e->getMessage(),
                'subject' => $emailData['subject'] ?? '',
            ]);
            return null;
        }
    }

    public function checkEmailAccounts(?int $companyId = null): array
    {
        $query = EmailAccount::where('is_active', true);

        if ($companyId) {
            $query->where('company_id', $companyId);
        }

        $accounts = $query->get();
        $results = [];

        foreach ($accounts as $account) {
            try {
                $emails = $this->fetchEmails($account->id);
                $created = 0;

                foreach ($emails as $email) {
                    $ticket = $this->createTicketFromEmail($email, $account->company_id);
                    if ($ticket) {
                        $created++;
                    }
                }

                $results[] = [
                    'account' => $account->email,
                    'fetched' => count($emails),
                    'created' => $created,
                ];

                $account->update(['last_fetched_at' => now()]);
            } catch (\Exception $e) {
                Log::error('EmailTicket: Account check error', [
                    'account' => $account->id,
                    'error' => $e->getMessage(),
                ]);

                $results[] = [
                    'account' => $account->email,
                    'error' => $e->getMessage(),
                ];
            }
        }

        return $results;
    }

    protected function decodeBody(string $body, object $header): string
    {
        $encoding = $header->ContentTransferEncoding ?? '';

        return match (strtolower($encoding)) {
            'base64' => base64_decode($body),
            'quoted-printable' => quoted_printable_decode($body),
            default => $body,
        };
    }
}
