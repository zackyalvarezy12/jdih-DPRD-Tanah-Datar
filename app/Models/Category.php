<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Category extends Model
{
    use HasSlug;

    protected $fillable = [
        'name', 'slug', 'document_type', 'group',
        'icon', 'color', 'description', 'sort_order', 'is_active'
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate(); // Slug tidak berubah saat edit
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Label untuk document_type
    public function getDocumentTypeLabelAttribute(): string
    {
        return match($this->document_type) {
            'peraturan'     => 'Peraturan',
            'monografi'     => 'Monografi Hukum',
            'artikel'       => 'Artikel',
            'yurisprudensi' => 'Yurisprudensi',
            default         => 'Umum',
        };
    }

    // Label untuk group
    public function getGroupLabelAttribute(): string
    {
        return match($this->group) {
            'pusat'    => 'Peraturan Pusat',
            'provinsi' => 'Peraturan Provinsi',
            'daerah'   => 'Peraturan Daerah',
            'dewan'    => 'DPRD',
            default    => 'Lainnya',
        };
    }
}