<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Publication extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_REJECTED = 'rejected';

    public const TYPES = [
        'jurnal',
        'karya ilmiah',
        'artikel',
        'makalah',
        'skripsi',
        'tesis',
        'disertasi',
    ];

    protected $fillable = [
        'title',
        'abstract',
        'content',
        'authors',
        'keywords',
        'publication_type',
        'file_path',
    ];

    protected $attributes = [
        'views' => 0,
        'downloads' => 0,
        'status' => self::STATUS_DRAFT,
    ];

    protected function casts(): array
    {
        return [
            'views' => 'integer',
            'downloads' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (Publication $publication) {
            if ($publication->file_path) {
                Storage::disk('public')->delete($publication->file_path);
            }
        });
    }

    /**
     * Get the user that owns the publication.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include published publications.
     */
    public function scopePublished($query)
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    /**
     * Scope a query to search publications.
     */
    public function scopeSearch($query, string $searchTerm)
    {
        return $query->where(function ($query) use ($searchTerm) {
            $query->where('title', 'like', "%{$searchTerm}%")
                ->orWhere('abstract', 'like', "%{$searchTerm}%")
                ->orWhere('content', 'like', "%{$searchTerm}%")
                ->orWhere('authors', 'like', "%{$searchTerm}%")
                ->orWhere('keywords', 'like', "%{$searchTerm}%");
        });
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }
}
