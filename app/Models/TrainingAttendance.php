<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingAttendance extends Model
{
    use HasFactory;

    public const STATUS_HADIR = 'hadir';
    public const SOURCE_STUDENT = 'student';
    public const SOURCE_ADMIN = 'admin';
    public const SOURCE_IMPORT = 'import';

    protected $fillable = [
        'training_attendance_session_id',
        'training_class_id',
        'user_id',
        'training_enrollment_id',
        'participant_key',
        'participant_name',
        'participant_institution',
        'status',
        'checked_in_at',
        'source',
        'recorded_by',
    ];

    protected $casts = [
        'checked_in_at' => 'datetime',
    ];

    public static function keyForUser(int $userId): string
    {
        return 'u:' . $userId;
    }

    public static function keyForManual(string $name, ?string $institution = null): string
    {
        $normalizedName = mb_strtolower(preg_replace('/\s+/', ' ', trim($name)));
        $normalizedInst = mb_strtolower(preg_replace('/\s+/', ' ', trim((string) $institution)));

        return 'm:' . md5($normalizedName . '|' . $normalizedInst);
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(TrainingAttendanceSession::class, 'training_attendance_session_id');
    }

    public function trainingClass(): BelongsTo
    {
        return $this->belongsTo(TrainingClass::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(TrainingEnrollment::class, 'training_enrollment_id');
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
