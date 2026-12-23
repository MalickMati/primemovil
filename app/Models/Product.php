<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use Auditable, SoftDeletes;
    protected $fillable = [
        'company_id',
        'sku',
        'name',
        'description',
        'category',
        'price_without_iva',
        'iva_rate',
        'cost_price',
        'stock',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price_without_iva' => 'decimal:4',
            'iva_rate' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function getPriceWithIvaAttribute(): float
    {
        return round((float) $this->price_without_iva * (1 + ((float) $this->iva_rate / 100)), 2);
    }

    public function categoryLabel(): string
    {
        return match ($this->category) {
            'moviles' => 'Móviles',
            'accesorios' => 'Accesorios',
            'reparaciones' => 'Reparaciones',
            default => 'Otros',
        };
    }
}
