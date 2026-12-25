<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Staf Bar — QRHYTM ORDER</title>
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
                        "surface": "#f9fbed",
                        "surface-container-low": "#f3f5e8",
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
        <!-- Outlet Active Banner -->
        <div class="rounded-3xl bg-gradient-to-br from-primary-container via-secondary to-primary text-on-primary p-6 mb-5 shadow-lg">
            <div class="flex items-center gap-4 mb-3">
                <div class="w-14 h-14 rounded-2xl bg-surface-container-lowest overflow-hidden shrink-0 shadow-sm p-0.5">
                    <img src="{{ asset('storage/rindang.jpg') }}" alt="Logo Warkop Rindang Teduh" class="w-full h-full rounded-xl object-cover">
                </div>
                <div>
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-on-primary/15 text-[11px] font-semibold text-primary-fixed mb-1">
                        <span class="material-symbols-outlined text-[14px]">verified_user</span>
                        <span>Portal Internal Staf</span>
                    </div>
                    <h1 class="font-heading text-xl font-bold leading-tight">Login Karyawan</h1>
                </div>
            </div>
            <p class="text-xs text-primary-fixed">Masukkan ID Karyawan dan PIN 6 digit untuk memulai shift.</p>

            <div class="mt-4 px-3.5 py-2.5 rounded-2xl bg-on-primary/10 flex items-center gap-2.5 text-xs">
                <span class="material-symbols-outlined text-[18px] text-tertiary-fixed-dim">storefront</span>
                <span>Outlet Aktif: <strong>Warkop Rindang Teduh</strong></span>
            </div>
        </div>

        <div class="rounded-3xl bg-surface-container-lowest p-6 shadow-md">
            @if ($errors->any())
                <div class="mb-4 px-4 py-3 rounded-2xl bg-error-container text-on-error-container text-sm font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('staff.login.submit') }}" class="flex flex-col gap-4">
                @csrf
                <div>
                    <label for="username" class="block text-sm font-semibold text-on-surface mb-1.5">ID Karyawan</label>
                    <div class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-surface-container-low focus-within:ring-2 focus-within:ring-primary-container">
                        <span class="material-symbols-outlined text-[20px] text-on-surface-variant">person</span>
                        <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus
                               placeholder="STF001"
                               class="w-full bg-transparent text-sm font-semibold uppercase text-on-surface placeholder:text-outline focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="pin" class="block text-sm font-semibold text-on-surface mb-1.5">PIN Akses (6 Digit)</label>
                    <div class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-surface-container-low focus-within:ring-2 focus-within:ring-primary-container">
                        <span class="material-symbols-outlined text-[20px] text-on-surface-variant">lock</span>
                        <input id="pin" name="pin" type="password" inputmode="numeric" maxlength="6" required
                               placeholder="••••••"
                               class="w-full bg-transparent text-sm tracking-[0.25em] text-on-surface placeholder:text-outline focus:outline-none">
                        <button type="button" id="toggle-pin" class="text-xs font-semibold text-primary">Lihat</button>
                    </div>
                </div>

                <button type="submit"
                        class="mt-2 w-full h-12 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary font-semibold text-sm shadow-md flex items-center justify-center gap-2 active:scale-[0.98] transition-all">
                    <span>Masuk ke Antrean Bar</span>
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </button>
            </form>

            <div class="mt-5 pt-4 border-t border-surface-container text-xs text-on-surface-variant flex items-center justify-between">
                <span>Dev: <code class="px-1.5 py-0.5 rounded bg-surface-container-low font-semibold">STF001</code> / PIN <code class="px-1.5 py-0.5 rounded bg-surface-container-low font-semibold">123456</code></span>
                <a href="{{ url('/') }}" class="text-primary font-semibold hover:underline">Pelanggan</a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('toggle-pin').addEventListener('click', function () {
            const pin = document.getElementById('pin');
            const isPwd = pin.type === 'password';
            pin.type = isPwd ? 'text' : 'password';
            this.textContent = isPwd ? 'Sembunyi' : 'Lihat';
        });
    </script>
</body>
</html>

