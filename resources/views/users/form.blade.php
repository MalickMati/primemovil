@extends('layouts.app')
@section('title', $managedUser->exists ? "Editar Usuario: {$managedUser->name}" : 'Nuevo Usuario')
@section('page_title', $managedUser->exists ? "Editar Usuario: {$managedUser->name}" : 'Nuevo Usuario')

@section('content')
<form method="POST"
      enctype="multipart/form-data"
      action="{{ $managedUser->exists ? route('users.update', $managedUser) : route('users.store') }}"
      class="bg-white rounded-2xl border border-holded-border p-6 max-w-2xl space-y-5">
    @csrf
    @if ($managedUser->exists) @method('PUT') @endif

    <div class="flex items-center gap-4 pb-4 border-b border-holded-border"
         x-data="{ preview: @json($managedUser->avatar_url) }">
        <template x-if="preview">
            <img :src="preview" alt="{{ $managedUser->name }}" class="w-16 h-16 rounded-full object-cover border-2 border-[#F4C414] shadow-xs">
        </template>
        <template x-if="!preview">
            <div class="w-16 h-16 rounded-full bg-holded-indigo/10 text-holded-indigo flex items-center justify-center text-base font-bold">
                {{ $managedUser->exists ? strtoupper(substr($managedUser->name, 0, 2)) : 'US' }}
            </div>
        </template>
        <div class="flex-1">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Foto de perfil (opcional)</label>
            <input type="file" name="avatar" accept="image/*"
                   @change="if ($event.target.files[0]) { preview = URL.createObjectURL($event.target.files[0]); }"
                   class="text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nombre completo *</label>
            <input type="text" name="name" value="{{ old('name', $managedUser->name) }}" required
                   class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Correo electrónico *</label>
            <input type="email" name="email" value="{{ old('email', $managedUser->email) }}" required
                   class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>

        @if (auth()->user()->isSuperOrAuditor())
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Rol en el sistema *</label>
                <select name="role" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm bg-white">
                    <option value="operator" @selected(old('role', $managedUser->role) === 'operator')>Operador (Solo crear/cobrar)</option>
                    <option value="admin" @selected(old('role', $managedUser->role) === 'admin')>Administrador de Tienda</option>
                    <option value="super_admin" @selected(old('role', $managedUser->role) === 'super_admin')>Super Admin (Todas las tiendas)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tienda asignada</label>
                <select name="company_id" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm bg-white">
                    <option value="">— Todas (solo Super Admin) —</option>
                    @foreach ($shops as $s)
                        <option value="{{ $s->id }}" @selected((string) old('company_id', $managedUser->company_id) === (string) $s->id)>
                            {{ $s->trade_name ?: $s->name }} ({{ $s->city }})
                        </option>
                    @endforeach
                </select>
            </div>
        @else
            <input type="hidden" name="role" value="operator">
            <input type="hidden" name="company_id" value="{{ auth()->user()->company_id }}">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Rol asignado</label>
                <input type="text" value="Operador ({{ auth()->user()->company?->trade_name ?: auth()->user()->company?->name }})" disabled
                       class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm bg-slate-50 text-slate-500">
            </div>
        @endif

        <div class="flex items-end pb-2">
            <label class="flex items-center gap-2.5 text-sm font-medium text-slate-700">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $managedUser->is_active ?? true))
                       class="rounded border-slate-300 text-holded-coral focus:ring-holded-coral">
                <span>Cuenta activa (permitir inicio de sesión)</span>
            </label>
        </div>
    </div>

    @if ($managedUser->exists)
        <div class="pt-4 border-t border-holded-border">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">
                Cambiar contraseña (dejar en blanco para mantener la actual)
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nueva contraseña</label>
                    <input type="password" name="password"
                           class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm" placeholder="Mínimo 8 caracteres">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Confirmar contraseña</label>
                    <input type="password" name="password_confirmation"
                           class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
                </div>
            </div>
        </div>
    @else
        <div class="p-3.5 rounded-xl bg-sky-50 border border-sky-200 text-sky-900 text-xs">
            Se generará automáticamente una contraseña aleatoria segura y se enviará por correo electrónico al usuario junto con sus datos de acceso.
        </div>
    @endif

    <div class="flex items-center justify-end gap-3 pt-2">
        <a href="{{ route('users.index') }}" class="px-4 py-2 rounded-lg border border-holded-border text-sm font-semibold text-slate-700">Cancelar</a>
        <button type="submit" class="px-5 py-2 rounded-lg bg-holded-coral hover:bg-holded-coralHover text-white text-sm font-semibold shadow-sm transition">
            {{ $managedUser->exists ? 'Guardar cambios' : 'Crear y enviar credenciales' }}
        </button>
    </div>
</form>
@endsection
