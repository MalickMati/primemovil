<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0A1622">
    <title>@yield('title', 'Facturación') · PrimeMovil</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon/favicon-96x96.png') }}" sizes="96x96">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon/favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon/favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('favicon/site.webmanifest') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'Inter', 'sans-serif'],
                    },
                    colors: {
                        holded: {
                            coral: '#F4C414',
                            coralHover: '#DFAF0A',
                            dark: '#0A1622',
                            darkHover: '#132436',
                            indigo: '#1B365D',
                            bg: '#F5F7FA',
                            border: '#E6E9F0',
                        }
                    }
                }
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <style>
        *, *::before, *::after { -webkit-user-select: none; -moz-user-select: none; user-select: none; }
        input, textarea, select { -webkit-user-select: text; -moz-user-select: text; user-select: text; }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        [x-cloak] { display: none !important; }
        .bg-holded-coral { background-color: #F4C414 !important; color: #0A1622 !important; }
        .bg-holded-coral:hover { background-color: #DFAF0A !important; }
        .text-holded-coral { color: #B8860B !important; }
        .sidebar-scroll {
            scrollbar-width: thin;
            scrollbar-color: rgba(244, 196, 20, 0.25) transparent;
        }
        .sidebar-scroll::-webkit-scrollbar { width: 5px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background-color: rgba(244, 196, 20, 0.25);
            border-radius: 9999px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background-color: rgba(244, 196, 20, 0.5);
        }
    </style>
</head>
<body class="bg-holded-bg text-slate-800 font-sans antialiased">
<div class="min-h-screen flex" x-data="{ mobileNav: false, showGuide: {{ auth()->user()->onboarding_completed_at === null ? 'true' : 'false' }} }">
    <!-- Mobile backdrop -->
    <div x-show="mobileNav" x-cloak @click="mobileNav = false" class="fixed inset-0 bg-slate-900/50 z-30 lg:hidden"></div>

    <!-- Holded Dark Left Sidebar (Fixed on all viewports) -->
    <aside :class="mobileNav ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed inset-y-0 left-0 z-40 w-64 h-screen bg-holded-dark text-slate-300 flex flex-col transition-transform duration-200 shrink-0">
        <!-- Brand Header -->
        <div class="h-16 px-5 flex items-center justify-between border-b border-white/10">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <img src="{{ asset('logo.png') }}" alt="PrimeMovil" class="w-10 h-10 rounded-xl object-contain bg-white p-0.5 shadow-sm">
                <div>
                    <div class="text-white font-display font-bold text-base leading-tight tracking-tight">PrimeMovil</div>
                    <div class="text-[11px] text-[#F4C414] font-medium">Facturación · ES</div>
                </div>
            </a>
            <button @click="mobileNav = false" class="lg:hidden text-slate-400 hover:text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-3 py-5 space-y-6 overflow-y-auto sidebar-scroll text-sm">
            <div>
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('dashboard') ? 'bg-holded-coral text-white shadow-sm' : 'text-slate-300 hover:bg-holded-darkHover hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    {{ __('Resumen') }}
                </a>
            </div>

            <div>
                <div class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">{{ __('Facturación') }}</div>
                <div class="space-y-1">
                    <a href="{{ route('invoices.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('invoices.*') && request('series') !== 'PRE' ? 'bg-holded-coral text-white shadow-sm' : 'text-slate-300 hover:bg-holded-darkHover hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        {{ __('Facturas y Albaran') }}
                    </a>
                    <a href="{{ route('invoices.index', ['series' => 'PRE']) }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('invoices.index') && request('series') === 'PRE' ? 'bg-holded-coral text-white shadow-sm' : 'text-slate-300 hover:bg-holded-darkHover hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        {{ __('Presupuestos') }}
                    </a>
                    <a href="{{ route('contacts.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('contacts.*') ? 'bg-holded-coral text-white shadow-sm' : 'text-slate-300 hover:bg-holded-darkHover hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ __('Clientes') }}
                    </a>
                    <a href="{{ route('products.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('products.*') ? 'bg-holded-coral text-white shadow-sm' : 'text-slate-300 hover:bg-holded-darkHover hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        {{ __('Móviles y Accesorios') }}
                    </a>
                </div>
            </div>

            <div>
                <div class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">{{ __('Impuestos España') }}</div>
                <div class="space-y-1">
                    <a href="{{ route('taxes.modelo303') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('taxes.*') ? 'bg-holded-coral text-white shadow-sm' : 'text-slate-300 hover:bg-holded-darkHover hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        {{ __('Modelo 303 · IVA') }}
                    </a>
                </div>
            </div>

            @if (auth()->user()->isAuditor())
                <div>
                    <div class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#F4C414]">{{ __('Auditoría') }}</div>
                    <div class="space-y-1">
                        <a href="{{ route('auditor.logs') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('auditor.logs') ? 'bg-holded-coral text-white shadow-sm' : 'text-slate-300 hover:bg-holded-darkHover hover:text-white' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                            {{ __('Registro de Auditoría') }}
                        </a>
                        <a href="{{ route('auditor.companies') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('auditor.companies') ? 'bg-holded-coral text-white shadow-sm' : 'text-slate-300 hover:bg-holded-darkHover hover:text-white' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            {{ __('Tiendas (Auditoría)') }}
                        </a>
                        <a href="{{ route('auditor.trash') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('auditor.trash') ? 'bg-holded-coral text-white shadow-sm' : 'text-slate-300 hover:bg-holded-darkHover hover:text-white' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            {{ __('Papelera (Eliminados)') }}
                        </a>
                    </div>
                </div>
            @endif

            <div>
                <div class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">{{ __('Configuración') }}</div>
                <div class="space-y-1">
                    @if (auth()->user()->isAdminOrSuper())
                        <a href="{{ route('settings.company') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('settings.company*') ? 'bg-holded-coral text-white shadow-sm' : 'text-slate-300 hover:bg-holded-darkHover hover:text-white' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            {{ auth()->user()->isSuperOrAuditor() ? __('Tiendas y Series') : __('Empresa y Series') }}
                        </a>
                        @if (auth()->user()->isSuperOrAuditor())
                            <a href="{{ route('settings.company.create') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('settings.company.create') ? 'bg-holded-coral text-white shadow-sm' : 'text-slate-300 hover:bg-holded-darkHover hover:text-white' }}">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4v16m8-8H4"/></svg>
                                {{ __('Añadir Tienda') }}
                            </a>
                        @endif
                        <a href="{{ route('users.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('users.*') ? 'bg-holded-coral text-white shadow-sm' : 'text-slate-300 hover:bg-holded-darkHover hover:text-white' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            {{ auth()->user()->isSuperOrAuditor() ? __('Usuarios y Tiendas') : __('Operadores') }}
                        </a>
                    @endif
                    <a href="{{ route('settings.profile') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('settings.profile*') ? 'bg-holded-coral text-white shadow-sm' : 'text-slate-300 hover:bg-holded-darkHover hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        {{ __('Mi Perfil') }}
                    </a>
                    <button type="button" @click="showGuide = true"
                            class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium text-slate-300 hover:bg-holded-darkHover hover:text-white transition text-left">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ __('Guía de uso') }}
                    </button>
                </div>
            </div>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-white/10 text-xs text-slate-400 space-y-2">
            <button id="pwa-install-btn" type="button" class="hidden w-full py-1.5 px-3 rounded-lg bg-[#F4C414] text-[#0A1622] font-semibold text-xs hover:bg-[#DFAF0A] transition">
                Instalar App
            </button>
            <div class="flex items-center justify-between">
                <span>IVA España · {{ now()->year }}</span>
                <span class="px-2 py-0.5 rounded-full bg-[#F4C414]/20 text-[#F4C414] font-medium">Q{{ ceil(now()->month / 3) }}</span>
            </div>
        </div>
    </aside>

    <!-- Main Workspace -->
    <div class="flex-1 flex flex-col min-w-0 lg:pl-64">
        <!-- Top Header -->
        <header class="h-16 bg-white border-b border-holded-border px-4 lg:px-8 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <button @click="mobileNav = true" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="text-lg font-display font-bold text-slate-900 truncate">@yield('page_title', 'Panel de Control')</h1>
            </div>

            <div class="flex items-center gap-3">
                @if (auth()->user()->isSuperOrAuditor())
                    <form method="POST" action="{{ route('shop.switch') }}" class="hidden md:block">
                        @csrf
                        <select name="company_id" onchange="this.form.submit()"
                                class="px-3 py-1.5 rounded-lg border border-holded-border text-xs font-semibold bg-slate-50 text-slate-700">
                            <option value="">Todas las tiendas</option>
                            @foreach (\App\Models\Company::orderBy('id')->get() as $shop)
                                <option value="{{ $shop->id }}" @selected(session('active_company_id') == $shop->id)>
                                    {{ $shop->trade_name ?: $shop->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                @elseif (auth()->user()->company)
                    <span class="hidden md:inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">
                        {{ auth()->user()->company->trade_name ?: auth()->user()->company->name }}
                    </span>
                @endif

                <a href="{{ route('invoices.create', ['series' => 'ALB']) }}"
                   class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-lg border border-holded-border text-slate-700 hover:bg-slate-50 transition">
                    + Albarán
                </a>
                <a href="{{ route('invoices.create', ['series' => 'FS']) }}"
                   class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-lg border border-holded-border text-slate-700 hover:bg-slate-50 transition">
                    + Ticket / FS
                </a>
                <a href="{{ route('invoices.create') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold rounded-lg bg-holded-coral hover:bg-holded-coralHover text-white shadow-sm shadow-holded-coral/20 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Nueva Factura
                </a>

                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-2 pl-2 pr-1 py-1 rounded-lg hover:bg-slate-100 transition">
                        @if (auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-8 h-8 rounded-full object-cover border border-holded-border">
                        @else
                            <div class="w-8 h-8 rounded-full bg-holded-indigo text-white flex items-center justify-center text-xs font-bold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </div>
                        @endif
                        <span class="hidden md:block text-sm font-medium text-slate-700">{{ auth()->user()->name }}</span>
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open" x-cloak @click.outside="open = false"
                         class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-holded-border py-1.5 z-50 text-sm">
                        <a href="{{ route('settings.company') }}" class="block px-4 py-2 text-slate-700 hover:bg-slate-50">Datos de PrimeMovil</a>
                        <a href="{{ route('settings.profile') }}" class="block px-4 py-2 text-slate-700 hover:bg-slate-50">Mi Perfil</a>
                        <hr class="my-1 border-holded-border">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-rose-600 hover:bg-rose-50 font-medium">Cerrar sesión</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        <main class="flex-1 p-4 lg:p-8 max-w-7xl w-full mx-auto">
            @if (session('success'))
                <div class="mb-6 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-6 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- First-Time User Onboarding Guide Modal -->
    <div x-show="showGuide" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.outside="showGuide = false" class="bg-white rounded-2xl border border-holded-border shadow-2xl max-w-2xl w-full overflow-hidden">
            <div class="bg-holded-dark text-white px-6 py-5 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-holded-coral flex items-center justify-center font-display font-bold text-lg">P</div>
                    <div>
                        <h3 class="font-display font-bold text-base">Guía rápida de PrimeMovil · Holded</h3>
                        <p class="text-xs text-slate-300">Rol actual: <span class="font-semibold text-white">{{ auth()->user()->roleLabel() }}</span>
                            @if (auth()->user()->company) · {{ auth()->user()->company->trade_name ?: auth()->user()->company->name }} @endif
                        </p>
                    </div>
                </div>
                <button type="button" @click="showGuide = false" class="text-slate-400 hover:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="p-6 space-y-4 text-sm text-slate-700 max-h-[70vh] overflow-y-auto">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-4 rounded-xl bg-slate-50 border border-holded-border">
                        <div class="font-display font-bold text-slate-900 mb-1">1. Facturas, Tickets y Albaranes</div>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Usa <strong>+ Nueva Factura</strong> para ventas con IVA (21%, 10%, 4%). Si la venta lleva <strong>0% IVA</strong> o usas <strong>+ Albarán</strong>, se emitirá automáticamente como <strong>Albarán</strong> (sin contar en el Modelo 303).
                        </p>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-holded-border">
                        <div class="font-display font-bold text-slate-900 mb-1">2. Impresión 80mm y A4</div>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Desde cualquier documento pulsa <strong>Ticket 80mm</strong> para tu impresora térmica de tienda o <strong>Imprimir A4</strong> para PDF estándar, ambos con formato Holded (<code class="font-mono">#FAC20260001</code>).
                        </p>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-holded-border">
                        <div class="font-display font-bold text-slate-900 mb-1">3. Modelo 303 e IVA España</div>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            En <strong>Modelo 303 · IVA</strong> consulta el resumen trimestral (1T–4T) de Base Imponible, IVA Repercutido y Recargo de Equivalencia, y exporta el CSV para tu gestoría.
                        </p>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-holded-border">
                        <div class="font-display font-bold text-slate-900 mb-1">4. Permisos de tu Rol</div>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            @if (auth()->user()->isSuperAdmin())
                                Como <strong>Super Admin</strong> puedes cambiar entre tus tiendas desde la barra superior, gestionar todas las tiendas y administrar todos los administradores y operadores.
                            @elseif (auth()->user()->isAdmin())
                                Como <strong>Administrador</strong> tienes control total sobre tu tienda (incluido editar o eliminar facturas) y puedes crear/gestionar los operadores de tu tienda.
                            @else
                                Como <strong>Operador</strong> puedes crear facturas, tickets, albaranes, clientes, productos y registrar cobros. Solo un administrador puede editar o eliminar facturas ya emitidas.
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-holded-border flex items-center justify-end gap-3">
                @if (auth()->user()->onboarding_completed_at === null)
                    <form method="POST" action="{{ route('onboarding.complete') }}">
                        @csrf
                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-holded-coral hover:bg-holded-coralHover text-white text-sm font-semibold shadow-sm transition">
                            Entendido, empezar a usar PrimeMovil
                        </button>
                    </form>
                @else
                    <button type="button" @click="showGuide = false" class="px-5 py-2.5 rounded-lg bg-slate-900 text-white text-sm font-semibold">
                        Cerrar guía
                    </button>
                @endif
            </div>
        </div>
    </div>
    <!-- Global Loading Overlay -->
    <div id="global-loader" class="hidden fixed inset-0 z-[100] bg-[#0A1622]/60 backdrop-blur-xs flex items-center justify-center">
        <div class="bg-white rounded-2xl px-6 py-5 shadow-2xl border border-slate-200 flex items-center gap-4">
            <div class="w-8 h-8 rounded-full border-4 border-[#F4C414] border-t-[#0A1622] animate-spin"></div>
            <div>
                <div class="text-sm font-display font-bold text-slate-900">Procesando...</div>
                <div class="text-xs text-slate-500">Por favor, espera un momento</div>
            </div>
        </div>
    </div>
</div>
<script>
    (function () {
        const loader = document.getElementById('global-loader');
        window.showLoader = () => loader && loader.classList.remove('hidden');
        window.hideLoader = () => loader && loader.classList.add('hidden');

        window.addEventListener('pageshow', () => window.hideLoader());

        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (form && form.tagName === 'FORM' && !form.hasAttribute('data-no-loader') && form.target !== '_blank') {
                window.showLoader();
            }
        });

        document.addEventListener('click', (e) => {
            const link = e.target.closest('a[href]');
            if (!link) return;
            const href = link.getAttribute('href');
            if (!href || href.startsWith('#') || href.startsWith('javascript:') || link.target === '_blank' || link.hasAttribute('download') || e.ctrlKey || e.metaKey) {
                return;
            }
            window.showLoader();
        });

        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js').catch(() => {});
        }

        let deferredPrompt = null;
        const installBtn = document.getElementById('pwa-install-btn');
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            if (installBtn) installBtn.classList.remove('hidden');
        });
        if (installBtn) {
            installBtn.addEventListener('click', async () => {
                if (!deferredPrompt) return;
                deferredPrompt.prompt();
                await deferredPrompt.userChoice;
                deferredPrompt = null;
                installBtn.classList.add('hidden');
            });
        }
    })();
</script>
@stack('scripts')
</body>
</html>
