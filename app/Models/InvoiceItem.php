<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvoiceItem extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'invoice_id',
        'product_id',
        'description',
        'imei_serial',
        'quantity',
        'unit_price',
        'discount_percent',
        'iva_rate',
        'recargo_rate',
        'subtotal',
        'iva_amount',
        'recargo_amount',
        'total',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'unit_price' => 'decimal:4',
            'discount_percent' => 'decimal:2',
            'iva_rate' => 'decimal:2',
            'recargo_rate' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'iva_amount' => 'decimal:2',
            'recargo_amount' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
