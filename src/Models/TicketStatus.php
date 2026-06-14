<?php

namespace Dev3bdulrahman\Helpdesk\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketStatus extends Model
{
    use BelongsToCompany;

    protected $table = 'hd_statuses';

    protected $fillable = [
        'company_id',
        'name',
        'color',
        'is_closed',
        'is_default',
    ];

    /**
     * Get tickets under this status.
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'status_id');
    }
}
