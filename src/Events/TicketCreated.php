<?php

namespace Dev3bdulrahman\Helpdesk\Events;

use Dev3bdulrahman\Helpdesk\Models\Ticket;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TicketCreated
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Ticket $ticket,
        public int $userId,
        public int $companyId,
    ) {}
}
