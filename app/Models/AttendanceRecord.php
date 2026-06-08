<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'tenant_id',
    'learning_session_id',
    'student_id',
    'recorded_by',
    'status',
    'checked_in_at',
    'latitude',
    'longitude',
    'distance_meters',
    'within_radius',
    'notes',
])]
class AttendanceRecord extends Model
{
    use BelongsToTenant, HasFactory;

    public const STATUSES = [
        'present' => 'Hadir',
        'late' => 'Terlambat',
        'excused' => 'Izin',
        'sick' => 'Sakit',
        'absent' => 'Alpa',
    ];

    public function learningSession(): BelongsTo
    {
        return $this->belongsTo(LearningSession::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    protected function casts(): array
    {
        return [
            'checked_in_at' => 'datetime',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'distance_meters' => 'integer',
            'within_radius' => 'boolean',
        ];
    }
}
