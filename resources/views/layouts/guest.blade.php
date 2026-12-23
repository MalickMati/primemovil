<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0A1622">
    <title>@yield('title', 'Acceso') · PrimeMovil</title>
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
                            indigo: '#1B365D',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        *, *::before, *::after { -webkit-user-select: none; -moz-user-select: none; user-select: none; }
        input, textarea, select { -webkit-user-select: text; -moz-user-select: text; user-select: text; }
        .bg-holded-coral { background-color: #F4C414 !important; color: #0A1622 !important; }
        .bg-holded-coral:hover { background-color: #DFAF0A !important; }
        .text-holded-coral { color: #B8860B !important; }
    </style>
</head>
<body class="min-h-screen bg-slate-50 font-sans antialiased flex">
    <!-- Left PrimeMovil Brand Panel -->
    <div class="hidden lg:flex lg:w-1/2 bg-holded-dark text-white p-12 flex-col justify-between relative overflow-hidden">
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#F4C414]/15 blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-[#1B365D]/30 blur-3xl"></div>

        <div class="relative z-10 flex items-center gap-3.5">
            <img src="{{ asset('logo.png') }}" alt="PrimeMovil" class="w-12 h-12 rounded-xl object-contain bg-white p-1 shadow-md">
            <div>
                <div class="font-display font-bold text-xl">PrimeMovil</div>
                <div class="text-xs text-[#F4C414] font-medium">Facturación & IVA España</div>
            </div>
        </div>

        <div class="relative z-10 max-w-md space-y-6">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#F4C414]/15 text-xs font-medium text-[#F4C414]">
                Adaptado a normativa española AEAT
            </span>
            <h2 class="text-4xl font-display font-bold leading-tight">
                Controla tus facturas, IMEIs e IVA trimestral al estilo Holded.
            </h2>
            <p class="text-slate-300 text-sm leading-relaxed">
                Diseñado para tiendas de telefonía y accesorios en España: IVA 21% / 10% / 4%, Albaranes 0% IVA, ISP, REBU, tickets 80mm / A4 y Modelo 303 listo para tu gestoría.
            </p>
        </div>

        <div class="relative z-10 text-xs text-slate-400">
            © {{ now()->year }} PrimeMovil S.L. · Sistema de Facturación
        </div>
    </div>

    <!-- Right Auth Form -->
    <div class="flex-1 flex flex-col items-center justify-center p-6 sm:p-12">
        <div class="lg:hidden mb-6 flex items-center gap-3">
            <img src="{{ asset('logo.png') }}" alt="PrimeMovil" class="w-11 h-11 rounded-xl object-contain bg-white p-1 shadow-sm border border-slate-200">
            <div class="font-display font-bold text-xl text-slate-900">PrimeMovil</div>
        </div>
        <div class="w-full max-w-md">
            @yield('content')
        </div>
    </div>

    <!-- Global Loading Overlay -->
    <div id="guest-loader" class="hidden fixed inset-0 z-[100] bg-[#0A1622]/60 backdrop-blur-xs flex items-center justify-center">
        <div class="bg-white rounded-2xl px-6 py-5 shadow-2xl border border-slate-200 flex items-center gap-4">
            <div class="w-8 h-8 rounded-full border-4 border-[#F4C414] border-t-[#0A1622] animate-spin"></div>
            <div>
                <div class="text-sm font-display font-bold text-slate-900">Procesando...</div>
                <div class="text-xs text-slate-500">Por favor, espera un momento</div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const loader = document.getElementById('guest-loader');
            window.addEventListener('pageshow', () => loader && loader.classList.add('hidden'));
            document.addEventListener('submit', () => loader && loader.classList.remove('hidden'));
            if ('serviceWorker' in navigator) {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            }
        })();
    </script>
</body>
</html>
