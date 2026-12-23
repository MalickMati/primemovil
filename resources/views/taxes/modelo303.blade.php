@extends('layouts.app')
@section('title', "Modelo 303 · Q{$quarter} {$year}")
@section('page_title', "Impuestos España · Modelo 303 (IVA Trimestral)")

@section('content')
<!-- Period Selector -->
<div class="bg-white rounded-2xl border border-holded-border p-5 mb-6 flex flex-wrap items-center justify-between gap-4">
    <form method="GET" action="{{ route('taxes.modelo303') }}" class="flex flex-wrap items-center gap-3">
        <select name="quarter" class="px-3.5 py-2 rounded-lg border border-holded-border text-sm font-semibold bg-white">
            <option value="1" @selected($quarter === 1)>1T · Enero - Marzo</option>
            <option value="2" @selected($quarter === 2)>2T · Abril - Junio</option>
            <option value="3" @selected($quarter === 3)>3T · Julio - Septiembre</option>
            <option value="4" @selected($quarter === 4)>4T · Octubre - Diciembre</option>
        </select>
        <select name="year" class="px-3.5 py-2 rounded-lg border border-holded-border text-sm font-semibold bg-white">
            @foreach (range(now()->year + 1, now()->year - 3) as $y)
                <option value="{{ $y }}" @selected($year === $y)>{{ $y }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold">Consultar</button>
    </form>

    <a href="{{ route('taxes.modelo303.export', ['year' => $year, 'quarter' => $quarter]) }}"
       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition">
        Exportar CSV para Gestoría
    </a>
</div>

<!-- Summary KPIs -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <div class="bg-white rounded-2xl border border-holded-border p-5">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Base Imponible Q{{ $quarter }}</div>
        <div class="text-2xl font-display font-bold text-slate-900 mt-2 tabular-nums">{{ number_format($totalBase, 2, ',', '.') }} €</div>
    </div>
    <div class="bg-white rounded-2xl border border-holded-border p-5">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">IVA Devengado (Repercutido)</div>
        <div class="text-2xl font-display font-bold text-holded-coral mt-2 tabular-nums">{{ number_format($totalIva, 2, ',', '.') }} €</div>
    </div>
    <div class="bg-white rounded-2xl border border-holded-border p-5">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Recargo Equivalencia</div>
        <div class="text-2xl font-display font-bold text-amber-600 mt-2 tabular-nums">{{ number_format($totalRecargo, 2, ',', '.') }} €</div>
    </div>
    <div class="bg-white rounded-2xl border border-holded-border p-5">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Facturado Q{{ $quarter }}</div>
        <div class="text-2xl font-display font-bold text-holded-indigo mt-2 tabular-nums">{{ number_format($totalFacturado, 2, ',', '.') }} €</div>
    </div>
</div>

<!-- AEAT Casillas Breakdown -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-2xl border border-holded-border overflow-hidden">
        <div class="px-6 py-4 border-b border-holded-border">
            <h2 class="text-sm font-display font-bold text-slate-900">Desglose IVA Devengado · Régimen General</h2>
            <p class="text-xs text-slate-500">Periodo {{ $start->format('d/m/Y') }} – {{ $end->format('d/m/Y') }}</p>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-holded-border">
                <tr>
                    <th class="px-6 py-3 text-left">Tipo IVA</th>
                    <th class="px-6 py-3 text-right">Base Imponible</th>
                    <th class="px-6 py-3 text-right">Cuota IVA</th>
                    <th class="px-6 py-3 text-right">Recargo Eq.</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-holded-border">
                @forelse ($ivaRatesSummary as $row)
                    <tr>
                        <td class="px-6 py-3.5 font-semibold text-slate-900">IVA {{ number_format((float) $row->iva_rate, 0) }}%</td>
                        <td class="px-6 py-3.5 text-right tabular-nums">{{ number_format((float) $row->base_imponible, 2, ',', '.') }} €</td>
                        <td class="px-6 py-3.5 text-right font-semibold text-holded-coral tabular-nums">{{ number_format((float) $row->cuota_iva, 2, ',', '.') }} €</td>
                        <td class="px-6 py-3.5 text-right tabular-nums text-amber-700">{{ number_format((float) $row->cuota_recargo, 2, ',', '.') }} €</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-6 py-8 text-center text-slate-400">Sin operaciones en régimen general este trimestre.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white rounded-2xl border border-holded-border overflow-hidden">
        <div class="px-6 py-4 border-b border-holded-border">
            <h2 class="text-sm font-display font-bold text-slate-900">Regímenes Especiales (ISP / REBU / Exento)</h2>
            <p class="text-xs text-slate-500">Operaciones a 0% IVA en factura (Art. 84 LIVA, Bienes Usados, etc.)</p>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-holded-border">
                <tr>
                    <th class="px-6 py-3 text-left">Régimen</th>
                    <th class="px-6 py-3 text-right">Documentos</th>
                    <th class="px-6 py-3 text-right">Base Imponible</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-holded-border">
                @forelse ($specialRegimes as $sr)
                    <tr>
                        <td class="px-6 py-3.5 font-semibold text-slate-900">{{ strtoupper($sr->iva_regime) }}</td>
                        <td class="px-6 py-3.5 text-right tabular-nums">{{ $sr->doc_count }}</td>
                        <td class="px-6 py-3.5 text-right font-semibold tabular-nums">{{ number_format((float) $sr->base_imponible, 2, ',', '.') }} €</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-6 py-8 text-center text-slate-400">Sin operaciones ISP, REBU o exentas este trimestre.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Quarterly Invoices -->
<div class="bg-white rounded-2xl border border-holded-border overflow-hidden">
    <div class="px-6 py-4 border-b border-holded-border">
        <h2 class="text-sm font-display font-bold text-slate-900">Libro Registro de Facturas Emitidas · Q{{ $quarter }} {{ $year }}</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-holded-border">
                <tr>
                    <th class="px-6 py-3 text-left">Fecha</th>
                    <th class="px-6 py-3 text-left">Número</th>
                    <th class="px-6 py-3 text-left">Cliente / NIF</th>
                    <th class="px-6 py-3 text-right">Base</th>
                    <th class="px-6 py-3 text-right">IVA</th>
                    <th class="px-6 py-3 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-holded-border">
                @forelse ($invoices as $inv)
                    <tr>
                        <td class="px-6 py-3 tabular-nums text-slate-500">{{ $inv->issue_date->format('d/m/Y') }}</td>
                        <td class="px-6 py-3 font-semibold"><a href="{{ route('invoices.show', $inv) }}" class="hover:text-holded-coral">{{ $inv->number }}</a></td>
                        <td class="px-6 py-3">{{ $inv->contact?->name ?? 'Cliente Contado' }} <span class="text-xs text-slate-400 font-mono">{{ $inv->contact?->tax_id }}</span></td>
                        <td class="px-6 py-3 text-right tabular-nums">{{ number_format((float) $inv->subtotal, 2, ',', '.') }} €</td>
                        <td class="px-6 py-3 text-right tabular-nums text-holded-coral">{{ number_format((float) $inv->iva_total, 2, ',', '.') }} €</td>
                        <td class="px-6 py-3 text-right font-semibold tabular-nums">{{ number_format((float) $inv->total, 2, ',', '.') }} €</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-8 text-center text-slate-400">No hay facturas emitidas en este trimestre.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
