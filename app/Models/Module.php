<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'thumbnail', 'file_url',
        'category', 'status', 'order',
    ];

    public function scopePublished($query)
    {
        return $query->where('status', 'published')->orderBy('order');
    }
}
