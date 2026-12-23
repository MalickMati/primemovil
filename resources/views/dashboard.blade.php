@extends('layouts.app')
@section('title', 'Resumen')
@section('page_title', 'Resumen · ' . ($company->trade_name ?: $company->name))

@section('content')
<!-- KPI Cards Row (Holded Style) -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
    <div class="bg-white rounded-2xl border border-holded-border p-5 shadow-xs">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Facturado {{ $year }}</span>
            <span class="w-8 h-8 rounded-lg bg-indigo-50 text-holded-indigo flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
        </div>
        <div class="text-2xl font-display font-bold text-slate-900 tabular-nums">
            {{ number_format((float) $totalInvoicedYear, 2, ',', '.') }} €
        </div>
        <div class="mt-2 text-xs text-slate-500 tabular-nums">
            Base imponible: <span class="font-semibold text-slate-700">{{ number_format((float) $totalBaseYear, 2, ',', '.') }} €</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-holded-border p-5 shadow-xs">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">IVA Repercutido Q{{ $quarter }}</span>
            <span class="w-8 h-8 rounded-lg bg-rose-50 text-holded-coral flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
            </span>
        </div>
        <div class="text-2xl font-display font-bold text-slate-900 tabular-nums">
            {{ number_format((float) $totalIvaQuarter, 2, ',', '.') }} €
        </div>
        <div class="mt-2 text-xs text-slate-500">
            <a href="{{ route('taxes.modelo303', ['year' => $year, 'quarter' => $quarter]) }}" class="text-holded-coral font-semibold hover:underline">
                Ver Modelo 303 Q{{ $quarter }} →
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-holded-border p-5 shadow-xs">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pendiente de cobro</span>
            <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
        </div>
        <div class="text-2xl font-display font-bold text-slate-900 tabular-nums">
            {{ number_format((float) $totalPending, 2, ',', '.') }} €
        </div>
        <div class="mt-2 text-xs">
            @if ($overdueCount > 0)
                <a href="{{ route('invoices.index', ['status' => 'overdue']) }}" class="text-rose-600 font-semibold hover:underline">
                    {{ $overdueCount }} {{ $overdueCount === 1 ? 'factura vencida' : 'facturas vencidas' }}
                </a>
            @else
                <span class="text-emerald-600 font-medium">Sin facturas vencidas</span>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-holded-border p-5 shadow-xs">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Cobrado este mes</span>
            <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
        </div>
        <div class="text-2xl font-display font-bold text-slate-900 tabular-nums">
            {{ number_format((float) $totalCollectedMonth, 2, ',', '.') }} €
        </div>
        <div class="mt-2 text-xs text-slate-500">
            {{ ucfirst(now()->translatedFormat('F Y')) }}
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Monthly Revenue & IVA Chart -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-holded-border p-6">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <div>
                <h2 class="text-base font-display font-bold text-slate-900">Evolución de Ventas e IVA</h2>
                <p class="text-xs text-slate-500">Últimos 6 meses · Base Imponible, IVA Repercutido y Cobrado (€)</p>
            </div>
        </div>
        <div class="h-72">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- IVA & Category Breakdown -->
    <div class="bg-white rounded-2xl border border-holded-border p-6 flex flex-col justify-between">
        <div>
            <h2 class="text-base font-display font-bold text-slate-900">Desglose por Tipo de IVA</h2>
            <p class="text-xs text-slate-500 mb-4">Distribución de base imponible {{ $year }}</p>
            <div class="h-44 flex items-center justify-center">
                <canvas id="ivaChart"></canvas>
            </div>
        </div>

        <div class="mt-5 pt-4 border-t border-holded-border space-y-2.5">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Ventas por Categoría</div>
            @php
                $catLabels = ['moviles' => 'Móviles', 'accesorios' => 'Accesorios', 'reparaciones' => 'Reparaciones', 'otros' => 'Otros'];
                $catTotal = max(1, (float) $categoryBreakdown->sum('total_base'));
            @endphp
            @forelse ($categoryBreakdown as $cat)
                @php $pct = round(((float) $cat->total_base / $catTotal) * 100); @endphp
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="font-medium text-slate-700">{{ $catLabels[$cat->category] ?? ucfirst($cat->category) }}</span>
                        <span class="text-slate-500 tabular-nums">{{ number_format((float) $cat->total_base, 2, ',', '.') }} € ({{ $pct }}%)</span>
                    </div>
                    <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-holded-indigo rounded-full" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400">Sin ventas registradas todavía.</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Recent Invoices Table -->
