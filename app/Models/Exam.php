<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'study_class_id', 'subject_id', 'tutor_id', 'created_by', 'title', 'description', 'exam_at', 'duration_minutes', 'max_score', 'is_published'])]
class Exam extends Model
{
    use BelongsToTenant, HasFactory;

    public function studyClass(): BelongsTo
    {
        return $this->belongsTo(StudyClass::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Tutor::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(ExamResult::class);
    }

    protected function casts(): array
    {
        return ['exam_at' => 'datetime', 'duration_minutes' => 'integer', 'max_score' => 'integer', 'is_published' => 'boolean'];
    }
}
