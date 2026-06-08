<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'code', 'name', 'description', 'duration_months', 'fee', 'is_active'])]
class Program extends Model
{
    use BelongsToTenant, HasFactory;

    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class);
    }

    public function classes(): HasMany
    {
        return $this->hasMany(StudyClass::class);
    }

    protected function casts(): array
    {
        return [
            'duration_months' => 'integer',
            'fee' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
