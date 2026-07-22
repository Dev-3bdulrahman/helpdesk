<?php

namespace Dev3bdulrahman\Helpdesk\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToCompany;

class CannedResponse extends Model
{
    use BelongsToCompany;

    protected $table = 'hd_canned_responses';

    protected $fillable = [
        'company_id',
        'shortcut',
        'title',
        'message',
    ];
}
