<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class News extends Model
{
    use HasFactory;

    protected $table = 'news';

    protected $fillable = [
        'title',
        'subtitle',
        'category',
        'tags',
        'author',
        'thumbnail',
        'content',
        'status',
        'is_highlight',
        'published_at',
    ];

    protected $casts = [
        'is_highlight' => 'boolean',
        'published_at' => 'datetime',
    ];

    // Scope: filter by status
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // Scope: search by title / author
    public function scopeSearch($query, $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('title', 'like', "%{$keyword}%")
              ->orWhere('author', 'like', "%{$keyword}%")
              ->orWhere('category', 'like', "%{$keyword}%");
        });
    }

    // Helper: thumbnail URL
    public function getThumbnailUrlAttribute(): string
    {
        return $this->thumbnail
            ? asset('storage/' . $this->thumbnail)
            : '';
    }

    // Helper: tags as array
    public function getTagsArrayAttribute(): array
    {
        return $this->tags
            ? array_filter(array_map('trim', explode(',', $this->tags)))
            : [];
    }
}
