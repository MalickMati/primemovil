<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditorController extends Controller
{
    private const MODEL_MAP = [
        'invoice' => Invoice::class,
        'contact' => Contact::class,
        'product' => Product::class,
        'user' => User::class,
        'company' => Company::class,
    ];

    public function logs(Request $request): View
    {
        $event = $request->query('event');
        $role = $request->query('role');
        $search = trim((string) $request->query('q', ''));

        $logs = AuditLog::with(['user', 'company'])
            ->when($event, fn ($q) => $q->where('event', $event))
            ->when($role, fn ($q) => $q->where('user_role', $role))
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('description', 'like', "%{$search}%")
                    ->orWhere('user_name', 'like', "%{$search}%");
            }))
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('auditor.logs', compact('logs', 'event', 'role', 'search'));
    }

    public function trash(): View
    {
        $deletedInvoices = Invoice::onlyTrashed()->with(['contact', 'company'])->latest('deleted_at')->get();
        $deletedContacts = Contact::onlyTrashed()->with('company')->latest('deleted_at')->get();
        $deletedProducts = Product::onlyTrashed()->with('company')->latest('deleted_at')->get();
        $deletedUsers = User::onlyTrashed()->with('company')->latest('deleted_at')->get();
        $deletedCompanies = Company::onlyTrashed()->latest('deleted_at')->get();

        return view('auditor.trash', compact(
            'deletedInvoices',
            'deletedContacts',
            'deletedProducts',
            'deletedUsers',
            'deletedCompanies'
        ));
    }

    public function restore(string $type, int $id): RedirectResponse
    {
        $class = self::MODEL_MAP[$type] ?? abort(404);
        $record = $class::onlyTrashed()->findOrFail($id);
        $record->restore();

        return back()->with('success', 'Registro restaurado correctamente.');
    }

    public function forceDelete(string $type, int $id): RedirectResponse
    {
        $class = self::MODEL_MAP[$type] ?? abort(404);
        $record = $class::onlyTrashed()->findOrFail($id);
        $record->forceDelete();

        return back()->with('success', 'Registro eliminado permanentemente.');
    }

    public function companies(): View
    {
        $companies = Company::withTrashed()
            ->withCount(['users', 'contacts', 'products', 'invoices'])
            ->orderByDesc('is_active')
            ->orderBy('id')
            ->get();

        return view('auditor.companies', compact('companies'));
    }

    public function toggleCompany(Company $company): RedirectResponse
    {
        $company->update(['is_active' => ! $company->is_active]);
        $state = $company->is_active ? 'activada' : 'desactivada';

        return back()->with('success', "Tienda {$company->name} {$state} correctamente.");
    }

    public function destroyCompany(Company $company): RedirectResponse
    {
        $name = $company->name;
        $company->delete();

        return back()->with('success', "Tienda {$name} enviada a la papelera.");
    }
}
