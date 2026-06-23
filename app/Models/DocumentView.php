<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentView extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'document_id',
        'ip_address',
        'device',
        'view_date',
    ];

    protected $casts = [
        'view_date' => 'date',
    ];

    public function document()
    {
        return $this->belongsTo(Document::class);
    }
}