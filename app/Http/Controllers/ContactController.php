<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Invoice;
use App\Services\ShopContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $type = $request->query('type');

        $contacts = ShopContext::scopeQuery(Contact::query()->with('company'), 'contacts')
            ->withCount('invoices')
            ->withSum(['invoices' => fn ($q) => $q->whereIn('series', ['FAC', 'FS'])->where('status', '!=', 'cancelled')], 'total')
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('tax_id', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            }))
            ->when($type, fn ($q) => $q->where('type', $type))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('contacts.index', compact('contacts', 'search', 'type'));
    }

    public function create(): View
    {
        return view('contacts.form', ['contact' => new Contact(['country' => 'España', 'type' => 'particular'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['company_id'] = ShopContext::writeCompanyId();
        Contact::create($data);

        return redirect()->route('contacts.index')->with('success', 'Cliente creado correctamente.');
    }

    public function edit(Contact $contact): View
    {
        $this->authorizeShop($contact);

        return view('contacts.form', compact('contact'));
    }

    public function update(Request $request, Contact $contact): RedirectResponse
    {
        $this->authorizeShop($contact);
        $contact->update($this->validated($request));

        return redirect()->route('contacts.index')->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        $this->authorizeShop($contact);
        $contact->delete();

        return redirect()->route('contacts.index')->with('success', 'Cliente eliminado.');
    }

    public function pendingPayments(Contact $contact): View
    {
        $this->authorizeShop($contact);

        $pendingInvoices = Invoice::where('contact_id', $contact->id)
            ->whereIn('series', ['FAC', 'FS', 'ALB'])
            ->whereIn('status', ['partial', 'pending'])
            ->whereRaw('total > paid_amount')
            ->orderBy('issue_date')
            ->get();

        $totalRemaining = round((float) $pendingInvoices->sum(fn ($inv) => $inv->remaining_amount), 2);

        return view('contacts.pending-payments', compact('contact', 'pendingInvoices', 'totalRemaining'));
    }

    public function invoices(Contact $contact): View
    {
        $this->authorizeShop($contact);

        $invoices = Invoice::with('company')
            ->where('contact_id', $contact->id)
            ->orderByDesc('issue_date')
            ->orderByDesc('id')
            ->paginate(15);

        $allSales = Invoice::where('contact_id', $contact->id)
            ->whereIn('series', ['FAC', 'FS', 'ALB'])
            ->where('status', '!=', 'cancelled')
            ->get();

        $totalBilled = round((float) $allSales->sum('total'), 2);
        $totalPaid = round((float) $allSales->sum('paid_amount'), 2);
        $totalPending = max(0, round($totalBilled - $totalPaid, 2));

        return view('contacts.invoices', compact('contact', 'invoices', 'totalBilled', 'totalPaid', 'totalPending'));
    }

    private function authorizeShop(Contact $contact): void
    {
        $activeId = ShopContext::activeCompanyId();
        if ($activeId !== null && (int) $contact->company_id !== $activeId) {
            abort(403, 'No tienes acceso a este cliente.');
        }
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'tax_id' => ['nullable', 'string', 'max:32'],
            'type' => ['required', 'in:particular,empresa,autonomo'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32'],
            'address' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:16'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $data['apply_recargo_equivalencia'] = $request->boolean('apply_recargo_equivalencia');
        $data['is_isp_reseller'] = $request->boolean('is_isp_reseller');

        return $data;
    }
}
