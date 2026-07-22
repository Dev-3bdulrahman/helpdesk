<?php

namespace Dev3bdulrahman\Helpdesk\Listeners;

use Dev3bdulrahman\Helpdesk\Events\TicketCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendTicketNotification implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Handle the TicketCreated event.
     */
    public function handle(TicketCreated $event): void
    {
        try {
            $ticket = $event->ticket;

            // Notify the assigned agent if exists
            if ($ticket->user_id) {
                $agent = $ticket->agent;

                if ($agent) {
                    $agent->notify(
                        new \Illuminate\Notifications\DatabaseNotification([
                            'type' => 'ticket_created',
                            'title' => __('hd::hd.new_ticket_assigned'),
                            'message' => __('hd::hd.new_ticket_assigned_message', [
                                'ticket' => $ticket->subject,
                                'number' => $ticket->ticket_number,
                            ]),
                            'ticket_id' => $ticket->id,
                            'company_id' => $event->companyId,
                        ])
                    );
                }
            }
        } catch (\Throwable $e) {
            Log::error('SendTicketNotification: Failed to send notification.', [
                'error' => $e->getMessage(),
                'ticket_id' => $event->ticket->id ?? null,
                'user_id' => $event->userId ?? null,
            ]);
        }
    }
}
