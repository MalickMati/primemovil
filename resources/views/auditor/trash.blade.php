@extends('layouts.app')
@section('title', 'Papelera · Auditoría')
@section('page_title', 'Papelera del Sistema (Restaurar o Eliminar Permanentemente)')

@section('content')
<div class="space-y-6">
    @php
        $sections = [
            ['title' => 'Facturas y Documentos Eliminados', 'type' => 'invoice', 'items' => $deletedInvoices, 'label' => fn($i) => "#".str_replace('-', '', $i->number)." · ".number_format((float)$i->total, 2, ',', '.')." €"],
            ['title' => 'Clientes Eliminados', 'type' => 'contact', 'items' => $deletedContacts, 'label' => fn($c) => "{$c->name} ({$c->tax_id})"],
            ['title' => 'Productos Eliminados', 'type' => 'product', 'items' => $deletedProducts, 'label' => fn($p) => "{$p->sku} · {$p->name}"],
            ['title' => 'Usuarios Eliminados', 'type' => 'user', 'items' => $deletedUsers, 'label' => fn($u) => "{$u->name} ({$u->email})"],
            ['title' => 'Tiendas Eliminadas', 'type' => 'company', 'items' => $deletedCompanies, 'label' => fn($co) => "{$co->name} ({$co->tax_id})"],
        ];
    @endphp

    @foreach ($sections as $sec)
        <div class="bg-white rounded-2xl border border-holded-border overflow-hidden">
            <div class="px-6 py-4 border-b border-holded-border flex items-center justify-between">
                <h2 class="text-sm font-display font-bold text-slate-900">{{ $sec['title'] }} ({{ $sec['items']->count() }})</h2>
            </div>
            <div class="divide-y divide-holded-border">
                @forelse ($sec['items'] as $item)
                    <div class="px-6 py-3.5 flex flex-wrap items-center justify-between gap-3 text-sm">
                        <div>
                            <div class="font-semibold text-slate-900">{{ $sec['label']($item) }}</div>
                            <div class="text-xs text-slate-400">Eliminado: {{ $item->deleted_at->format('d/m/Y H:i') }}</div>
                        </div>
                        <div class="flex items-center gap-2">
                            <form method="POST" action="{{ route('auditor.restore', [$sec['type'], $item->id]) }}">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                                    Restaurar
                                </button>
                            </form>
                            <form method="POST" action="{{ route('auditor.force_delete', [$sec['type'], $item->id]) }}"
                                  onsubmit="return confirm('¿Eliminar PERMANENTEMENTE? Esta acción no se puede deshacer.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-semibold">
                                    Eliminar permanente
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-6 text-xs text-slate-400">Sin registros en papelera.</div>
                @endforelse
            </div>
        </div>
    @endforeach
</div>
@endsection
