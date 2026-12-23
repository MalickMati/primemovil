<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'user_name',
        'user_role',
        'company_id',
        'event',
        'auditable_type',
        'auditable_id',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class)->withTrashed();
    }

    public static function record(
        string $event,
        ?Model $model = null,
        ?string $description = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $companyId = null
    ): void {
        $actor = Auth::user();

        static::create([
            'user_id' => $actor?->id,
            'user_name' => $actor?->name ?? 'Sistema',
            'user_role' => $actor?->role ?? 'system',
            'company_id' => $companyId ?? ($model && isset($model->company_id) ? $model->company_id : $actor?->company_id),
            'event' => $event,
            'auditable_type' => $model ? $model::class : null,
            'auditable_id' => $model?->getKey(),
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()?->ip(),
            'user_agent' => request()?->userAgent() ? substr((string) request()->userAgent(), 0, 250) : null,
            'created_at' => now(),
        ]);
    }

    public function modelLabel(): string
    {
        return match ($this->auditable_type) {
            User::class => 'Usuario',
            Company::class => 'Tienda',
            Contact::class => 'Cliente',
            Product::class => 'Producto',
            Invoice::class => 'Documento',
            InvoicePayment::class => 'Cobro',
            default => $this->auditable_type ? class_basename($this->auditable_type) : 'Sistema',
        };
    }
}
