@extends('layouts.app')
@section('title', $invoice->number)
@section('page_title', $invoice->number)

@section('content')
@php $meta = $invoice->statusMeta(); @endphp

<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div class="flex items-center gap-3">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $meta['bg'] }} {{ $meta['text'] }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $meta['dot'] }}"></span>
            {{ $meta['label'] }}
        </span>
        <span class="text-sm text-slate-500">{{ $invoice->seriesLabel() }} · {{ $invoice->regimeLabel() }}</span>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        @if (in_array($invoice->series, ['PRE', 'ALB'], true))
            <form method="POST" action="{{ route('invoices.convert', $invoice) }}">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition">
                    Convertir a Factura
                </button>
            </form>
        @endif
        <a href="{{ route('invoices.print', ['invoice' => $invoice, 'format' => 'ticket80']) }}" target="_blank"
           class="px-4 py-2 rounded-lg border border-holded-border bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50">
            Ticket 80mm
        </a>
        <a href="{{ route('invoices.print', ['invoice' => $invoice, 'format' => 'a4']) }}" target="_blank"
           class="px-4 py-2 rounded-lg border border-holded-border bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50">
            Imprimir A4
        </a>
        @if (auth()->user()->isAdminOrSuper())
            <a href="{{ route('invoices.edit', $invoice) }}"
               class="px-4 py-2 rounded-lg bg-holded-indigo hover:opacity-90 text-white text-sm font-semibold">
                Editar
            </a>
            <form method="POST" action="{{ route('invoices.destroy', $invoice) }}" onsubmit="return confirm('¿Eliminar este documento?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3 py-2 rounded-lg border border-rose-200 text-rose-600 text-sm font-semibold hover:bg-rose-50">
                    Eliminar
                </button>
            </form>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Document Preview -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-holded-border p-8 space-y-8">
        <div class="flex flex-wrap justify-between gap-6 border-b border-holded-border pb-6">
            <div>
                <div class="text-xl font-display font-bold text-slate-900">{{ $company->name }}</div>
                <div class="text-xs text-slate-500 mt-1 space-y-0.5">
                    <div>NIF/CIF: <span class="font-mono text-slate-700">{{ $company->tax_id }}</span></div>
                    <div>{{ $company->address }} · {{ $company->postal_code }} {{ $company->city }}</div>
                    <div>{{ $company->email }} · {{ $company->phone }}</div>
                </div>
            </div>
            <div class="text-right">
                <div class="text-2xl font-display font-bold text-slate-900">{{ $invoice->seriesLabel() }}</div>
                <div class="text-sm font-semibold text-holded-coral mt-1">Número #{{ str_replace('-', '', $invoice->number) }}</div>
                <div class="text-xs text-slate-500 mt-0.5">Fecha {{ $invoice->issue_date->format('d/m/Y') }}</div>
                @if ($invoice->due_date)
                    <div class="text-xs text-slate-500">Vencimiento {{ $invoice->due_date->format('d/m/Y') }}</div>
                @endif
            </div>
        </div>

        <div>
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Facturado a</div>
            @if ($invoice->contact)
                <div class="font-semibold text-slate-900">
                    <a href="{{ route('contacts.invoices', $invoice->contact) }}" class="hover:text-holded-coral hover:underline">{{ $invoice->contact->name }}</a>
                </div>
                <div class="text-xs text-slate-500 space-y-0.5 mt-0.5">
                    @if ($invoice->contact->tax_id)
                        <div>NIF/CIF: <span class="font-mono">{{ $invoice->contact->tax_id }}</span></div>
                    @endif
                    <div>{{ $invoice->contact->address }} {{ $invoice->contact->postal_code }} {{ $invoice->contact->city }}</div>
                </div>
            @else
                <div class="font-semibold text-slate-900">Cliente Contado</div>
            @endif
        </div>

        <table class="w-full text-sm">
            <thead class="border-b border-holded-border text-xs uppercase text-slate-400">
                <tr>
                    <th class="py-2 text-left">Concepto</th>
                    <th class="py-2 text-right">Cant.</th>
                    <th class="py-2 text-right">Precio</th>
                    <th class="py-2 text-right">IVA</th>
                    <th class="py-2 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-holded-border">
                @foreach ($invoice->items as $item)
                    <tr>
                        <td class="py-3">
                            <div class="font-medium text-slate-900">{{ $item->description }}</div>
                            @if ($item->imei_serial)
                                <div class="text-xs text-slate-400 font-mono">IMEI/S: {{ $item->imei_serial }}</div>
                            @endif
                        </td>
                        <td class="py-3 text-right tabular-nums">{{ number_format((float) $item->quantity, 2, ',', '.') }}</td>
                        <td class="py-3 text-right tabular-nums">{{ number_format((float) $item->unit_price, 2, ',', '.') }} €</td>
                        <td class="py-3 text-right tabular-nums">{{ number_format((float) $item->iva_rate, 0) }}%</td>
                        <td class="py-3 text-right font-semibold tabular-nums">{{ number_format((float) $item->subtotal, 2, ',', '.') }} €</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="flex justify-end">
            <div class="w-full sm:w-72 space-y-2 text-sm border-t border-holded-border pt-4">
                <div class="flex justify-between text-slate-600">
                    <span>Base Imponible</span>
                    <span class="tabular-nums">{{ number_format((float) $invoice->subtotal, 2, ',', '.') }} €</span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>IVA</span>
                    <span class="tabular-nums">{{ number_format((float) $invoice->iva_total, 2, ',', '.') }} €</span>
                </div>
                @if ((float) $invoice->recargo_total > 0)
                    <div class="flex justify-between text-amber-700">
                        <span>Recargo Equivalencia</span>
                        <span class="tabular-nums">{{ number_format((float) $invoice->recargo_total, 2, ',', '.') }} €</span>
                    </div>
                @endif
                @if ((float) $invoice->irpf_total > 0)
                    <div class="flex justify-between text-rose-600">
                        <span>IRPF (-{{ number_format((float) $invoice->irpf_rate, 0) }}%)</span>
                        <span class="tabular-nums">-{{ number_format((float) $invoice->irpf_total, 2, ',', '.') }} €</span>
                    </div>
                @endif
                <div class="flex justify-between text-lg font-display font-bold text-slate-900 pt-2 border-t border-holded-border">
                    <span>TOTAL</span>
                    <span class="tabular-nums">{{ number_format((float) $invoice->total, 2, ',', '.') }} €</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Payments Panel -->
    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-holded-border p-6">
            <h3 class="text-sm font-display font-bold text-slate-900 mb-4">Estado de Cobro</h3>
            <div class="space-y-2 text-sm mb-4">
                <div class="flex justify-between">
                    <span class="text-slate-500">Cobrado</span>
                    <span class="font-semibold text-emerald-600 tabular-nums">{{ number_format((float) $invoice->paid_amount, 2, ',', '.') }} €</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Pendiente</span>
                    <span class="font-bold text-slate-900 tabular-nums">{{ number_format($invoice->remaining_amount, 2, ',', '.') }} €</span>
                </div>
            </div>

            @if ($invoice->remaining_amount > 0 && $invoice->series !== 'PRE' && $invoice->status !== 'cancelled')
                <form method="POST" action="{{ route('invoices.payment', $invoice) }}" class="space-y-3 pt-4 border-t border-holded-border">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Importe (€)</label>
                        <input type="number" step="0.01" min="0.01" max="{{ $invoice->remaining_amount }}" name="amount" value="{{ $invoice->remaining_amount }}" required
                               class="w-full px-3 py-2 rounded-lg border border-holded-border text-sm tabular-nums">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Fecha cobro</label>
                        <input type="date" name="payment_date" value="{{ now()->toDateString() }}" required
                               class="w-full px-3 py-2 rounded-lg border border-holded-border text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Método</label>
                        <select name="method" class="w-full px-3 py-2 rounded-lg border border-holded-border text-sm bg-white">
                            <option value="tarjeta">Tarjeta / TPV</option>
                            <option value="efectivo">Efectivo</option>
                            <option value="transferencia">Transferencia</option>
                            <option value="bizum">Bizum</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition">
                        Registrar cobro
                    </button>
                </form>
            @endif
        </div>

        @if ($invoice->payments->isNotEmpty())
            <div class="bg-white rounded-2xl border border-holded-border p-6">
                <h3 class="text-sm font-display font-bold text-slate-900 mb-3">Historial de cobros</h3>
                <div class="space-y-3">
                    @foreach ($invoice->payments as $pay)
                        <div class="flex items-center justify-between text-xs border-b border-holded-border pb-2 last:border-0 last:pb-0">
                            <div>
                                <div class="font-semibold text-slate-800">{{ $pay->methodLabel() }}</div>
                                <div class="text-slate-400">{{ $pay->payment_date->format('d/m/Y') }}</div>
                            </div>
                            <div class="font-bold text-emerald-600 tabular-nums">{{ number_format((float) $pay->amount, 2, ',', '.') }} €</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
