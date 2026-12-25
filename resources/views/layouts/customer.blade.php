<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'QRHYTM ORDER') — Warkop Rindang Teduh</title>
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
                        "primary-fixed-dim": "#95d3ba",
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
    <main class="flex-1 w-full @yield('container_class', 'max-w-3xl mx-auto px-4 pb-24 pt-4')">
        @if (session('success'))
            <div class="mb-4 flex items-center gap-2 px-4 py-3 rounded-2xl bg-secondary-container/50 text-on-secondary-container text-xs sm:text-sm font-medium shadow-sm">
                <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('info'))
            <div class="mb-4 flex items-center gap-2 px-4 py-3 rounded-2xl bg-tertiary-fixed/60 text-on-tertiary-fixed text-xs sm:text-sm font-medium shadow-sm">
                <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">info</span>
                <span>{{ session('info') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 flex items-center gap-2 px-4 py-3 rounded-2xl bg-error-container text-on-error-container text-xs sm:text-sm font-medium shadow-sm">
                <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">error</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    @hasSection('bottom_nav')
        @yield('bottom_nav')
    @endif
</body>
</html>

