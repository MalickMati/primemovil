@extends('layouts.app')
@section('title', 'Auditoría de Tiendas y Empresas')
@section('page_title', 'Tiendas y Empresas · Control del Auditor')

@section('content')
<div class="bg-white rounded-2xl border border-holded-border overflow-hidden">
    <div class="p-4 lg:p-6 border-b border-holded-border flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-display font-bold text-slate-900">Todas las Tiendas / Empresas ({{ $companies->count() }})</h2>
            <p class="text-xs text-slate-500">Vista completa de datos fiscales, actividad, estado, deshabilitación y eliminación.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('settings.company.create') }}" class="px-4 py-2 rounded-lg bg-holded-coral text-[#0A1622] text-xs font-semibold shadow-sm">
                + Añadir Tienda
            </a>
            <a href="{{ route('auditor.trash') }}" class="px-4 py-2 rounded-lg border border-holded-border text-xs font-semibold text-slate-700 hover:bg-slate-50">
                Ir a Papelera
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 font-semibold uppercase tracking-wider text-slate-500 border-b border-holded-border">
                <tr>
                    <th class="px-5 py-3.5">Tienda / Razón Social</th>
                    <th class="px-5 py-3.5">NIF/CIF & Dirección</th>
                    <th class="px-5 py-3.5">Contacto & IBAN</th>
                    <th class="px-5 py-3.5">Series & IVA</th>
                    <th class="px-5 py-3.5 text-center">Actividad</th>
                    <th class="px-5 py-3.5">Estado</th>
                    <th class="px-5 py-3.5 text-right">Herramientas</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-holded-border">
                @forelse ($companies as $c)
                    <tr class="hover:bg-slate-50/70 align-top {{ $c->trashed() ? 'bg-rose-50/40' : '' }}">
                        <td class="px-5 py-4">
                            <div class="font-bold text-sm text-slate-900">{{ $c->trade_name ?: $c->name }}</div>
                            <div class="text-slate-500">{{ $c->name }}</div>
                            <div class="text-[11px] text-slate-400 mt-0.5">ID #{{ $c->id }} · Alta {{ $c->created_at?->format('d/m/Y') }}</div>
                        </td>
                        <td class="px-5 py-4 space-y-0.5">
                            <div class="font-mono font-semibold text-slate-800">{{ $c->tax_id }}</div>
                            <div class="text-slate-600">{{ $c->address ?: '—' }}</div>
                            <div class="text-slate-500">{{ $c->postal_code }} {{ $c->city }} {{ $c->province ? "({$c->province})" : '' }}</div>
                        </td>
                        <td class="px-5 py-4 space-y-0.5">
                            <div class="text-slate-700">{{ $c->email ?: '—' }}</div>
                            <div class="text-slate-500">{{ $c->phone ?: '—' }}</div>
                            @if ($c->iban)
                                <div class="font-mono text-[11px] text-slate-400">{{ $c->iban }}</div>
                            @endif
                        </td>
                        <td class="px-5 py-4 space-y-0.5">
                            <div>IVA defecto: <span class="font-semibold">{{ number_format((float) $c->default_iva_rate, 0) }}%</span></div>
                            <div class="font-mono text-[11px] text-slate-500">
                                {{ $c->invoice_prefix }} / {{ $c->simplified_prefix }} / {{ $c->quote_prefix }} / {{ $c->credit_prefix }}
                            </div>
                        </td>
                        <td class="px-5 py-4 text-center tabular-nums">
                            <div class="grid grid-cols-2 gap-1 text-[11px]">
                                <span class="px-2 py-0.5 rounded bg-slate-100">Usr: <strong>{{ $c->users_count }}</strong></span>
                                <span class="px-2 py-0.5 rounded bg-slate-100">Cli: <strong>{{ $c->contacts_count }}</strong></span>
                                <span class="px-2 py-0.5 rounded bg-slate-100">Prod: <strong>{{ $c->products_count }}</strong></span>
                                <span class="px-2 py-0.5 rounded bg-slate-100">Doc: <strong>{{ $c->invoices_count }}</strong></span>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            @if ($c->trashed())
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-semibold bg-rose-100 text-rose-800">
                                    En Papelera
                                </span>
                            @elseif ($c->is_active)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-semibold bg-emerald-50 text-emerald-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Activa
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-semibold bg-amber-50 text-amber-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Deshabilitada
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right space-y-1.5 whitespace-nowrap">
                            @if (! $c->trashed())
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('settings.company', ['shop_id' => $c->id]) }}"
                                       class="px-2.5 py-1 rounded-lg border border-holded-border text-slate-700 hover:bg-slate-50 font-semibold">
                                        Editar
                                    </a>
                                    <form method="POST" action="{{ route('auditor.companies.toggle', $c) }}">
                                        @csrf
                                        <button type="submit"
                                                class="px-2.5 py-1 rounded-lg font-semibold {{ $c->is_active ? 'bg-amber-100 text-amber-800 hover:bg-amber-200' : 'bg-emerald-600 text-white hover:bg-emerald-700' }}">
                                            {{ $c->is_active ? 'Deshabilitar' : 'Habilitar' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('auditor.companies.destroy', $c) }}"
                                          onsubmit="return confirm('¿Enviar esta tienda a la papelera? Sus usuarios no podrán iniciar sesión.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 font-semibold">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div class="flex items-center justify-end gap-2">
                                    <form method="POST" action="{{ route('auditor.restore', ['company', $c->id]) }}">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white font-semibold">
                                            Restaurar
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('auditor.force_delete', ['company', $c->id]) }}"
                                          onsubmit="return confirm('¿Eliminar PERMANENTEMENTE esta tienda?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg border border-rose-200 text-rose-600 font-semibold">
                                            Borrar definitivo
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-slate-400">No hay tiendas registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
