<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Owner Portal') — QRHYTM ORDER</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('storage/rindang.jpg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0..1,0" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#003527",
                        "primary-container": "#064e3b",
                        "on-primary": "#ffffff",
                        "primary-fixed": "#b0f0d6",
                        "on-primary-fixed": "#002117",
                        "secondary": "#006d3b",
                        "secondary-container": "#83faac",
                        "on-secondary-container": "#00743f",
                        "tertiary": "#3c2b00",
                        "tertiary-fixed": "#ffdf9f",
                        "tertiary-fixed-dim": "#f3bf46",
                        "on-tertiary-fixed": "#261a00",
                        "surface": "#f9fbed",
                        "surface-container-low": "#f3f5e8",
                        "surface-container": "#edefe2",
                        "surface-container-high": "#e7e9dd",
                        "surface-container-lowest": "#ffffff",
                        "on-surface": "#191d15",
                        "on-surface-variant": "#404944",
                        "outline": "#707974",
                        "outline-variant": "#bfc9c3",
                        "error": "#ba1a1a",
                        "error-container": "#ffdad6",
                        "on-error-container": "#93000a"
                    },
                    fontFamily: {
                        sans: ["Inter", "system-ui", "sans-serif"],
                        heading: ["Poppins", "system-ui", "sans-serif"]
                    }
                }
            }
        };
    </script>
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        h1, h2, h3, .font-heading { font-family: 'Poppins', system-ui, sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-surface text-on-surface min-h-screen flex flex-col overflow-x-hidden">
    <!-- Top Header -->
    <header class="sticky top-0 z-30 bg-surface-container-lowest/90 backdrop-blur-md border-b border-outline-variant/40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-full bg-surface-container-lowest overflow-hidden shadow-sm shrink-0 border border-primary-container/20">
                        <img src="{{ asset('storage/rindang.jpg') }}" alt="Logo Warkop Rindang Teduh" class="w-full h-full object-cover">
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="font-heading font-bold text-primary text-base sm:text-lg tracking-tight truncate">QRHYTM ORDER</span>
                            <span class="px-2 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed text-[10px] font-semibold shrink-0">Owner</span>
                        </div>
                        <p class="text-xs text-on-surface-variant truncate">Warkop Rindang Teduh</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('owner.logout') }}" class="sm:hidden shrink-0">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1 px-3 py-2 rounded-full bg-surface-container-low hover:bg-error-container text-on-surface-variant hover:text-on-error-container text-xs font-semibold transition-colors">
                        <span class="material-symbols-outlined text-[18px]">logout</span>
                    </button>
                </form>
            </div>

            <div class="flex items-center justify-between sm:justify-end gap-2 min-w-0">
                <nav class="w-full sm:w-auto flex items-center gap-1 bg-surface-container-low p-1 rounded-full overflow-x-auto no-scrollbar">
                    <a href="{{ route('owner.dashboard') }}"
                       class="px-3 py-1.5 rounded-full text-xs sm:text-sm font-semibold transition-all whitespace-nowrap {{ request()->routeIs('owner.dashboard') ? 'bg-primary-container text-on-primary shadow-sm' : 'text-on-surface-variant hover:text-primary' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('owner.menu.index') }}"
                       class="px-3 py-1.5 rounded-full text-xs sm:text-sm font-semibold transition-all whitespace-nowrap {{ request()->routeIs('owner.menu.*') ? 'bg-primary-container text-on-primary shadow-sm' : 'text-on-surface-variant hover:text-primary' }}">
                        Menu
                    </a>
                    <a href="{{ route('owner.category.index') }}"
                       class="px-3 py-1.5 rounded-full text-xs sm:text-sm font-semibold transition-all whitespace-nowrap {{ request()->routeIs('owner.category.*') ? 'bg-primary-container text-on-primary shadow-sm' : 'text-on-surface-variant hover:text-primary' }}">
                        Kategori
                    </a>
                    <a href="{{ route('owner.report.index') }}"
                       class="px-3 py-1.5 rounded-full text-xs sm:text-sm font-semibold transition-all whitespace-nowrap {{ request()->routeIs('owner.report.*') ? 'bg-primary-container text-on-primary shadow-sm' : 'text-on-surface-variant hover:text-primary' }}">
                        Laporan
                    </a>
                    <a href="{{ route('owner.table.index') }}"
                       class="px-3 py-1.5 rounded-full text-xs sm:text-sm font-semibold transition-all whitespace-nowrap {{ request()->routeIs('owner.table.*') ? 'bg-primary-container text-on-primary shadow-sm' : 'text-on-surface-variant hover:text-primary' }}">
                        QR Meja
                    </a>
                </nav>

                <form method="POST" action="{{ route('owner.logout') }}" class="hidden sm:block shrink-0">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-surface-container-low hover:bg-error-container text-on-surface-variant hover:text-on-error-container text-xs sm:text-sm font-semibold transition-colors">
                        <span class="material-symbols-outlined text-[18px]">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 py-6">
        @if (session('success'))
            <div class="mb-5 flex items-center gap-2.5 px-4 py-3 rounded-2xl bg-secondary-container/50 text-on-secondary-container text-sm font-medium shadow-sm">
                <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 flex items-center gap-2.5 px-4 py-3 rounded-2xl bg-error-container text-on-error-container text-sm font-medium shadow-sm">
                <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">error</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>

