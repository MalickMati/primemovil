@extends('layouts.app')
@section('title', 'Móviles y Accesorios')
@section('page_title', 'Catálogo · Móviles y Accesorios')

@section('content')
<div class="bg-white rounded-2xl border border-holded-border overflow-hidden">
    <div class="p-4 lg:p-6 border-b border-holded-border flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('products.index') }}" class="flex flex-wrap items-center gap-3 flex-1">
            <input type="text" name="q" value="{{ $search }}" placeholder="Buscar por nombre o SKU..."
                   class="w-full sm:w-72 px-3.5 py-2 rounded-lg border border-holded-border text-sm">
            <select name="category" class="px-3 py-2 rounded-lg border border-holded-border text-sm bg-white">
                <option value="">Todas las categorías</option>
                <option value="moviles" @selected($category === 'moviles')>Móviles</option>
                <option value="accesorios" @selected($category === 'accesorios')>Accesorios</option>
                <option value="reparaciones" @selected($category === 'reparaciones')>Reparaciones</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold">Filtrar</button>
        </form>
        <a href="{{ route('products.create') }}" class="px-4 py-2 rounded-lg bg-holded-coral hover:bg-holded-coralHover text-white text-sm font-semibold shadow-sm transition">
            + Nuevo Producto
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-holded-border">
                <tr>
                    <th class="px-6 py-3.5">SKU</th>
                    <th class="px-6 py-3.5">Producto / Servicio</th>
                    <th class="px-6 py-3.5">Categoría</th>
                    <th class="px-6 py-3.5 text-right">Precio (sin IVA)</th>
                    <th class="px-6 py-3.5 text-right">IVA</th>
                    <th class="px-6 py-3.5 text-right">PVP (con IVA)</th>
                    <th class="px-6 py-3.5 text-right">Stock</th>
                    <th class="px-6 py-3.5 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-holded-border">
                @forelse ($products as $p)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-6 py-4 font-mono text-xs text-slate-500">{{ $p->sku }}</td>
                        <td class="px-6 py-4">
                            <div class="font-semibold text-slate-900">{{ $p->name }}</div>
                            @if ($p->description)
                                <div class="text-xs text-slate-400 truncate max-w-xs">{{ $p->description }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-slate-600">{{ $p->categoryLabel() }}</td>
                        <td class="px-6 py-4 text-right tabular-nums text-slate-600">{{ number_format((float) $p->price_without_iva, 2, ',', '.') }} €</td>
                        <td class="px-6 py-4 text-right tabular-nums text-slate-600">{{ number_format((float) $p->iva_rate, 0) }}%</td>
                        <td class="px-6 py-4 text-right tabular-nums font-semibold text-slate-900">{{ number_format($p->price_with_iva, 2, ',', '.') }} €</td>
                        <td class="px-6 py-4 text-right tabular-nums">
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $p->stock <= 3 ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-700' }}">
                                {{ $p->stock }} uds
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('products.edit', $p) }}" class="text-xs font-semibold text-holded-indigo hover:underline">Editar</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-6 py-10 text-center text-slate-400">No hay productos en el catálogo.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($products->hasPages())
        <div class="px-6 py-4 border-t border-holded-border">{{ $products->links() }}</div>
    @endif
</div>
@endsection
