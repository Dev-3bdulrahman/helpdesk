<?php

namespace Dev3bdulrahman\Helpdesk\Policies;

use App\Models\User;
use Dev3bdulrahman\Helpdesk\Models\Ticket;

class TicketPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('helpdesk.tickets.view');
    }

    public function view(User $user, Ticket $ticket): bool
    {
        return $user->can('helpdesk.tickets.view') && $ticket->company_id === $user->company_id;
    }

    public function create(User $user): bool
    {
        return $user->can('helpdesk.tickets.create');
    }

    public function update(User $user, Ticket $ticket): bool
    {
        return $user->can('helpdesk.tickets.update') && $ticket->company_id === $user->company_id;
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        return $user->can('helpdesk.tickets.delete') && $ticket->company_id === $user->company_id;
    }

    public function assign(User $user, Ticket $ticket): bool
    {
        return $user->can('helpdesk.tickets.assign') && $ticket->company_id === $user->company_id;
    }
}
