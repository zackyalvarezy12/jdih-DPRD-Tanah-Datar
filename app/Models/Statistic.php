<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Statistic extends Model
{
    protected $fillable = [
        'ip_address',
        'page_url',
        'user_agent',
        'referer',
        'visit_date',
    ];

    protected $casts = [
        'visit_date' => 'date',
    ];
}