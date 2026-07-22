<?php

namespace Dev3bdulrahman\Helpdesk\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketCategory extends Model
{
    use BelongsToCompany, SoftDeletes;

    protected $table = 'hd_categories';

    protected $fillable = [
        'company_id',
        'name',
        'color',
        'status',
        'description',
    ];

    /**
     * Get tickets under this category.
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'category_id');
    }
}
