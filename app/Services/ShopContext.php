<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ShopContext
{
    /**
     * Active company ID for the current user.
     * Returns null when a Super Admin is viewing "All Shops".
     */
    public static function activeCompanyId(): ?int
    {
        $user = Auth::user();
        if (! $user) {
            return null;
        }

        if ($user->isSuperOrAuditor()) {
            $id = session('active_company_id');

            return $id ? (int) $id : null;
        }

        return $user->company_id;
    }

    /**
     * Company ID to use when creating a new record (Contact, Product, Invoice).
     */
    public static function writeCompanyId(): int
    {
        return self::activeCompanyId() ?? (Company::orderBy('id')->value('id') ?? Company::current()->id);
    }

    /**
     * Scope a query to the current user's shop (or selected shop for Super Admin).
     */
    public static function scopeQuery(Builder $query, string $table = ''): Builder
    {
        $companyId = self::activeCompanyId();
        if ($companyId === null) {
            return $query;
        }

        $col = $table !== '' ? "{$table}.company_id" : 'company_id';

        return $query->where($col, $companyId);
    }

    public static function activeCompany(): Company
    {
        $id = self::activeCompanyId();

        return $id ? (Company::find($id) ?? Company::current()) : Company::current();
    }
}
