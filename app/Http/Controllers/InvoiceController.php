<?php

namespace App\Http\Controllers;

use App\Mail\InvoiceCreatedMail;
use App\Models\Contact;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\Product;
use App\Services\ShopContext;
use App\Services\SpanishTaxService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $series = $request->query('series');
        $status = $request->query('status');

        $invoices = ShopContext::scopeQuery(Invoice::with(['contact', 'company']), 'invoices')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('number', 'like', "%{$search}%")
                        ->orWhereHas('contact', fn ($c) => $c->where('name', 'like', "%{$search}%")->orWhere('tax_id', 'like', "%{$search}%"));
                });
            })
            ->when($series, fn ($q) => $q->where('series', $series))
            ->when($status === 'overdue', function ($q) {
                $q->whereIn('series', ['FAC', 'FS'])
                    ->whereIn('status', ['pending', 'partial'])
                    ->whereNotNull('due_date')
                    ->where('due_date', '<', Carbon::today());
            })
            ->when($status && $status !== 'overdue', fn ($q) => $q->where('status', $status))
            ->orderByDesc('issue_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('invoices.index', compact('invoices', 'search', 'series', 'status'));
    }

    public function create(Request $request): View
    {
        $series = in_array($request->query('series'), ['FAC', 'FS', 'ALB', 'REC', 'PRE'], true)
            ? $request->query('series')
            : 'FAC';

        $companyId = ShopContext::writeCompanyId();
        $next = Invoice::nextNumber($series, now()->year, $companyId);
        $contacts = ShopContext::scopeQuery(Contact::query(), 'contacts')->orderBy('name')->get();
        $products = ShopContext::scopeQuery(Product::where('is_active', true), 'products')->orderBy('category')->orderBy('name')->get();
        $company = ShopContext::activeCompany();

        $invoice = new Invoice([
            'series' => $series,
            'number' => $next['number'],
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(30)->toDateString(),
            'status' => 'pending',
            'payment_method' => 'tarjeta',
            'iva_regime' => $series === 'ALB' ? 'exento' : 'general',
            'irpf_rate' => 0,
        ]);

        $pendingByContact = Invoice::where('company_id', $companyId)
            ->whereNotNull('contact_id')
            ->whereIn('series', ['FAC', 'FS', 'ALB'])
            ->whereIn('status', ['partial', 'pending'])
            ->whereRaw('total > paid_amount')
            ->get()
            ->groupBy('contact_id')
            ->map(fn ($group) => [
                'count' => $group->count(),
                'has_partial' => $group->contains('status', 'partial'),
                'remaining' => round((float) $group->sum(fn ($i) => $i->remaining_amount), 2),
                'url' => route('contacts.pending_payments', $group->first()->contact_id),
            ]);

        return view('invoices.form', compact('invoice', 'contacts', 'products', 'company', 'pendingByContact'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateInvoice($request);
        $companyId = ShopContext::writeCompanyId();
        $contact = ! empty($data['contact_id']) ? Contact::where('company_id', $companyId)->find($data['contact_id']) : null;
        $applyRecargo = $contact?->apply_recargo_equivalencia ?? false;

        $calc = SpanishTaxService::calculateInvoiceTotals(
            $data['items'],
            $data['iva_regime'],
            $applyRecargo,
            (float) ($data['irpf_rate'] ?? 0)
        );

        $previousPartialRemaining = 0.0;
        if ($contact) {
            $previousPartials = Invoice::where('contact_id', $contact->id)
                ->whereIn('series', ['FAC', 'FS', 'ALB'])
                ->where('status', 'partial')
                ->whereRaw('total > paid_amount')
                ->get();
            $previousPartialRemaining = round((float) $previousPartials->sum(fn ($inv) => $inv->remaining_amount), 2);
        }

        $invoice = DB::transaction(function () use ($data, $calc, $companyId) {
            $issueDate = Carbon::parse($data['issue_date']);
            $series = ($calc['iva_total'] == 0 && in_array($data['series'], ['FAC', 'FS'], true))
                ? 'ALB'
                : $data['series'];

            $this->deductStockForItems($calc['items'], $series, $data['status'], $companyId);

            $next = Invoice::nextNumber($series, $issueDate->year, $companyId);

            $invoice = Invoice::create([
                'company_id' => $companyId,
                'user_id' => Auth::id(),
                'contact_id' => $data['contact_id'] ?: null,
                'series' => $series,
                'number' => $next['number'],
                'sequence_number' => $next['sequence'],
                'issue_date' => $data['issue_date'],
                'due_date' => $data['due_date'] ?: null,
                'status' => $data['status'],
                'payment_method' => $data['payment_method'],
                'iva_regime' => $data['iva_regime'],
                'subtotal' => $calc['subtotal'],
                'discount_total' => $calc['discount_total'],
                'iva_total' => $calc['iva_total'],
                'recargo_total' => $calc['recargo_total'],
                'irpf_rate' => $calc['irpf_rate'],
                'irpf_total' => $calc['irpf_total'],
                'total' => $calc['total'],
                'paid_amount' => $data['status'] === 'paid' ? $calc['total'] : 0,
                'notes' => $data['notes'] ?? null,
                'internal_notes' => $data['internal_notes'] ?? null,
            ]);

            $invoice->items()->createMany($calc['items']);

            if ($data['status'] === 'paid' && $calc['total'] > 0) {
                $invoice->payments()->create([
                    'user_id' => Auth::id(),
                    'amount' => $calc['total'],
                    'payment_date' => $data['issue_date'],
                    'method' => $data['payment_method'],
                    'reference' => 'Cobro inmediato',
                ]);
            }

            return $invoice;
        });

        // Email the invoice to the customer using the generating shop's company name
        if ($contact && $contact->email) {
            try {
                $invoice->load(['contact', 'items', 'company']);
                Mail::to($contact->email)->send(new InvoiceCreatedMail($invoice, $invoice->company));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        if ($contact && $previousPartialRemaining > 0) {
            return redirect()
                ->route('contacts.pending_payments', $contact)
                ->with('new_invoice_id', $invoice->id)
                ->with('warning', "El cliente {$contact->name} tiene pagos parciales pendientes de compras anteriores (" . number_format($previousPartialRemaining, 2, ',', '.') . ' € restantes).');
        }

        return redirect()->route('invoices.show', $invoice)->with('success', "Documento {$invoice->number} creado correctamente.");
    }

    public function show(Invoice $invoice): View
    {
        $this->authorizeShop($invoice);
        $invoice->load(['contact', 'items.product', 'payments', 'company']);
        $company = $invoice->company ?? ShopContext::activeCompany();

        return view('invoices.show', compact('invoice', 'company'));
    }

    public function print(Invoice $invoice): View
    {
        $this->authorizeShop($invoice);
        $invoice->load(['contact', 'items.product', 'company']);
        $company = $invoice->company ?? ShopContext::activeCompany();

        return view('invoices.print', compact('invoice', 'company'));
    }

    public function edit(Invoice $invoice): View
    {
        $this->authorizeAdminEdit();
        $this->authorizeShop($invoice);
        $invoice->load('items');
        $companyId = (int) $invoice->company_id;
        $contacts = Contact::where('company_id', $companyId)->orderBy('name')->get();
        $products = Product::where('company_id', $companyId)->where('is_active', true)->orderBy('category')->orderBy('name')->get();
        $company = $invoice->company ?? ShopContext::activeCompany();
        $pendingByContact = collect();

        return view('invoices.form', compact('invoice', 'contacts', 'products', 'company', 'pendingByContact'));
    }

    public function update(Request $request, Invoice $invoice): RedirectResponse
    {
        $this->authorizeAdminEdit();
        $this->authorizeShop($invoice);

        $data = $this->validateInvoice($request);
        $contact = ! empty($data['contact_id']) ? Contact::where('company_id', $invoice->company_id)->find($data['contact_id']) : null;
        $applyRecargo = $contact?->apply_recargo_equivalencia ?? false;

        $calc = SpanishTaxService::calculateInvoiceTotals(
            $data['items'],
            $data['iva_regime'],
            $applyRecargo,
            (float) ($data['irpf_rate'] ?? 0)
        );

        DB::transaction(function () use ($invoice, $data, $calc) {
            $this->restoreStockForInvoice($invoice);

            $paid = (float) $invoice->payments()->sum('amount');
            $status = $data['status'];
            if ($status !== 'cancelled' && $status !== 'draft') {
                if ($paid >= $calc['total'] && $calc['total'] > 0) {
                    $status = 'paid';
                } elseif ($paid > 0) {
                    $status = 'partial';
                }
            }

            $this->deductStockForItems($calc['items'], $invoice->series, $status, (int) $invoice->company_id);

            $invoice->update([
                'contact_id' => $data['contact_id'] ?: null,
                'issue_date' => $data['issue_date'],
                'due_date' => $data['due_date'] ?: null,
                'status' => $status,
                'payment_method' => $data['payment_method'],
                'iva_regime' => $data['iva_regime'],
                'subtotal' => $calc['subtotal'],
                'discount_total' => $calc['discount_total'],
                'iva_total' => $calc['iva_total'],
                'recargo_total' => $calc['recargo_total'],
                'irpf_rate' => $calc['irpf_rate'],
                'irpf_total' => $calc['irpf_total'],
                'total' => $calc['total'],
                'paid_amount' => $status === 'paid' && $paid == 0 ? $calc['total'] : $paid,
                'notes' => $data['notes'] ?? null,
                'internal_notes' => $data['internal_notes'] ?? null,
            ]);

            $invoice->items()->delete();
            $invoice->items()->createMany($calc['items']);
        });

        return redirect()->route('invoices.show', $invoice)->with('success', "Documento {$invoice->number} actualizado.");
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        $this->authorizeAdminEdit();
        $this->authorizeShop($invoice);
        $number = $invoice->number;

        DB::transaction(function () use ($invoice) {
            $this->restoreStockForInvoice($invoice);
            $invoice->delete();
        });

        return redirect()->route('invoices.index')->with('success', "Documento {$number} enviado a papelera.");
    }

    public function recordPayment(Request $request, Invoice $invoice): RedirectResponse
    {
        $this->authorizeShop($invoice);
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_date' => ['required', 'date'],
            'method' => ['required', 'in:transferencia,tarjeta,efectivo,bizum'],
            'reference' => ['nullable', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($invoice, $data) {
            InvoicePayment::create([
                'invoice_id' => $invoice->id,
                'user_id' => Auth::id(),
                'amount' => $data['amount'],
                'payment_date' => $data['payment_date'],
                'method' => $data['method'],
                'reference' => $data['reference'] ?? null,
            ]);

            $totalPaid = round((float) $invoice->payments()->sum('amount'), 2);
            $newStatus = $totalPaid >= (float) $invoice->total ? 'paid' : 'partial';

            $invoice->update([
                'paid_amount' => $totalPaid,
                'status' => $newStatus,
            ]);
        });

        return back()->with('success', 'Cobro registrado correctamente.');
    }

    public function convertToInvoice(Invoice $invoice): RedirectResponse
    {
        $this->authorizeShop($invoice);
        if (! in_array($invoice->series, ['PRE', 'ALB'], true)) {
            return back()->with('error', 'Solo se pueden convertir presupuestos o albaranes.');
        }

        $newInvoice = DB::transaction(function () use ($invoice) {
            if ($invoice->series === 'PRE') {
                $this->deductStockForItems(
                    $invoice->items->map(fn ($i) => ['product_id' => $i->product_id, 'quantity' => $i->quantity])->toArray(),
                    'FAC',
                    'pending',
                    (int) $invoice->company_id
                );
            }

            $next = Invoice::nextNumber('FAC', now()->year, (int) $invoice->company_id);

            $copy = $invoice->replicate([
                'series', 'number', 'sequence_number', 'status', 'paid_amount', 'converted_from_id',
            ]);
            $copy->series = 'FAC';
            $copy->number = $next['number'];
            $copy->sequence_number = $next['sequence'];
            $copy->issue_date = now()->toDateString();
            $copy->due_date = now()->addDays(30)->toDateString();
            $copy->status = 'pending';
            $copy->paid_amount = 0;
            $copy->converted_from_id = $invoice->id;
            $copy->save();

            foreach ($invoice->items as $item) {
                $itemCopy = $item->replicate(['invoice_id']);
                $itemCopy->invoice_id = $copy->id;
                $itemCopy->save();
            }

            $invoice->update(['status' => 'paid']);

            return $copy;
        });

        return redirect()->route('invoices.show', $newInvoice)->with('success', "Documento convertido en factura {$newInvoice->number}.");
    }

    private function authorizeAdminEdit(): void
    {
        if (! Auth::user()->isAdminOrSuper()) {
            abort(403, 'Solo los administradores pueden editar o eliminar facturas.');
        }
    }

    private function authorizeShop(Invoice $invoice): void
    {
        $activeId = ShopContext::activeCompanyId();
        if ($activeId !== null && (int) $invoice->company_id !== $activeId) {
            abort(403, 'No tienes acceso a este documento.');
        }
    }

    private function deductStockForItems(array $items, string $series, string $status, int $companyId): void
    {
        if ($series === 'PRE' || $status === 'cancelled') {
            return;
        }

        // Aggregate quantities by product_id in case the same product appears on multiple lines
        $requestedByProduct = [];
        foreach ($items as $row) {
            if (! empty($row['product_id'])) {
                $pid = (int) $row['product_id'];
                $requestedByProduct[$pid] = ($requestedByProduct[$pid] ?? 0) + (float) $row['quantity'];
            }
        }

        foreach ($requestedByProduct as $productId => $qty) {
            $product = Product::where('company_id', $companyId)->lockForUpdate()->find($productId);
            if (! $product) {
                continue;
            }

            $deduct = (int) ceil($qty);
            if ($deduct > $product->stock) {
                throw ValidationException::withMessages([
                    'items' => "Stock insuficiente para \"{$product->name}\". Disponible: {$product->stock} uds, solicitado: {$deduct} uds.",
                ]);
            }

            $product->decrement('stock', $deduct);
        }
    }

    private function restoreStockForInvoice(Invoice $invoice): void
    {
        if ($invoice->series === 'PRE' || $invoice->status === 'cancelled') {
            return;
        }

        $invoice->loadMissing('items');
        foreach ($invoice->items as $item) {
            if ($item->product_id) {
                Product::where('id', $item->product_id)->increment('stock', (int) ceil((float) $item->quantity));
            }
        }
    }

    private function validateInvoice(Request $request): array
    {
        return $request->validate([
            'series' => ['required', 'in:FAC,FS,ALB,REC,PRE'],
            'contact_id' => ['nullable', 'exists:contacts,id'],
            'issue_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'status' => ['required', 'in:draft,pending,partial,paid,cancelled'],
            'payment_method' => ['required', 'in:transferencia,tarjeta,efectivo,bizum'],
            'iva_regime' => ['required', 'in:general,isp,rebu,exento'],
            'irpf_rate' => ['nullable', 'numeric', 'min:0', 'max:30'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'internal_notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['nullable', 'integer'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.imei_serial' => ['nullable', 'string', 'max:64'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.discount_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'items.*.iva_rate' => ['required', 'numeric', 'in:21,10,4,0'],
        ]);
    }
}
