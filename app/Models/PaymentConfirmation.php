<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'tenant_id',
    'invoice_id',
    'submitted_by',
    'reviewed_by',
    'payment_date',
    'amount',
    'method',
    'reference',
    'proof_path',
    'status',
    'reviewed_at',
    'rejection_reason',
    'notes',
])]
class PaymentConfirmation extends Model
{
    use BelongsToTenant, HasFactory;

    public const STATUSES = [
        'pending' => 'Menunggu Validasi',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function proofUrl(): ?string
    {
        return $this->proof_path ? Storage::url($this->proof_path) : null;
    }

    protected function casts(): array
    {
        return [
            'payment_date' => 'date',
            'amount' => 'integer',
            'reviewed_at' => 'datetime',
        ];
    }
}
