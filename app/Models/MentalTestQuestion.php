<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MentalTestQuestion extends Model
{
    use HasFactory;

    protected $fillable = ['mental_test_id', 'question', 'order'];

    public function test()
    {
        return $this->belongsTo(MentalTest::class, 'mental_test_id');
    }
}
