@extends('layouts.app')
@section('title', __('Mi Perfil'))
@section('page_title', __('Mi Perfil'))

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 max-w-4xl">
    <form method="POST" enctype="multipart/form-data" action="{{ route('settings.profile.update') }}" class="bg-white rounded-2xl border border-holded-border p-6 space-y-4">
        @csrf
        @method('PUT')
        <h2 class="text-base font-display font-bold text-slate-900">{{ __('Datos de usuario') }}</h2>

        <div class="flex items-center gap-4 pb-3 border-b border-holded-border"
             x-data="{ preview: @json($user->avatar_url) }">
            <template x-if="preview">
                <img :src="preview" alt="{{ $user->name }}" class="w-16 h-16 rounded-full object-cover border-2 border-[#F4C414] shadow-xs">
            </template>
            <template x-if="!preview">
                <div class="w-16 h-16 rounded-full bg-holded-indigo text-white flex items-center justify-center text-base font-bold">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
            </template>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Foto de perfil</label>
                <input type="file" name="avatar" accept="image/*"
                       @change="if ($event.target.files[0]) { preview = URL.createObjectURL($event.target.files[0]); }"
                       class="text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">{{ __('Nombre') }}</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">{{ __('Email (no modificable)') }}</label>
            <input type="email" value="{{ $user->email }}" disabled class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm bg-slate-50 text-slate-500 cursor-not-allowed">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">{{ __('Idioma preferido') }}</label>
            <select name="locale" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm bg-white">
                <option value="es" @selected(old('locale', $user->locale ?? 'es') === 'es')>Español (España)</option>
                <option value="en" @selected(old('locale', $user->locale ?? 'es') === 'en')>English</option>
            </select>
        </div>
        <div class="text-xs text-slate-500">
            Rol actual: <span class="font-semibold text-slate-800">{{ $user->roleLabel() }}</span>
        </div>
        <button type="submit" class="px-5 py-2 rounded-lg bg-holded-coral hover:bg-holded-coralHover text-white text-sm font-semibold">
            {{ __('Actualizar perfil') }}
        </button>
    </form>

    <form method="POST" action="{{ route('settings.password.update') }}" class="bg-white rounded-2xl border border-holded-border p-6 space-y-4">
        @csrf
        @method('PUT')
        <h2 class="text-base font-display font-bold text-slate-900">{{ __('Cambiar contraseña') }}</h2>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">{{ __('Contraseña actual') }}</label>
            <input type="password" name="current_password" required class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">{{ __('Nueva contraseña') }}</label>
            <input type="password" name="password" required class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">{{ __('Confirmar nueva contraseña') }}</label>
            <input type="password" name="password_confirmation" required class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">
        </div>
        <button type="submit" class="px-5 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold">
            {{ __('Actualizar contraseña') }}
        </button>
    </form>
</div>
@endsection
