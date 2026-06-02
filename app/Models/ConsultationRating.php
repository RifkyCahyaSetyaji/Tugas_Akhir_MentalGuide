<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['consultation_schedule_id', 'patient_id', 'doctor_id', 'rating', 'comment'])]
class ConsultationRating extends Model
{
    use HasFactory;

    /**
     * Get the consultation schedule that this rating belongs to.
     */
    public function consultationSchedule(): BelongsTo
    {
        return $this->belongsTo(ConsultationSchedule::class);
    }

    /**
     * Get the patient who gave this rating.
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    /**
     * Get the doctor who received this rating.
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}
