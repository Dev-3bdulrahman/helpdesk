<?php

namespace Dev3bdulrahman\Helpdesk\Listeners;

use App\Services\AuditLogService;
use Dev3bdulrahman\Helpdesk\Events\TicketReplied;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class LogTicketReply implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        private AuditLogService $auditLogService,
    ) {}

    /**
     * Handle the TicketReplied event.
     */
    public function handle(TicketReplied $event): void
    {
        try {
            $this->auditLogService->log(
                action: 'ticket_replied',
                companyId: $event->companyId,
                userId: $event->userId,
                model: $event->reply,
                oldValues: null,
                newValues: [
                    'ticket_id' => $event->ticket->id,
                    'ticket_number' => $event->ticket->ticket_number,
                    'reply_id' => $event->reply->id,
                ],
            );
        } catch (\Throwable $e) {
            Log::error('LogTicketReply: Failed to log ticket reply.', [
                'error' => $e->getMessage(),
                'ticket_id' => $event->ticket->id ?? null,
                'reply_id' => $event->reply->id ?? null,
                'user_id' => $event->userId ?? null,
            ]);
        }
    }
}
