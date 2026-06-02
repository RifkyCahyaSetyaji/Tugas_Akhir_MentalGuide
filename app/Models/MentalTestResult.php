<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MentalTestResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'mental_test_id', 'score', 'severity', 'answers', 'taken_at',
    ];

    protected $casts = [
        'answers'  => 'array',
        'taken_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function test()
    {
        return $this->belongsTo(MentalTest::class, 'mental_test_id');
    }
}
