<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Services\ShopContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function switchShop(Request $request): RedirectResponse
    {
        if (! Auth::user()->isSuperOrAuditor()) {
            abort(403);
        }

        $companyId = $request->input('company_id');
        if ($companyId === '' || $companyId === null) {
            session()->forget('active_company_id');
        } else {
            Company::findOrFail($companyId);
            session(['active_company_id' => (int) $companyId]);
        }

        return back();
    }

    public function edit(Request $request): View
    {
        $user = Auth::user();
        $shops = $user->isSuperOrAuditor() ? Company::orderBy('id')->get() : collect([$user->company]);

        $selectedId = $user->isSuperOrAuditor()
            ? (int) ($request->query('shop_id') ?: (ShopContext::activeCompanyId() ?? $shops->first()?->id))
            : (int) $user->company_id;

        $company = Company::find($selectedId);
        if (! $company && $user->isSuperOrAuditor()) {
            return view('settings.company-create', ['company' => new Company(['country' => 'España', 'default_iva_rate' => 21.00, 'invoice_prefix' => 'FAC', 'simplified_prefix' => 'FS', 'quote_prefix' => 'PRE', 'credit_prefix' => 'REC'])]);
        }

        if (! $company) {
            abort(404);
        }

        return view('settings.company', compact('company', 'shops'));
    }

    public function create(): View
    {
        if (! Auth::user()->isSuperOrAuditor()) {
            abort(403);
        }

        return view('settings.company-create', [
            'company' => new Company([
                'country' => 'España',
                'default_iva_rate' => 21.00,
                'invoice_prefix' => 'FAC',
                'simplified_prefix' => 'FS',
                'quote_prefix' => 'PRE',
                'credit_prefix' => 'REC',
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (! Auth::user()->isSuperOrAuditor()) {
            abort(403);
        }

        $company = Company::create($this->validated($request));

        return redirect()->route('settings.company', ['shop_id' => $company->id])
            ->with('success', "Tienda {$company->name} creada correctamente.");
    }

    public function update(Request $request, Company $company): RedirectResponse
    {
        $user = Auth::user();
        if (! $user->isSuperOrAuditor() && (int) $user->company_id !== (int) $company->id) {
            abort(403, 'Solo puedes editar los datos de tu propia tienda.');
        }

        $company->update($this->validated($request));

        return back()->with('success', "Datos fiscales de {$company->name} actualizados.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'trade_name' => ['nullable', 'string', 'max:255'],
            'tax_id' => ['required', 'string', 'max:32'],
            'address' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:16'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:32'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
            'iban' => ['nullable', 'string', 'max:40'],
            'default_iva_rate' => ['required', 'numeric', 'in:21,10,4,0'],
            'invoice_prefix' => ['required', 'string', 'max:16'],
            'simplified_prefix' => ['required', 'string', 'max:16'],
            'quote_prefix' => ['required', 'string', 'max:16'],
            'credit_prefix' => ['required', 'string', 'max:16'],
            'invoice_footer' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
