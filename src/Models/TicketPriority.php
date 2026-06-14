<?php

namespace Dev3bdulrahman\Helpdesk\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketPriority extends Model
{
    use BelongsToCompany;

    protected $table = 'hd_priorities';

    protected $fillable = [
        'company_id',
        'name',
        'color',
        'sla_hours',
        'status',
        'respond_within_hours',
        'resolve_within_hours',
    ];

    /**
     * Get tickets under this priority.
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'priority_id');
    }
}
