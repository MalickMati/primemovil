<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'name',
        'trade_name',
        'tax_id',
        'address',
        'postal_code',
        'city',
        'province',
        'country',
        'phone',
        'email',
        'website',
        'iban',
        'default_iva_rate',
        'invoice_prefix',
        'simplified_prefix',
        'quote_prefix',
        'credit_prefix',
        'invoice_footer',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'default_iva_rate' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public static function current(): self
    {
        return static::firstOrCreate(
            ['id' => 1],
            [
                'name' => 'PrimeMovil S.L.',
                'trade_name' => 'PrimeMovil',
                'tax_id' => 'B87654321',
                'address' => 'Calle Gran Vía 42, Local 3',
                'postal_code' => '28013',
                'city' => 'Madrid',
                'province' => 'Madrid',
                'country' => 'España',
                'phone' => '+34 910 234 567',
                'email' => 'facturacion@primemovil.es',
                'website' => 'https://primemovil.es',
                'iban' => 'ES91 2100 0418 4502 0005 1332',
                'default_iva_rate' => 21.00,
                'invoice_prefix' => 'FAC',
                'simplified_prefix' => 'FS',
                'quote_prefix' => 'PRE',
                'credit_prefix' => 'REC',
                'invoice_footer' => 'PrimeMovil S.L. · Inscrita en el Registro Mercantil de Madrid · Garantía legal de 3 años en dispositivos nuevos según RDL 1/2007.',
            ]
        );
    }
}
