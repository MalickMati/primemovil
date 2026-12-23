@extends('layouts.app')
@section('title', 'Auditoría del Sistema')
@section('page_title', 'Registro de Auditoría (Super Admins, Admins y Operadores)')

@section('content')
<div class="bg-white rounded-2xl border border-holded-border overflow-hidden">
    <div class="p-4 lg:p-6 border-b border-holded-border flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('auditor.logs') }}" class="flex flex-wrap items-center gap-3 flex-1">
            <input type="text" name="q" value="{{ $search }}" placeholder="Buscar por usuario o descripción..."
                   class="w-full sm:w-64 px-3.5 py-2 rounded-lg border border-holded-border text-sm">
            <select name="role" class="px-3 py-2 rounded-lg border border-holded-border text-sm bg-white">
                <option value="">Todos los roles</option>
                <option value="super_admin" @selected($role === 'super_admin')>Super Admin</option>
                <option value="admin" @selected($role === 'admin')>Administrador</option>
                <option value="operator" @selected($role === 'operator')>Operador</option>
                <option value="auditor" @selected($role === 'auditor')>Auditor</option>
            </select>
            <select name="event" class="px-3 py-2 rounded-lg border border-holded-border text-sm bg-white">
                <option value="">Todos los eventos</option>
                <option value="created" @selected($event === 'created')>Creado</option>
                <option value="updated" @selected($event === 'updated')>Actualizado</option>
                <option value="deleted" @selected($event === 'deleted')>Enviado a papelera</option>
                <option value="restored" @selected($event === 'restored')>Restaurado</option>
                <option value="force_deleted" @selected($event === 'force_deleted')>Eliminado permanente</option>
                <option value="login" @selected($event === 'login')>Inicio sesión</option>
                <option value="logout" @selected($event === 'logout')>Cierre sesión</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold">Filtrar</button>
        </form>
        <a href="{{ route('auditor.trash') }}" class="px-4 py-2 rounded-lg bg-holded-coral text-white text-sm font-semibold">
            Ver Papelera (Eliminados)
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 font-semibold uppercase tracking-wider text-slate-500 border-b border-holded-border">
                <tr>
                    <th class="px-5 py-3">Fecha / Hora</th>
                    <th class="px-5 py-3">Usuario</th>
                    <th class="px-5 py-3">Rol</th>
                    <th class="px-5 py-3">Evento</th>
                    <th class="px-5 py-3">Detalle</th>
                    <th class="px-5 py-3">Cambios</th>
                    <th class="px-5 py-3">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-holded-border">
                @forelse ($logs as $log)
                    <tr class="hover:bg-slate-50/70 align-top">
                        <td class="px-5 py-3 tabular-nums text-slate-500 whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                        <td class="px-5 py-3 font-semibold text-slate-900">{{ $log->user_name }}</td>
                        <td class="px-5 py-3">
                            <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 font-semibold">{{ $log->user_role }}</span>
                        </td>
                        <td class="px-5 py-3 font-mono font-semibold text-holded-indigo">{{ $log->event }}</td>
                        <td class="px-5 py-3 text-slate-700">
                            <div class="font-medium">{{ $log->description }}</div>
                            <div class="text-[11px] text-slate-400">{{ $log->modelLabel() }} {{ $log->auditable_id ? "#{$log->auditable_id}" : '' }}</div>
                        </td>
                        <td class="px-5 py-3 max-w-xs">
                            @if ($log->new_values || $log->old_values)
                                <details class="cursor-pointer">
                                    <summary class="text-holded-coral font-semibold">Ver JSON</summary>
                                    @if ($log->old_values)
                                        <pre class="mt-1 p-2 rounded bg-rose-50 text-[10px] overflow-x-auto">Antes: {{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                    @endif
                                    @if ($log->new_values)
                                        <pre class="mt-1 p-2 rounded bg-emerald-50 text-[10px] overflow-x-auto">Después: {{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                    @endif
                                </details>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 font-mono text-slate-400">{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-slate-400">No hay registros de auditoría.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($logs->hasPages())
        <div class="px-6 py-4 border-t border-holded-border">{{ $logs->links() }}</div>
    @endif
</div>
@endsection
