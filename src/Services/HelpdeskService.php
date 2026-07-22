<?php

namespace Dev3bdulrahman\Helpdesk\Services;

use Dev3bdulrahman\Helpdesk\Models\Ticket;
use Dev3bdulrahman\Helpdesk\Models\TicketCategory;
use Dev3bdulrahman\Helpdesk\Models\TicketPriority;
use Dev3bdulrahman\Helpdesk\Models\TicketStatus;
use Dev3bdulrahman\Helpdesk\Models\TicketReply;
use Dev3bdulrahman\Helpdesk\Models\CannedResponse;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HelpdeskService
{
    /**
     * Create a new ticket with automatic number generation and SLA deadline calculation.
     */
    public function createTicket(array $data): Ticket
    {
        return DB::transaction(function () use ($data) {
            $companyId = $data['company_id'] ?? 1;

            // Generate ticket number TCK-YYYYMMDD-XXXX
            $datePrefix = 'TCK-' . date('Ymd');
            $latestTicket = Ticket::where('company_id', $companyId)
                ->where('ticket_number', 'like', $datePrefix . '-%')
                ->latest('id')
                ->first();

            $sequence = 1;
            if ($latestTicket) {
                $parts = explode('-', $latestTicket->ticket_number);
                $lastSeq = (int) end($parts);
                $sequence = $lastSeq + 1;
            }
            $ticketNumber = $datePrefix . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);

            // Calculate SLA deadline based on priority if not manually provided
            $slaDeadline = $data['sla_deadline'] ?? null;
            if (!$slaDeadline && isset($data['priority_id'])) {
                $priority = TicketPriority::find($data['priority_id']);
                if ($priority) {
                    $hours = $priority->resolve_within_hours ?? $priority->sla_hours;
                    if ($hours > 0) {
                        $slaDeadline = Carbon::now()->addHours($hours);
                    }
                }
            }

            // Get default open status if status_id not provided
            $statusId = $data['status_id'] ?? null;
            if (!$statusId) {
                $defaultStatus = TicketStatus::where('company_id', $companyId)
                    ->where('is_closed', false)
                    ->first();
                $statusId = $defaultStatus ? $defaultStatus->id : 1;
            }

            return Ticket::create([
                'company_id'    => $companyId,
                'ticket_number' => $ticketNumber,
                'customer_id'   => $data['customer_id'] ?? null,
                'user_id'       => $data['user_id'] ?? null, // Assigned agent
                'category_id'   => $data['category_id'],
                'priority_id'   => $data['priority_id'],
                'status_id'     => $statusId,
                'subject'       => $data['subject'],
                'description'   => $data['description'],
                'sla_deadline'  => $slaDeadline,
            ]);
        });
    }

    /**
     * Add reply to a ticket and automatically switch status if needed.
     */
    public function addReply(Ticket $ticket, array $data): TicketReply
    {
        return DB::transaction(function () use ($ticket, $data) {
            $reply = TicketReply::create([
                'ticket_id'   => $ticket->id,
                'user_id'     => $data['user_id'] ?? null,
                'customer_id' => $data['customer_id'] ?? null,
                'message'     => $data['message'],
            ]);

            // Update ticket status if provided
            if (isset($data['status_id'])) {
                $ticket->update(['status_id' => $data['status_id']]);
            } else {
                // If agent replied, set status to awaiting customer (or active open status if not closed)
                if (isset($data['user_id'])) {
                    $awaitingStatus = TicketStatus::where('company_id', $ticket->company_id)
                        ->where('name', 'like', '%waiting%')
                        ->orWhere('name', 'like', '%بانتظار%')
                        ->first();
                    if ($awaitingStatus) {
                        $ticket->update(['status_id' => $awaitingStatus->id]);
                    }
                }
            }

            return $reply;
        });
    }

    /**
     * Submit customer feedback/rating.
     */
    public function rateTicket(Ticket $ticket, int $rating, ?string $feedback = null): Ticket
    {
        // Enforce rating bounds 1-5
        $rating = max(1, min(5, $rating));

        $ticket->update([
            'rating'   => $rating,
            'feedback' => $feedback,
        ]);

        return $ticket;
    }

    /**
     * Assign ticket to an agent.
     */
    public function assignTicket(Ticket $ticket, ?int $userId): Ticket
    {
        $ticket->update(['user_id' => $userId]);
        return $ticket;
    }
}
