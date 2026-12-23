<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use Auditable, SoftDeletes;
    protected $fillable = [
        'company_id',
        'user_id',
        'contact_id',
        'series',
        'number',
        'sequence_number',
        'issue_date',
        'due_date',
        'status',
        'payment_method',
        'iva_regime',
        'subtotal',
        'discount_total',
        'iva_total',
        'recargo_total',
        'irpf_rate',
        'irpf_total',
        'total',
        'paid_amount',
        'notes',
        'internal_notes',
        'converted_from_id',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'due_date' => 'date',
            'subtotal' => 'decimal:2',
            'discount_total' => 'decimal:2',
            'iva_total' => 'decimal:2',
            'recargo_total' => 'decimal:2',
            'irpf_rate' => 'decimal:2',
            'irpf_total' => 'decimal:2',
            'total' => 'decimal:2',
            'paid_amount' => 'decimal:2',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class)->orderBy('sort_order');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(InvoicePayment::class)->orderByDesc('payment_date');
    }

    public function isOverdue(): bool
    {
        if (in_array($this->status, ['paid', 'cancelled', 'draft'], true)) {
            return false;
        }
        if ($this->series === 'PRE') {
            return false;
        }

        return $this->due_date !== null && $this->due_date->lt(Carbon::today());
    }

    public function getRemainingAmountAttribute(): float
    {
        return max(0, round((float) $this->total - (float) $this->paid_amount, 2));
    }

    public function seriesLabel(): string
    {
        if ($this->series === 'ALB' || ((float) $this->iva_total === 0.0 && ! in_array($this->series, ['PRE', 'REC'], true))) {
            return 'Albarán';
        }

        return match ($this->series) {
            'FAC' => 'Factura',
            'FS' => 'Factura Simplificada',
            'REC' => 'Rectificativa',
            'PRE' => 'Presupuesto',
            default => $this->series,
        };
    }

    public function regimeLabel(): string
    {
        return match ($this->iva_regime) {
            'isp' => 'ISP (Art. 84.Uno.2º.g LIVA)',
            'rebu' => 'REBU (Bienes Usados)',
            'exento' => 'Exento de IVA',
            default => 'Régimen General',
        };
    }

    public function statusMeta(): array
    {
        if ($this->isOverdue()) {
            return ['label' => 'Vencida', 'bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'dot' => 'bg-rose-500'];
        }

        return match ($this->status) {
            'paid' => ['label' => 'Pagada', 'bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'dot' => 'bg-emerald-500'],
            'partial' => ['label' => 'Parcial', 'bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'dot' => 'bg-amber-500'],
            'pending' => ['label' => 'Pendiente', 'bg' => 'bg-sky-50', 'text' => 'text-sky-700', 'dot' => 'bg-sky-500'],
            'cancelled' => ['label' => 'Anulada', 'bg' => 'bg-slate-100', 'text' => 'text-slate-500', 'dot' => 'bg-slate-400'],
            default => ['label' => 'Borrador', 'bg' => 'bg-slate-100', 'text' => 'text-slate-700', 'dot' => 'bg-slate-400'],
        };
    }

    public static function nextNumber(string $series, ?int $year = null, ?int $companyId = null): array
    {
        $year = $year ?? now()->year;
        $lastSeq = static::withTrashed()
            ->where('series', $series)
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->whereYear('issue_date', $year)
            ->max('sequence_number') ?? 0;

        $nextSeq = $lastSeq + 1;
        $number = sprintf('%s%d%04d', $series, $year, $nextSeq);

        return ['sequence' => $nextSeq, 'number' => $number];
    }
}
