<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    use Auditable, SoftDeletes;
    protected $fillable = [
        'company_id',
        'name',
        'tax_id',
        'type',
        'email',
        'phone',
        'address',
        'postal_code',
        'city',
        'province',
        'country',
        'apply_recargo_equivalencia',
        'is_isp_reseller',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'apply_recargo_equivalencia' => 'boolean',
            'is_isp_reseller' => 'boolean',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'empresa' => 'Empresa',
            'autonomo' => 'Autónomo',
            default => 'Particular',
        };
    }
}
