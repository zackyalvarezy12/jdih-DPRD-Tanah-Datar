<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageView extends Model
{
    public $timestamps = false; 

    protected $fillable = [
        'url',
        'page_title',
        'ip_address',
        'user_agent',
        'referer',
        'country',
        'device',
        'view_date',
    ];

    protected $casts = [
        'view_date' => 'date',
    ];
}
