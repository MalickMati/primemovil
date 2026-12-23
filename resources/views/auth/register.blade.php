@extends('layouts.guest')
@section('title', 'Crear Cuenta')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-display font-bold text-slate-900">Crear cuenta</h1>
        <p class="text-sm text-slate-500 mt-1">Configura tu acceso a PrimeMovil</p>
    </div>

    @if ($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nombre completo</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-holded-coral/30 focus:border-holded-coral">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Correo electrónico</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-holded-coral/30 focus:border-holded-coral">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Contraseña (mín. 8 caracteres)</label>
            <input type="password" name="password" required
                   class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-holded-coral/30 focus:border-holded-coral">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Confirmar contraseña</label>
            <input type="password" name="password_confirmation" required
                   class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-holded-coral/30 focus:border-holded-coral">
        </div>
        <button type="submit"
                class="w-full py-2.5 rounded-lg bg-holded-coral hover:bg-holded-coralHover text-white font-semibold text-sm shadow-sm transition">
            Registrarme
        </button>
    </form>

    <p class="mt-6 text-center text-xs text-slate-500">
        ¿Ya tienes cuenta?
        <a href="{{ route('login') }}" class="text-holded-coral font-semibold hover:underline">Iniciar sesión</a>
    </p>
</div>
@endsection
