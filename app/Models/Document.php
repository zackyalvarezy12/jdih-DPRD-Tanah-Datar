<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Crypt;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Document extends Model
{
    use HasSlug, SoftDeletes;

    protected $fillable = [
        'category_id', 'created_by', 'title', 'slug', 'abstract',
        'document_number', 'year', 'date_issued', 'date_effective',
        'status', 'source', 'place_of_establishment', 'signing_official',
        'regional_gazette_number', 'tags', 'encrypted_file_path',
        'file_size', 'file_original_name', 'thumbnail',
        'is_published', 'view_count', 'download_count',
    ];

    protected $casts = [
        'tags'           => 'array',
        'is_published'   => 'boolean',
        'date_issued'    => 'date',
        'date_effective' => 'date',
    ];

    // ── Encrypt saat set, decrypt saat get ──────────────────
    public function setEncryptedFilePathAttribute(?string $value): void
    {
        $this->attributes['encrypted_file_path'] = $value
            ? Crypt::encryptString($value)
            : null;
    }

    public function getFilePathAttribute(): ?string
    {
        return $this->encrypted_file_path
            ? Crypt::decryptString($this->encrypted_file_path)
            : null;
    }

    public function getFileSizeHumanAttribute(): string
    {
        if (!$this->file_size) return '-';
        $units = ['B','KB','MB','GB'];
        $i = floor(log($this->file_size, 1024));
        return round($this->file_size / pow(1024, $i), 2) . ' ' . $units[$i];
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }

    // ── Relationships ────────────────────────────────────────
    public function category()  { return $this->belongsTo(Category::class); }
    public function author()    { return $this->belongsTo(User::class, 'created_by'); }
    public function views()     { return $this->hasMany(DocumentView::class); }

    // ── Scopes ───────────────────────────────────────────────
    public function scopePublished($q)           { return $q->where('is_published', true); }
    public function scopeByYear($q, $year)       { return $q->where('year', $year); }
    public function scopeByType($q, $type)       { return $q->whereHas('category', fn($c) => $c->where('document_type', $type)); }
    public function scopeByGroup($q, $group)     { return $q->whereHas('category', fn($c) => $c->where('group', $group)); }
}