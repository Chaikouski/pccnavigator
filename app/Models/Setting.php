<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'notification_emails',
        'notify_on_lead',
    ];

    protected $casts = [
        'notify_on_lead' => 'boolean',
    ];
}
