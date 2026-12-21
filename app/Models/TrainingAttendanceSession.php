<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingAttendanceSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'training_class_id',
        'session_date',
        'label',
    ];

    protected $casts = [
        'session_date' => 'date',
    ];

    public function trainingClass(): BelongsTo
    {
        return $this->belongsTo(TrainingClass::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(TrainingAttendance::class);
    }

    public function isToday(): bool
    {
        return $this->session_date !== null && $this->session_date->isToday();
    }

    public function isPast(): bool
    {
        return $this->session_date !== null && $this->session_date->lt(now()->startOfDay());
    }

    public function isFuture(): bool
    {
        return $this->session_date !== null && $this->session_date->gt(now()->endOfDay());
    }
}
