<?php

namespace Dev3bdulrahman\Helpdesk\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class SLARule extends Model
{
    protected $table = 'hd_sla_rules';

    protected $fillable = [
        'sla_id',
        'condition_type',
        'condition_value',
        'escalation_to',
    ];

    public function sla(): BelongsTo
    {
        return $this->belongsTo(SLA::class, 'sla_id');
    }

    public function escalationUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'escalation_to');
    }
}
