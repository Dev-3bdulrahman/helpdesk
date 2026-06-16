<?php

namespace Dev3bdulrahman\Helpdesk\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SLA extends Model
{
    use BelongsToCompany;

    protected $table = 'hd_slas';

    protected $fillable = [
        'company_id',
        'name',
        'priority_id',
        'response_hours',
        'resolution_hours',
        'is_active',
    ];

    protected $casts = [
        'response_hours' => 'integer',
        'resolution_hours' => 'integer',
        'is_active' => 'boolean',
    ];

    public function rules(): HasMany
    {
        return $this->hasMany(SLARule::class, 'sla_id');
    }
}
