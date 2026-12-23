@extends('layouts.app')
@section('title', "Facturas de {$contact->name}")
@section('page_title', "Historial de Documentos · {$contact->name}")

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-6">
    <div class="bg-white rounded-2xl border border-holded-border p-5">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Facturado</div>
        <div class="text-2xl font-display font-bold text-slate-900 mt-1 tabular-nums">{{ number_format($totalBilled, 2, ',', '.') }} €</div>
    </div>
    <div class="bg-white rounded-2xl border border-holded-border p-5">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Cobrado</div>
        <div class="text-2xl font-display font-bold text-emerald-600 mt-1 tabular-nums">{{ number_format($totalPaid, 2, ',', '.') }} €</div>
    </div>
    <div class="bg-white rounded-2xl border border-holded-border p-5">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pendiente de Cobro</div>
        <div class="text-2xl font-display font-bold text-holded-coral mt-1 tabular-nums">{{ number_format($totalPending, 2, ',', '.') }} €</div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-holded-border overflow-hidden">
    <div class="px-6 py-4 border-b border-holded-border flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-base font-display font-bold text-slate-900">{{ $contact->name }}</h2>
            <p class="text-xs text-slate-500 font-mono">{{ $contact->tax_id ?: 'Sin NIF/CIF' }} {{ $contact->email ? "· {$contact->email}" : '' }}</p>
        </div>
        <div class="flex items-center gap-2">
            @if ($totalPending > 0)
                <a href="{{ route('contacts.pending_payments', $contact) }}" class="px-3.5 py-2 rounded-lg bg-amber-50 text-amber-800 border border-amber-200 text-xs font-semibold">
                    Ver pagos pendientes
                </a>
            @endif
            <a href="{{ route('contacts.index') }}" class="px-3.5 py-2 rounded-lg border border-holded-border text-xs font-semibold text-slate-700">
                ← Clientes
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-holded-border">
                <tr>
                    <th class="px-6 py-3.5">Documento</th>
                    <th class="px-6 py-3.5">Fecha</th>
                    <th class="px-6 py-3.5 text-right">Base</th>
                    <th class="px-6 py-3.5 text-right">IVA</th>
                    <th class="px-6 py-3.5 text-right">Total</th>
                    <th class="px-6 py-3.5 text-right">Pagado</th>
                    <th class="px-6 py-3.5">Estado</th>
                    <th class="px-6 py-3.5 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-holded-border">
                @forelse ($invoices as $inv)
                    @php $meta = $inv->statusMeta(); @endphp
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-6 py-4 font-semibold">
                            <a href="{{ route('invoices.show', $inv) }}" class="text-slate-900 hover:text-holded-coral">#{{ str_replace('-', '', $inv->number) }}</a>
                            <div class="text-[11px] text-slate-400">{{ $inv->seriesLabel() }}</div>
                        </td>
                        <td class="px-6 py-4 text-slate-600 tabular-nums">{{ $inv->issue_date->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-right tabular-nums text-slate-600">{{ number_format((float) $inv->subtotal, 2, ',', '.') }} €</td>
                        <td class="px-6 py-4 text-right tabular-nums text-slate-600">{{ number_format((float) $inv->iva_total, 2, ',', '.') }} €</td>
                        <td class="px-6 py-4 text-right tabular-nums font-bold text-slate-900">{{ number_format((float) $inv->total, 2, ',', '.') }} €</td>
                        <td class="px-6 py-4 text-right tabular-nums text-emerald-600">{{ number_format((float) $inv->paid_amount, 2, ',', '.') }} €</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold {{ $meta['bg'] }} {{ $meta['text'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $meta['dot'] }}"></span>
                                {{ $meta['label'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('invoices.show', $inv) }}" class="text-xs font-semibold text-holded-indigo hover:underline">Ver</a>
                            <a href="{{ route('invoices.print', $inv) }}" target="_blank" class="text-xs font-semibold text-slate-500 hover:text-slate-900">Imprimir</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-6 py-10 text-center text-slate-400">Este cliente no tiene documentos emitidos.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($invoices->hasPages())
        <div class="px-6 py-4 border-t border-holded-border">{{ $invoices->links() }}</div>
    @endif
</div>
@endsection
