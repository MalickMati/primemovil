<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0A1622">
    <title>Error @yield('code') · PrimeMovil</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon/favicon-96x96.png') }}" sizes="96x96">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon/favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon/favicon.ico') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        *, *::before, *::after { -webkit-user-select: none; -moz-user-select: none; user-select: none; }
    </style>
</head>
<body class="min-h-screen bg-[#F5F7FA] text-slate-800 antialiased flex flex-col items-center justify-center p-6">
    <div class="max-w-lg w-full bg-white rounded-3xl border border-[#E6E9F0] shadow-sm overflow-hidden">
        <div class="bg-[#0A1622] px-8 py-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ asset('logo.png') }}" alt="PrimeMovil" class="w-10 h-10 rounded-xl object-contain bg-white p-0.5">
                <div>
                    <div class="text-white font-bold text-base leading-tight">PrimeMovil</div>
                    <div class="text-[11px] text-[#F4C414] font-medium">Facturación · España</div>
                </div>
            </div>
            <span class="px-3 py-1 rounded-full bg-[#F4C414]/20 text-[#F4C414] font-mono text-xs font-bold">
                HTTP @yield('code')
            </span>
        </div>

        <div class="p-8 text-center space-y-4">
            <div class="text-6xl font-extrabold tracking-tight text-[#0A1622]">@yield('code')</div>
            <h1 class="text-xl font-bold text-slate-900">@yield('title')</h1>
            <p class="text-sm text-slate-500 leading-relaxed">@yield('message')</p>

            <div class="pt-4 flex flex-wrap items-center justify-center gap-3">
                <button type="button" onclick="history.back()"
                        class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                    ← Volver atrás
                </button>
                <a href="{{ url('/dashboard') }}"
                   class="px-5 py-2.5 rounded-xl bg-[#F4C414] hover:bg-[#DFAF0A] text-[#0A1622] text-sm font-semibold shadow-sm transition">
                    Ir al Panel
                </a>
            </div>
        </div>
    </div>
</body>
</html>
