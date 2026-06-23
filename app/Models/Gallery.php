<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Gallery extends Model
{
    use HasSlug, SoftDeletes;

    protected $fillable = [
        'created_by',
        'title',
        'slug',
        'description',
        'type',
        'cover_image',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public function items()
    {
        return $this->hasMany(GalleryItem::class)->orderBy('sort_order');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getCoverUrlAttribute()
    {
        if ($this->cover_image) {
            return Storage::url($this->cover_image);
        }

        $firstItem = $this->items()->first();
        if (! $firstItem) {
            return null;
        }

        if ($this->type === 'video') {
            return $firstItem->youtube_thumbnail ?: null;
        }

        return $firstItem->url;
    }

    public function scopePublished($q)
    {
        return $q->where('is_published', true);
    }
}