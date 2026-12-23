@extends('layouts.app')
@section('title', 'Tiendas y Datos Fiscales')
@section('page_title', 'Configuración Fiscal · ' . ($company->trade_name ?: $company->name))

@section('content')
@if (auth()->user()->isSuperOrAuditor())
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            @foreach ($shops as $s)
                <a href="{{ route('settings.company', ['shop_id' => $s->id]) }}"
                   class="px-4 py-2 rounded-xl text-xs font-semibold border transition {{ $s->id === $company->id ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-holded-border hover:bg-slate-50' }}">
                    {{ $s->trade_name ?: $s->name }} ({{ $s->city }})
                </a>
            @endforeach
        </div>
        <a href="{{ route('settings.company.create') }}"
           class="px-4 py-2 rounded-xl bg-holded-coral hover:bg-holded-coralHover text-white text-xs font-semibold shadow-sm transition">
            + Nueva Tienda
        </a>
    </div>
@endif

<form method="POST" action="{{ route('settings.company.update', $company) }}"
      class="bg-white rounded-2xl border border-holded-border p-6 max-w-3xl space-y-5">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Razón Social *</label>
            <input type="text" name="name" value="{{ old('name', $company->name) }}" required class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nombre Comercial (Tienda)</label>
            <input type="text" name="trade_name" value="{{ old('trade_name', $company->trade_name) }}" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">NIF / CIF *</label>
            <input type="text" name="tax_id" value="{{ old('tax_id', $company->tax_id) }}" required class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm font-mono">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">IVA por defecto</label>
            <select name="default_iva_rate" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm bg-white">
                <option value="21" @selected((float) $company->default_iva_rate === 21.0)>21% · General</option>
                <option value="10" @selected((float) $company->default_iva_rate === 10.0)>10% · Reducido</option>
                <option value="4" @selected((float) $company->default_iva_rate === 4.0)>4% · Superreducido</option>
                <option value="0" @selected((float) $company->default_iva_rate === 0.0)>0% · Exento</option>
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Dirección</label>
            <input type="text" name="address" value="{{ old('address', $company->address) }}" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Código Postal</label>
            <input type="text" name="postal_code" value="{{ old('postal_code', $company->postal_code) }}" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Ciudad</label>
            <input type="text" name="city" value="{{ old('city', $company->city) }}" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Provincia</label>
            <input type="text" name="province" value="{{ old('province', $company->province) }}" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">País</label>
            <input type="text" name="country" value="{{ old('country', $company->country) }}" required class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email</label>
            <input type="email" name="email" value="{{ old('email', $company->email) }}" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Teléfono</label>
            <input type="text" name="phone" value="{{ old('phone', $company->phone) }}" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">IBAN Cuenta Bancaria (interno)</label>
            <input type="text" name="iban" value="{{ old('iban', $company->iban) }}" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm font-mono">
        </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-2 border-t border-holded-border">
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Prefijo Factura</label>
            <input type="text" name="invoice_prefix" value="{{ old('invoice_prefix', $company->invoice_prefix) }}" required class="w-full px-3 py-2 rounded-lg border border-holded-border text-sm font-mono">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Prefijo Ticket (FS)</label>
            <input type="text" name="simplified_prefix" value="{{ old('simplified_prefix', $company->simplified_prefix) }}" required class="w-full px-3 py-2 rounded-lg border border-holded-border text-sm font-mono">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Prefijo Presupuesto</label>
            <input type="text" name="quote_prefix" value="{{ old('quote_prefix', $company->quote_prefix) }}" required class="w-full px-3 py-2 rounded-lg border border-holded-border text-sm font-mono">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Prefijo Rectificativa</label>
            <input type="text" name="credit_prefix" value="{{ old('credit_prefix', $company->credit_prefix) }}" required class="w-full px-3 py-2 rounded-lg border border-holded-border text-sm font-mono">
        </div>
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Pie legal de factura</label>
        <textarea name="invoice_footer" rows="2" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">{{ old('invoice_footer', $company->invoice_footer) }}</textarea>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-holded-coral hover:bg-holded-coralHover text-white text-sm font-semibold shadow-sm transition">
            Guardar configuración
        </button>
    </div>
</form>
@endsection
