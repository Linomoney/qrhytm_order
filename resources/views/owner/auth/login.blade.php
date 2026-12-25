<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Owner — QRHYTM ORDER</title>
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
                        "secondary": "#006d3b",
                        "secondary-container": "#83faac",
                        "on-secondary-container": "#00743f",
                        "tertiary-fixed": "#ffdf9f",
                        "tertiary-fixed-dim": "#f3bf46",
                        "on-tertiary-fixed": "#261a00",
                        "surface": "#f9fbed",
                        "surface-container-low": "#f3f5e8",
                        "surface-container": "#edefe2",
                        "surface-container-lowest": "#ffffff",
                        "on-surface": "#191d15",
                        "on-surface-variant": "#404944",
                        "outline": "#707974",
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
        h1, h2, .font-heading { font-family: 'Poppins', system-ui, sans-serif; }
    </style>
</head>
<body class="bg-surface text-on-surface min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Brand Header Card -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-primary-container via-secondary to-primary text-on-primary p-6 mb-5 shadow-lg">
            <div class="absolute -right-8 -top-8 w-32 h-32 rounded-full bg-primary-fixed/10 pointer-events-none"></div>
            <div class="relative flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-surface-container-lowest overflow-hidden shrink-0 shadow-sm p-0.5">
                    <img src="{{ asset('storage/rindang.jpg') }}" alt="Logo Warkop Rindang Teduh" class="w-full h-full rounded-xl object-cover">
                </div>
                <div>
                    <span class="inline-block text-[11px] uppercase tracking-widest font-semibold text-primary-fixed">Portal Pemilik</span>
                    <h1 class="font-heading text-xl font-bold leading-tight">QRHYTM ORDER</h1>
                    <p class="text-xs text-primary-fixed/90 mt-0.5">Warkop Rindang Teduh</p>
                </div>
            </div>
        </div>

        <!-- Login Form Card -->
        <div class="rounded-3xl bg-surface-container-lowest p-6 sm:p-7 shadow-md">
            <h2 class="font-heading text-lg font-semibold text-on-surface">Masuk sebagai Owner</h2>
            <p class="text-sm text-on-surface-variant mt-1 mb-5">Kelola menu, harga, dan pantau laporan penjualan.</p>

            @if ($errors->any())
                <div class="mb-4 px-4 py-3 rounded-2xl bg-error-container text-on-error-container text-sm font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('owner.login.submit') }}" class="flex flex-col gap-4">
                @csrf
                <div>
                    <label for="login" class="block text-sm font-semibold text-on-surface mb-1.5">Username atau Email</label>
                    <div class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-surface-container-low focus-within:ring-2 focus-within:ring-primary-container transition-all">
                        <span class="material-symbols-outlined text-[20px] text-on-surface-variant">person</span>
                        <input id="login" name="login" type="text" value="{{ old('login') }}" required autofocus
                               placeholder="owner"
                               class="w-full bg-transparent text-sm text-on-surface placeholder:text-outline focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-on-surface mb-1.5">Password</label>
                    <div class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-surface-container-low focus-within:ring-2 focus-within:ring-primary-container transition-all">
                        <span class="material-symbols-outlined text-[20px] text-on-surface-variant">lock</span>
                        <input id="password" name="password" type="password" required
                               placeholder="••••••••"
                               class="w-full bg-transparent text-sm text-on-surface placeholder:text-outline focus:outline-none">
                    </div>
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-on-surface-variant cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="rounded accent-primary-container">
                    <span>Ingat sesi login saya</span>
                </label>

                <button type="submit"
                        class="mt-2 w-full h-12 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary font-semibold text-sm shadow-md hover:opacity-95 active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                    <span>Masuk ke Dashboard Owner</span>
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </button>
            </form>

            <!-- Dev Helper Info -->
            <div class="mt-5 pt-4 border-t border-surface-container text-xs text-on-surface-variant flex items-center justify-between">
                <span>Akun Dev: <code class="px-1.5 py-0.5 rounded bg-surface-container-low font-semibold">owner</code> / <code class="px-1.5 py-0.5 rounded bg-surface-container-low font-semibold">owner123</code></span>
                <a href="{{ url('/') }}" class="text-primary font-semibold hover:underline">Beranda</a>
            </div>
        </div>
    </div>
</body>
</html>

