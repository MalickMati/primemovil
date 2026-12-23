@extends('layouts.app')
@section('title', 'Facturas y Documentos')
@section('page_title', request('series') === 'PRE' ? 'Presupuestos' : 'Facturas y Tickets')

@section('content')
<div class="bg-white rounded-2xl border border-holded-border overflow-hidden">
    <!-- Filter Bar -->
    <div class="p-4 lg:p-6 border-b border-holded-border flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('invoices.index') }}" class="flex flex-wrap items-center gap-3 flex-1">
            <input type="text" name="q" value="{{ $search }}" placeholder="Buscar por nº, cliente o NIF/CIF..."
                   class="w-full sm:w-64 px-3.5 py-2 rounded-lg border border-holded-border text-sm focus:outline-none focus:ring-2 focus:ring-holded-coral/30 focus:border-holded-coral">

            <select name="series" class="px-3 py-2 rounded-lg border border-holded-border text-sm bg-white">
                <option value="">Todas las series</option>
                <option value="FAC" @selected($series === 'FAC')>Facturas (FAC)</option>
                <option value="FS" @selected($series === 'FS')>F. Simplificadas (FS)</option>
                <option value="ALB" @selected($series === 'ALB')>Albaranes (ALB)</option>
                <option value="REC" @selected($series === 'REC')>Rectificativas (REC)</option>
                <option value="PRE" @selected($series === 'PRE')>Presupuestos (PRE)</option>
            </select>

            <select name="status" class="px-3 py-2 rounded-lg border border-holded-border text-sm bg-white">
                <option value="">Todos los estados</option>
                <option value="pending" @selected($status === 'pending')>Pendiente</option>
                <option value="partial" @selected($status === 'partial')>Parcial</option>
                <option value="paid" @selected($status === 'paid')>Pagada</option>
                <option value="overdue" @selected($status === 'overdue')>Vencida</option>
                <option value="draft" @selected($status === 'draft')>Borrador</option>
                <option value="cancelled" @selected($status === 'cancelled')>Anulada</option>
            </select>

            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 transition">
                Filtrar
            </button>
            @if ($search || $series || $status)
                <a href="{{ route('invoices.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">Limpiar</a>
            @endif
        </form>

        <div class="flex items-center gap-2">
            <a href="{{ route('invoices.create', ['series' => 'PRE']) }}" class="px-3 py-2 rounded-lg border border-holded-border text-xs font-semibold text-slate-700 hover:bg-slate-50">
                + Presupuesto
            </a>
            <a href="{{ route('invoices.create', ['series' => 'FAC']) }}" class="px-4 py-2 rounded-lg bg-holded-coral hover:bg-holded-coralHover text-white text-sm font-semibold shadow-sm transition">
                + Nueva Factura
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-holded-border">
                <tr>
                    <th class="px-6 py-3.5">Documento</th>
                    <th class="px-6 py-3.5">Cliente / NIF</th>
                    <th class="px-6 py-3.5">Emisión</th>
                    <th class="px-6 py-3.5">Régimen</th>
                    <th class="px-6 py-3.5 text-right">Base</th>
                    <th class="px-6 py-3.5 text-right">IVA</th>
                    <th class="px-6 py-3.5 text-right">Total</th>
                    <th class="px-6 py-3.5">Estado</th>
                    <th class="px-6 py-3.5 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-holded-border">
                @forelse ($invoices as $inv)
                    @php $meta = $inv->statusMeta(); @endphp
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-6 py-4">
                            <a href="{{ route('invoices.show', $inv) }}" class="font-semibold text-slate-900 hover:text-holded-coral">{{ $inv->number }}</a>
                            <div class="text-[11px] text-slate-400">{{ $inv->seriesLabel() }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-slate-800">{{ $inv->contact?->name ?? 'Cliente Contado' }}</div>
                            @if ($inv->contact?->tax_id)
                                <div class="text-xs text-slate-400 font-mono">{{ $inv->contact->tax_id }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-slate-600 tabular-nums">
                            {{ $inv->issue_date->format('d/m/Y') }}
                            @if ($inv->due_date)
                                <div class="text-[11px] text-slate-400">Venc. {{ $inv->due_date->format('d/m/Y') }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-xs text-slate-600">{{ strtoupper($inv->iva_regime) }}</td>
                        <td class="px-6 py-4 text-right text-slate-600 tabular-nums">{{ number_format((float) $inv->subtotal, 2, ',', '.') }} €</td>
                        <td class="px-6 py-4 text-right text-slate-600 tabular-nums">{{ number_format((float) $inv->iva_total, 2, ',', '.') }} €</td>
                        <td class="px-6 py-4 text-right font-bold text-slate-900 tabular-nums">{{ number_format((float) $inv->total, 2, ',', '.') }} €</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold {{ $meta['bg'] }} {{ $meta['text'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $meta['dot'] }}"></span>
                                {{ $meta['label'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('invoices.print', $inv) }}" target="_blank" class="text-xs font-semibold text-slate-500 hover:text-slate-900">Imprimir</a>
                            @if (auth()->user()->isAdminOrSuper())
                                <a href="{{ route('invoices.edit', $inv) }}" class="text-xs font-semibold text-holded-indigo hover:underline">Editar</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-6 py-12 text-center text-slate-400">No se encontraron documentos con estos filtros.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($invoices->hasPages())
        <div class="px-6 py-4 border-t border-holded-border">
            {{ $invoices->links() }}
        </div>
    @endif
</div>
@endsection
