<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageVisit extends Model
{
    public $timestamps = false;

    protected $fillable = ['path', 'ip_hash', 'referrer', 'device', 'is_bot', 'created_at'];

    protected $casts = [
        'is_bot' => 'boolean',
        'created_at' => 'datetime',
    ];
}