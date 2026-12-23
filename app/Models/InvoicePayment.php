<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvoicePayment extends Model
{
    use Auditable, SoftDeletes;
    protected $fillable = [
        'invoice_id',
        'user_id',
        'amount',
        'payment_date',
        'method',
        'reference',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payment_date' => 'date',
        ];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function methodLabel(): string
    {
        return match ($this->method) {
            'transferencia' => 'Transferencia Bancaria',
            'tarjeta' => 'Tarjeta / TPV',
            'efectivo' => 'Efectivo',
            'bizum' => 'Bizum',
            default => ucfirst($this->method),
        };
    }
}
