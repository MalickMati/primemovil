@extends('layouts.app')
@section('title', 'Clientes')
@section('page_title', 'Clientes')

@section('content')
<div class="bg-white rounded-2xl border border-holded-border overflow-hidden">
    <div class="p-4 lg:p-6 border-b border-holded-border flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('contacts.index') }}" class="flex flex-wrap items-center gap-3 flex-1">
            <input type="text" name="q" value="{{ $search }}" placeholder="Buscar cliente por nombre, NIF/CIF, email..."
                   class="w-full sm:w-72 px-3.5 py-2 rounded-lg border border-holded-border text-sm focus:outline-none focus:ring-2 focus:ring-holded-coral/30 focus:border-holded-coral">
            <select name="type" class="px-3 py-2 rounded-lg border border-holded-border text-sm bg-white">
                <option value="">Todos los tipos</option>
                <option value="particular" @selected($type === 'particular')>Particular</option>
                <option value="empresa" @selected($type === 'empresa')>Empresa</option>
                <option value="autonomo" @selected($type === 'autonomo')>Autónomo</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold">Filtrar</button>
        </form>
        <a href="{{ route('contacts.create') }}" class="px-4 py-2 rounded-lg bg-holded-coral hover:bg-holded-coralHover text-white text-sm font-semibold shadow-sm transition">
            + Nuevo Cliente
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-holded-border">
                <tr>
                    <th class="px-6 py-3.5">Nombre / Razón Social</th>
                    <th class="px-6 py-3.5">NIF / CIF</th>
                    <th class="px-6 py-3.5">Tipo</th>
                    <th class="px-6 py-3.5">Régimen Especial</th>
                    <th class="px-6 py-3.5 text-right">Facturas</th>
                    <th class="px-6 py-3.5 text-right">Facturado</th>
                    <th class="px-6 py-3.5 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-holded-border">
                @forelse ($contacts as $c)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-6 py-4">
                            <div class="font-semibold text-slate-900">{{ $c->name }}</div>
                            <div class="text-xs text-slate-400">{{ $c->email }} {{ $c->phone ? '· '.$c->phone : '' }}</div>
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-slate-700">{{ $c->tax_id ?: '—' }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $c->typeLabel() }}</td>
                        <td class="px-6 py-4 space-x-1">
                            @if ($c->apply_recargo_equivalencia)
                                <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[11px] font-semibold">Recargo Eq.</span>
                            @endif
                            @if ($c->is_isp_reseller)
                                <span class="px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 text-[11px] font-semibold">ISP Revendedor</span>
                            @endif
                            @if (! $c->apply_recargo_equivalencia && ! $c->is_isp_reseller)
                                <span class="text-xs text-slate-400">General</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right tabular-nums text-slate-600">{{ $c->invoices_count }}</td>
                        <td class="px-6 py-4 text-right tabular-nums font-semibold text-slate-900">{{ number_format((float) ($c->invoices_sum_total ?? 0), 2, ',', '.') }} €</td>
                        <td class="px-6 py-4 text-right space-x-3 whitespace-nowrap">
                            <a href="{{ route('contacts.invoices', $c) }}" class="text-xs font-semibold text-slate-700 hover:text-holded-coral">Facturas</a>
                            <a href="{{ route('contacts.edit', $c) }}" class="text-xs font-semibold text-holded-indigo hover:underline">Editar</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-10 text-center text-slate-400">No hay clientes registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($contacts->hasPages())
        <div class="px-6 py-4 border-t border-holded-border">{{ $contacts->links() }}</div>
    @endif
</div>
@endsection
