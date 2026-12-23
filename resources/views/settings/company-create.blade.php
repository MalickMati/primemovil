@extends('layouts.app')
@section('title', 'Nueva Tienda')
@section('page_title', 'Crear Nueva Tienda')

@section('content')
<form method="POST" action="{{ route('settings.company.store') }}"
      class="bg-white rounded-2xl border border-holded-border p-6 max-w-3xl space-y-5">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Razón Social *</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="PrimeMovil Valencia S.L." class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nombre Comercial (Tienda)</label>
            <input type="text" name="trade_name" value="{{ old('trade_name') }}" placeholder="PrimeMovil Valencia" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">NIF / CIF *</label>
            <input type="text" name="tax_id" value="{{ old('tax_id') }}" required placeholder="B98765432" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm font-mono">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">IVA por defecto</label>
            <select name="default_iva_rate" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm bg-white">
                <option value="21" selected>21% · General</option>
                <option value="10">10% · Reducido</option>
                <option value="4">4% · Superreducido</option>
                <option value="0">0% · Exento</option>
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Dirección</label>
            <input type="text" name="address" value="{{ old('address') }}" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Código Postal</label>
            <input type="text" name="postal_code" value="{{ old('postal_code') }}" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Ciudad</label>
            <input type="text" name="city" value="{{ old('city') }}" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Provincia</label>
            <input type="text" name="province" value="{{ old('province') }}" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">País *</label>
            <input type="text" name="country" value="{{ old('country', 'España') }}" required class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email de tienda (remitente facturas)</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="valencia@primemovil.es" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Teléfono</label>
            <input type="text" name="phone" value="{{ old('phone') }}" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-2 border-t border-holded-border">
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Prefijo Factura</label>
            <input type="text" name="invoice_prefix" value="{{ old('invoice_prefix', 'FAC') }}" required class="w-full px-3 py-2 rounded-lg border border-holded-border text-sm font-mono">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Prefijo Ticket (FS)</label>
            <input type="text" name="simplified_prefix" value="{{ old('simplified_prefix', 'FS') }}" required class="w-full px-3 py-2 rounded-lg border border-holded-border text-sm font-mono">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Prefijo Presupuesto</label>
            <input type="text" name="quote_prefix" value="{{ old('quote_prefix', 'PRE') }}" required class="w-full px-3 py-2 rounded-lg border border-holded-border text-sm font-mono">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Prefijo Rectificativa</label>
            <input type="text" name="credit_prefix" value="{{ old('credit_prefix', 'REC') }}" required class="w-full px-3 py-2 rounded-lg border border-holded-border text-sm font-mono">
        </div>
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Pie legal de factura</label>
        <textarea name="invoice_footer" rows="2" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">{{ old('invoice_footer') }}</textarea>
    </div>

    <div class="flex justify-end gap-3">
        <a href="{{ route('settings.company') }}" class="px-4 py-2.5 rounded-lg border border-holded-border text-sm font-semibold text-slate-700">Cancelar</a>
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-holded-coral hover:bg-holded-coralHover text-white text-sm font-semibold shadow-sm transition">
            Crear Tienda
        </button>
    </div>
</form>
@endsection
