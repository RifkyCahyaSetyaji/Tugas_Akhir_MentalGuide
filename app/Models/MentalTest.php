<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MentalTest extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'category', 'thumbnail', 'status', 'order',
    ];

    public function questions()
    {
        return $this->hasMany(MentalTestQuestion::class)->orderBy('order');
    }

    public function results()
    {
        return $this->hasMany(MentalTestResult::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')->orderBy('order');
    }
}
