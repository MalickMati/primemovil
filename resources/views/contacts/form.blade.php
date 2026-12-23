@extends('layouts.app')
@section('title', $contact->exists ? 'Editar Cliente' : 'Nuevo Cliente')
@section('page_title', $contact->exists ? "Editar: {$contact->name}" : 'Nuevo Cliente')

@section('content')
<form method="POST" action="{{ $contact->exists ? route('contacts.update', $contact) : route('contacts.store') }}"
      class="bg-white rounded-2xl border border-holded-border p-6 max-w-3xl space-y-5">
    @csrf
    @if ($contact->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nombre / Razón Social *</label>
            <input type="text" name="name" value="{{ old('name', $contact->name) }}" required class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">NIF / CIF / NIE</label>
            <input type="text" name="tax_id" value="{{ old('tax_id', $contact->tax_id) }}" placeholder="B12345678 / 12345678Z" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm font-mono">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tipo de cliente</label>
            <select name="type" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm bg-white">
                <option value="particular" @selected(old('type', $contact->type) === 'particular')>Particular</option>
                <option value="empresa" @selected(old('type', $contact->type) === 'empresa')>Empresa (S.L. / S.A.)</option>
                <option value="autonomo" @selected(old('type', $contact->type) === 'autonomo')>Autónomo</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email</label>
            <input type="email" name="email" value="{{ old('email', $contact->email) }}" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Teléfono</label>
            <input type="text" name="phone" value="{{ old('phone', $contact->phone) }}" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Dirección</label>
            <input type="text" name="address" value="{{ old('address', $contact->address) }}" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Código Postal</label>
            <input type="text" name="postal_code" value="{{ old('postal_code', $contact->postal_code) }}" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Ciudad</label>
            <input type="text" name="city" value="{{ old('city', $contact->city) }}" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Provincia</label>
            <input type="text" name="province" value="{{ old('province', $contact->province) }}" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">País</label>
            <input type="text" name="country" value="{{ old('country', $contact->country ?? 'España') }}" required class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
    </div>

    <div class="p-4 rounded-xl bg-slate-50 border border-holded-border space-y-2.5">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Configuración Fiscal España</div>
        <label class="flex items-center gap-2.5 text-sm text-slate-700">
            <input type="checkbox" name="apply_recargo_equivalencia" value="1" @checked(old('apply_recargo_equivalencia', $contact->apply_recargo_equivalencia)) class="rounded text-holded-coral">
            <span>Aplicar Recargo de Equivalencia (+5,2% en IVA 21%)</span>
        </label>
        <label class="flex items-center gap-2.5 text-sm text-slate-700">
            <input type="checkbox" name="is_isp_reseller" value="1" @checked(old('is_isp_reseller', $contact->is_isp_reseller)) class="rounded text-holded-coral">
            <span>Revendedor de móviles B2B · Inversión del Sujeto Pasivo (Art. 84 LIVA)</span>
        </label>
    </div>

    <div class="flex items-center justify-end gap-3 pt-2">
        <a href="{{ route('contacts.index') }}" class="px-4 py-2 rounded-lg border border-holded-border text-sm font-semibold text-slate-700">Cancelar</a>
        <button type="submit" class="px-5 py-2 rounded-lg bg-holded-coral hover:bg-holded-coralHover text-white text-sm font-semibold shadow-sm transition">
            Guardar Cliente
        </button>
    </div>
</form>
@endsection
