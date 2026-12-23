@extends('layouts.guest')
@section('title', 'Iniciar Sesión')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-display font-bold text-slate-900">Iniciar sesión</h1>
        <p class="text-sm text-slate-500 mt-1">Accede al panel de facturación de PrimeMovil</p>
    </div>

    @if ($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Correo electrónico</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-holded-coral/30 focus:border-holded-coral">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Contraseña</label>
            <input type="password" name="password" required
                   class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-holded-coral/30 focus:border-holded-coral">
        </div>
        <div class="flex items-center justify-between text-xs">
            <label class="flex items-center gap-2 text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-holded-coral focus:ring-holded-coral">
                Recordarme
            </label>
        </div>
        <button type="submit"
                class="w-full py-2.5 rounded-lg bg-holded-coral hover:bg-holded-coralHover text-white font-semibold text-sm shadow-sm transition">
            Entrar al panel
        </button>
    </form>

    <p class="mt-6 text-center text-xs text-slate-500">
        ¿No tienes cuenta?
        <a href="{{ route('register') }}" class="text-holded-coral font-semibold hover:underline">Crear cuenta</a>
    </p>
</div>
@endsection
