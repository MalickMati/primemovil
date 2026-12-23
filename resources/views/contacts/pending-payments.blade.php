@extends('layouts.app')
@section('title', "Pagos Pendientes · {$contact->name}")
@section('page_title', "Pagos Pendientes · {$contact->name}")

@section('content')
@if (session('warning'))
    <div class="mb-6 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-sm flex flex-wrap items-center justify-between gap-3">
        <div>
            <div class="font-bold">Aviso de Cobro Pendiente</div>
            <div>{{ session('warning') }}</div>
        </div>
        @if (session('new_invoice_id'))
            <a href="{{ route('invoices.show', session('new_invoice_id')) }}"
               class="px-4 py-2 rounded-lg bg-amber-900 text-white text-xs font-semibold hover:bg-amber-800 transition">
                Ver documento recién creado →
            </a>
        @endif
    </div>
@endif

<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-6">
    <div class="bg-white rounded-2xl border border-holded-border p-5">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Cliente</div>
        <div class="text-lg font-display font-bold text-slate-900 mt-1">{{ $contact->name }}</div>
        <div class="text-xs text-slate-500 font-mono">{{ $contact->tax_id ?: 'Sin NIF/CIF' }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-holded-border p-5">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Documentos con saldo</div>
        <div class="text-2xl font-display font-bold text-slate-900 mt-1 tabular-nums">{{ $pendingInvoices->count() }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-holded-border p-5">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Pendiente Restante</div>
        <div class="text-2xl font-display font-bold text-holded-coral mt-1 tabular-nums">
            {{ number_format($totalRemaining, 2, ',', '.') }} €
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-holded-border overflow-hidden">
    <div class="px-6 py-4 border-b border-holded-border flex items-center justify-between">
        <h2 class="text-base font-display font-bold text-slate-900">Compras anteriores con pago pendiente o parcial</h2>
        <a href="{{ route('invoices.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900">← Volver a documentos</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-holded-border">
                <tr>
                    <th class="px-6 py-3.5">Documento</th>
                    <th class="px-6 py-3.5">Fecha</th>
                    <th class="px-6 py-3.5">Estado</th>
                    <th class="px-6 py-3.5 text-right">Total</th>
                    <th class="px-6 py-3.5 text-right">Pagado</th>
                    <th class="px-6 py-3.5 text-right">Restante</th>
                    <th class="px-6 py-3.5 text-right">Cobrar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-holded-border">
                @forelse ($pendingInvoices as $inv)
                    @php $meta = $inv->statusMeta(); @endphp
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-6 py-4 font-semibold">
                            <a href="{{ route('invoices.show', $inv) }}" class="text-slate-900 hover:text-holded-coral">#{{ str_replace('-', '', $inv->number) }}</a>
                            <div class="text-[11px] text-slate-400">{{ $inv->seriesLabel() }}</div>
                        </td>
                        <td class="px-6 py-4 text-slate-600 tabular-nums">{{ $inv->issue_date->format('d/m/Y') }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold {{ $meta['bg'] }} {{ $meta['text'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $meta['dot'] }}"></span>
                                {{ $meta['label'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right tabular-nums text-slate-600">{{ number_format((float) $inv->total, 2, ',', '.') }} €</td>
                        <td class="px-6 py-4 text-right tabular-nums text-emerald-600 font-medium">{{ number_format((float) $inv->paid_amount, 2, ',', '.') }} €</td>
                        <td class="px-6 py-4 text-right tabular-nums font-bold text-holded-coral">{{ number_format($inv->remaining_amount, 2, ',', '.') }} €</td>
                        <td class="px-6 py-4 text-right">
                            <form method="POST" action="{{ route('invoices.payment', $inv) }}" class="inline-flex items-center gap-2">
                                @csrf
                                <input type="hidden" name="payment_date" value="{{ now()->toDateString() }}">
                                <input type="hidden" name="method" value="tarjeta">
                                <input type="number" step="0.01" min="0.01" max="{{ $inv->remaining_amount }}" name="amount"
                                       value="{{ $inv->remaining_amount }}"
                                       class="w-24 px-2 py-1 rounded-lg border border-holded-border text-xs text-right tabular-nums">
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                                    Cobrar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-emerald-600 font-semibold">
                            Este cliente no tiene pagos pendientes.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
