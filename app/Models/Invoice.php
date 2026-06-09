<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'tenant_id',
    'student_id',
    'program_id',
    'number',
    'title',
    'description',
    'amount',
    'issued_date',
    'due_date',
    'status',
])]
class Invoice extends Model
{
    use BelongsToTenant, HasFactory;

    public const STATUSES = [
        'unpaid' => 'Belum Bayar',
        'partial' => 'Sebagian',
        'paid' => 'Lunas',
        'cancelled' => 'Dibatalkan',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function paymentConfirmations(): HasMany
    {
        return $this->hasMany(PaymentConfirmation::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function paidAmount(): int
    {
        return (int) $this->payments->sum('amount');
    }

    public function remainingAmount(): int
    {
        return max(0, $this->amount - $this->paidAmount());
    }

    public function refreshPaymentStatus(): void
    {
        if ($this->status === 'cancelled') {
            return;
        }

        $paid = (int) $this->payments()->sum('amount');
        $status = match (true) {
            $paid <= 0 => 'unpaid',
            $paid < $this->amount => 'partial',
            default => 'paid',
        };

        $this->forceFill(['status' => $status])->save();
    }

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'issued_date' => 'date',
            'due_date' => 'date',
        ];
    }
}