<div class="bg-white rounded-2xl border border-holded-border overflow-hidden">
    <div class="px-6 py-4 border-b border-holded-border flex items-center justify-between">
        <div>
            <h2 class="text-base font-display font-bold text-slate-900">Últimos documentos</h2>
            <p class="text-xs text-slate-500">Facturas, tickets simplificados y presupuestos recientes</p>
        </div>
        <a href="{{ route('invoices.index') }}" class="text-xs font-semibold text-holded-coral hover:underline">Ver todos →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-holded-border">
                <tr>
                    <th class="px-6 py-3">Número</th>
                    <th class="px-6 py-3">Cliente</th>
                    <th class="px-6 py-3">Fecha</th>
                    <th class="px-6 py-3 text-right">Base</th>
                    <th class="px-6 py-3 text-right">IVA</th>
                    <th class="px-6 py-3 text-right">Total</th>
                    <th class="px-6 py-3">Estado</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-holded-border">
                @forelse ($recentInvoices as $inv)
                    @php $meta = $inv->statusMeta(); @endphp
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-6 py-3.5 font-semibold text-slate-900">
                            <a href="{{ route('invoices.show', $inv) }}" class="hover:text-holded-coral">{{ $inv->number }}</a>
                            <span class="ml-1.5 text-[11px] font-medium text-slate-400">{{ $inv->seriesLabel() }}</span>
                        </td>
                        <td class="px-6 py-3.5 text-slate-700">{{ $inv->contact?->name ?? 'Cliente Contado' }}</td>
                        <td class="px-6 py-3.5 text-slate-500 tabular-nums">{{ $inv->issue_date->format('d/m/Y') }}</td>
                        <td class="px-6 py-3.5 text-right text-slate-600 tabular-nums">{{ number_format((float) $inv->subtotal, 2, ',', '.') }} €</td>
                        <td class="px-6 py-3.5 text-right text-slate-600 tabular-nums">{{ number_format((float) $inv->iva_total, 2, ',', '.') }} €</td>
                        <td class="px-6 py-3.5 text-right font-semibold text-slate-900 tabular-nums">{{ number_format((float) $inv->total, 2, ',', '.') }} €</td>
                        <td class="px-6 py-3.5">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold {{ $meta['bg'] }} {{ $meta['text'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $meta['dot'] }}"></span>
                                {{ $meta['label'] }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-slate-400">No hay documentos todavía.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const monthsData = @json($months);
    const ivaData = @json($ivaBreakdown);

    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: monthsData.map(m => m.label),
            datasets: [
                {
                    label: 'Base Imponible (€)',
                    data: monthsData.map(m => m.base),
                    backgroundColor: '#0A1622',
                    borderRadius: 6,
                    barPercentage: 0.55,
                },
                {
                    label: 'IVA Repercutido (€)',
                    data: monthsData.map(m => m.iva),
                    backgroundColor: '#F4C414',
                    borderRadius: 6,
                    barPercentage: 0.55,
                },
                {
                    label: 'Cobrado (€)',
                    data: monthsData.map(m => m.collected),
                    type: 'line',
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    borderWidth: 2.5,
                    tension: 0.35,
                    pointRadius: 3,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, font: { size: 12 } } }
            },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, grid: { color: '#F1F5F9' } }
            }
        }
    });

    const ivaLabels = ivaData.length ? ivaData.map(i => `IVA ${Number(i.iva_rate)}%`) : ['Sin datos'];
    const ivaValues = ivaData.length ? ivaData.map(i => Number(i.base_sum)) : [1];
    const ivaColors = ivaData.length ? ['#F4C414', '#0A1622', '#1B365D', '#10B981'] : ['#E2E8F0'];

    new Chart(document.getElementById('ivaChart'), {
        type: 'doughnut',
        data: {
            labels: ivaLabels,
            datasets: [{ data: ivaValues, backgroundColor: ivaColors, borderWidth: 0 }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: { position: 'right', labels: { usePointStyle: true, boxWidth: 8, font: { size: 11 } } }
            }
        }
    });
</script>
@endpush
