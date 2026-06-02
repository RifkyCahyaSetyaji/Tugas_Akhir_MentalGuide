<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['doctor_id', 'patient_id', 'date', 'start_time', 'end_time', 'price', 'status'])]
class ConsultationSchedule extends Model
{
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'price' => 'integer',
        ];
    }

    /**
     * Get the doctor that owns this schedule slot.
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    /**
     * Get the patient who booked this schedule slot.
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    /**
     * Get the rating for this consultation.
     */
    public function rating(): HasOne
    {
        return $this->hasOne(ConsultationRating::class);
    }

    /**
     * Check if consultation has been rated.
     */
    public function hasRating(): bool
    {
        return $this->rating !== null;
    }
}
