<?php

namespace Dev3bdulrahman\Helpdesk\Events;

use Dev3bdulrahman\Helpdesk\Models\Ticket;
use Dev3bdulrahman\Helpdesk\Models\TicketReply;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TicketReplied
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public TicketReply $reply,
        public Ticket $ticket,
        public int $userId,
        public int $companyId,
    ) {}
}
