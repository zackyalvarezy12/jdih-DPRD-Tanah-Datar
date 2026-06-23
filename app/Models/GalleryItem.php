<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class GalleryItem extends Model
{
    protected $fillable = [
        'gallery_id',
        'file_path',
        'caption',
        'sort_order',
        'width',
        'height',
    ];

    public function gallery()
    {
        return $this->belongsTo(Gallery::class);
    }

    public function getUrlAttribute()
    {
        if (! $this->file_path) {
            return null;
        }

        return preg_match('/^https?:\/\//i', $this->file_path)
            ? $this->file_path
            : Storage::url($this->file_path);
    }

    public function getYoutubeIdAttribute()
    {
        if (! $this->file_path) {
            return null;
        }

        if (preg_match('/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/i', $this->file_path, $match)) {
            return $match[1];
        }

        return null;
    }

    public function getYoutubeThumbnailAttribute()
    {
        return $this->youtube_id ? "https://img.youtube.com/vi/{$this->youtube_id}/hqdefault.jpg" : null;
    }

    public function getYoutubeEmbedUrlAttribute()
    {
        return $this->youtube_id ? "https://www.youtube.com/embed/{$this->youtube_id}" : null;
    }
}