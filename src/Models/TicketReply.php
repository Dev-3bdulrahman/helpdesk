<?php

namespace Dev3bdulrahman\Helpdesk\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Dev3bdulrahman\Crm\Models\Customer;
use App\Models\User;

class TicketReply extends Model
{
    protected $table = 'hd_ticket_replies';

    protected $fillable = [
        'ticket_id',
        'user_id',
        'customer_id',
        'message',
    ];

    /**
     * Get associated ticket.
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    /**
     * Get replying user (agent/staff).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get replying customer.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
