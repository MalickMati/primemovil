<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(function (Model $model) {
            AuditLog::record(
                'created',
                $model,
                class_basename($model) . " #{$model->getKey()} creado",
                null,
                static::sanitizeAuditAttributes($model->getAttributes())
            );
        });

        static::updated(function (Model $model) {
            $dirty = $model->getDirty();
            unset($dirty['updated_at'], $dirty['deleted_at'], $dirty['remember_token']);
            if ($dirty === []) {
                return;
            }

            $old = [];
            foreach (array_keys($dirty) as $key) {
                $old[$key] = $model->getOriginal($key);
            }

            AuditLog::record(
                'updated',
                $model,
                class_basename($model) . " #{$model->getKey()} actualizado",
                static::sanitizeAuditAttributes($old),
                static::sanitizeAuditAttributes($dirty)
            );
        });

        static::deleted(function (Model $model) {
            $event = method_exists($model, 'isForceDeleting') && $model->isForceDeleting()
                ? 'force_deleted'
                : 'deleted';

            AuditLog::record(
                $event,
                $model,
                class_basename($model) . " #{$model->getKey()} " . ($event === 'force_deleted' ? 'eliminado permanentemente' : 'enviado a papelera'),
                static::sanitizeAuditAttributes($model->getAttributes()),
                null
            );
        });

        if (method_exists(static::class, 'restored')) {
            static::restored(function (Model $model) {
                AuditLog::record(
                    'restored',
                    $model,
                    class_basename($model) . " #{$model->getKey()} restaurado desde papelera",
                    null,
                    static::sanitizeAuditAttributes($model->getAttributes())
                );
            });
        }
    }

    protected static function sanitizeAuditAttributes(array $attributes): array
    {
        foreach (['password', 'remember_token'] as $hidden) {
            if (array_key_exists($hidden, $attributes)) {
                $attributes[$hidden] = '***';
            }
        }

        return $attributes;
    }
}
