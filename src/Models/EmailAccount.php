<?php

namespace Dev3bdulrahman\Helpdesk\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToCompany;

class EmailAccount extends Model
{
    use BelongsToCompany;

    protected $table = 'hd_email_accounts';

    protected $fillable = [
        'company_id',
        'email',
        'host',
        'port',
        'encryption',
        'username',
        'password',
        'is_active',
        'last_fetched_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_fetched_at' => 'datetime',
    ];

    protected $hidden = [
        'password',
    ];
}
