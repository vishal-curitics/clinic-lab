<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\Tenant;
use App\Models\User;
use App\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        // 1. Automatically filter records by tenant.
        static::addGlobalScope(new TenantScope());

        // 2. Assign tenant when creating a record.
        static::creating(function (Model $model): void {
            $user = Auth::user();

            if (! $user instanceof User) {
                return;
            }

            if (! $user->is_super_admin || $model->tenant_id === null) {
                $model->tenant_id = $user->tenant_id;
            }
        });

        // 3. Prevent normal users from changing tenant ownership.
        static::updating(function (Model $model): void {
            $user = Auth::user();

            if (
                $user instanceof User &&
                ! $user->is_super_admin &&
                $model->isDirty('tenant_id')
            ) {
                $model->tenant_id = $model->getOriginal('tenant_id');
            }
        });
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
