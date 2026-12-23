@extends('layouts.app')
@section('title', auth()->user()->isSuperAdmin() ? 'Usuarios y Tiendas' : 'Operadores de mi Tienda')
@section('page_title', auth()->user()->isSuperAdmin() ? 'Gestión de Usuarios y Tiendas' : 'Operadores de mi Tienda')

@section('content')
<div class="bg-white rounded-2xl border border-holded-border overflow-hidden">
    <div class="p-4 lg:p-6 border-b border-holded-border flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('users.index') }}" class="flex flex-wrap items-center gap-3 flex-1">
            <input type="text" name="q" value="{{ $search }}" placeholder="Buscar usuario por nombre o email..."
                   class="w-full sm:w-64 px-3.5 py-2 rounded-lg border border-holded-border text-sm focus:outline-none focus:ring-2 focus:ring-holded-coral/30 focus:border-holded-coral">
            @if (auth()->user()->isSuperOrAuditor())
                <select name="role" class="px-3 py-2 rounded-lg border border-holded-border text-sm bg-white">
                    <option value="">Todos los roles</option>
                    <option value="super_admin" @selected($role === 'super_admin')>Super Admin</option>
                    <option value="admin" @selected($role === 'admin')>Administrador</option>
                    <option value="operator" @selected($role === 'operator')>Operador</option>
                </select>
                <select name="company_id" class="px-3 py-2 rounded-lg border border-holded-border text-sm bg-white">
                    <option value="">Todas las tiendas</option>
                    @foreach ($shops as $s)
                        <option value="{{ $s->id }}" @selected((string) $shopId === (string) $s->id)>{{ $s->trade_name ?: $s->name }}</option>
                    @endforeach
                </select>
            @endif
            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold">Filtrar</button>
        </form>
        <a href="{{ route('users.create') }}" class="px-4 py-2 rounded-lg bg-holded-coral hover:bg-holded-coralHover text-white text-sm font-semibold shadow-sm transition">
            + {{ auth()->user()->isSuperOrAuditor() ? 'Nuevo Usuario' : 'Nuevo Operador' }}
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-holded-border">
                <tr>
                    <th class="px-6 py-3.5">Usuario</th>
                    <th class="px-6 py-3.5">Email</th>
                    <th class="px-6 py-3.5">Tienda</th>
                    <th class="px-6 py-3.5">Rol</th>
                    <th class="px-6 py-3.5">Estado</th>
                    <th class="px-6 py-3.5 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-holded-border">
                @forelse ($users as $u)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if ($u->avatar_url)
                                    <img src="{{ $u->avatar_url }}" alt="{{ $u->name }}" class="w-8 h-8 rounded-full object-cover border border-holded-border">
                                @else
                                    <div class="w-8 h-8 rounded-full bg-holded-indigo/10 text-holded-indigo flex items-center justify-center text-xs font-bold">
                                        {{ strtoupper(substr($u->name, 0, 2)) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="font-semibold text-slate-900">{{ $u->name }}</div>
                                    @if ($u->id === auth()->id())
                                        <span class="text-[11px] text-holded-coral font-semibold">Tú</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-slate-600">{{ $u->email }}</td>
                        <td class="px-6 py-4 text-xs text-slate-600">
                            {{ $u->isSuperAdmin() ? 'Todas las tiendas' : ($u->company?->trade_name ?: $u->company?->name ?? 'Sin tienda') }}
                        </td>
                        <td class="px-6 py-4">
                            @if ($u->isSuperAdmin())
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700">Super Admin</span>
                            @elseif ($u->isAdmin())
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">Administrador</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">Operador</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if ($u->is_active)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Activo
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    Inactivo
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('users.edit', $u) }}" class="text-xs font-semibold text-holded-indigo hover:underline">
                                Editar
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-10 text-center text-slate-400">No hay usuarios.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($users->hasPages())
        <div class="px-6 py-4 border-t border-holded-border">{{ $users->links() }}</div>
    @endif
</div>
@endsection
