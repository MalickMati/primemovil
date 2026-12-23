@extends('layouts.app')
@section('title', $product->exists ? 'Editar Producto' : 'Nuevo Producto')
@section('page_title', $product->exists ? "Editar: {$product->name}" : 'Nuevo Producto')

@section('content')
<form method="POST" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}"
      class="bg-white rounded-2xl border border-holded-border p-6 max-w-2xl space-y-4">
    @csrf
    @if ($product->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">SKU *</label>
            <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required placeholder="PM-IP16P-256" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm font-mono">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Categoría</label>
            <select name="category" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm bg-white">
                <option value="moviles" @selected(old('category', $product->category) === 'moviles')>Móviles</option>
                <option value="accesorios" @selected(old('category', $product->category) === 'accesorios')>Accesorios</option>
                <option value="reparaciones" @selected(old('category', $product->category) === 'reparaciones')>Reparaciones</option>
                <option value="otros" @selected(old('category', $product->category) === 'otros')>Otros</option>
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nombre del producto / servicio *</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Descripción</label>
            <textarea name="description" rows="2" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">{{ old('description', $product->description) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Precio Base (sin IVA) *</label>
            <input type="number" step="0.0001" min="0" name="price_without_iva" value="{{ old('price_without_iva', $product->price_without_iva) }}" required class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm tabular-nums">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tipo de IVA (España)</label>
            <select name="iva_rate" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm bg-white">
                <option value="21" @selected((float) old('iva_rate', $product->iva_rate) === 21.0)>21% · IVA General</option>
                <option value="10" @selected((float) old('iva_rate', $product->iva_rate) === 10.0)>10% · IVA Reducido</option>
                <option value="4" @selected((float) old('iva_rate', $product->iva_rate) === 4.0)>4% · IVA Superreducido</option>
                <option value="0" @selected((float) old('iva_rate', $product->iva_rate) === 0.0)>0% · Exento / REBU</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Coste (opcional)</label>
            <input type="number" step="0.01" min="0" name="cost_price" value="{{ old('cost_price', $product->cost_price) }}" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm tabular-nums">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Stock</label>
            <input type="number" min="0" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm tabular-nums">
        </div>
    </div>

    <label class="flex items-center gap-2 text-sm text-slate-700 pt-1">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true)) class="rounded text-holded-coral">
        Producto activo en catálogo
    </label>

    <div class="flex items-center justify-end gap-3 pt-2">
        <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-lg border border-holded-border text-sm font-semibold text-slate-700">Cancelar</a>
        <button type="submit" class="px-5 py-2 rounded-lg bg-holded-coral hover:bg-holded-coralHover text-white text-sm font-semibold shadow-sm transition">
            Guardar Producto
        </button>
    </div>
</form>
@endsection
