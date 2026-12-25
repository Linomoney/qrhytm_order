@extends('layouts.customer')

@section('title', 'Masuk dengan Nomor Telepon')
@section('container_class', 'max-w-md mx-auto px-4 py-6 min-h-screen flex flex-col')

@section('content')
    <header class="flex items-center justify-between py-2 mb-4">
        <a href="{{ route('customer.welcome') }}"
           class="w-11 h-11 rounded-full bg-surface-container-lowest shadow-sm flex items-center justify-center text-on-surface active:scale-95 transition-transform">
            <span class="material-symbols-outlined text-[22px]">arrow_back</span>
        </a>
        <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container-low">
            <span class="w-2 h-2 rounded-full bg-secondary"></span>
            <span class="text-xs font-semibold text-on-surface-variant">Verifikasi Cepat</span>
        </div>
    </header>

    <div class="relative overflow-hidden rounded-2xl bg-surface-container-lowest p-5 shadow-sm mb-6">
        <div class="absolute -right-6 -top-6 w-28 h-28 rounded-full bg-primary-fixed/40 pointer-events-none"></div>
        <div class="relative flex items-start gap-4">
            <div class="w-14 h-14 rounded-2xl bg-primary-container text-on-primary flex items-center justify-center shrink-0 shadow-sm">
                <span class="material-symbols-outlined text-[28px]" style="font-variation-settings: 'FILL' 1;">phonelink_lock</span>
            </div>
            <div>
                <span class="inline-block text-[11px] font-semibold uppercase tracking-wider text-secondary mb-1">QRHYTM ORDER</span>
                <h1 class="font-heading text-xl font-bold text-on-surface leading-tight">Masuk dengan Nomor Telepon</h1>
            </div>
        </div>
        <p class="relative mt-3 text-sm text-on-surface-variant leading-relaxed">
            Masukkan nomor WhatsApp/SMS aktif untuk menerima kode OTP 6 digit.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-4 px-4 py-3 rounded-2xl bg-error-container text-on-error-container text-sm font-medium">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('customer.otp.send') }}" id="phone-reg-form" class="flex flex-col gap-5">
        @csrf
        <div class="flex flex-col gap-2">
            <label for="phone-input" class="text-sm font-semibold text-on-surface px-1">Nomor WhatsApp / Telepon</label>
            <div class="flex items-center gap-2.5 p-2 rounded-2xl bg-surface-container-lowest shadow-sm focus-within:ring-2 focus-within:ring-primary-container">
                <div class="flex items-center gap-2 px-3 py-2.5 rounded-xl bg-surface-container text-on-surface shrink-0">
                    <span class="flex flex-col w-5 h-3.5 rounded-sm overflow-hidden shadow-sm shrink-0">
                        <span class="w-full h-1/2 bg-error"></span>
                        <span class="w-full h-1/2 bg-white"></span>
                    </span>
                    <span class="text-sm font-bold text-primary-container">+62</span>
                </div>
                <input id="phone-input" name="phone" type="tel" inputmode="numeric" maxlength="15" required autofocus
                       value="{{ old('phone') }}"
                       placeholder="812-3456-7890"
                       class="w-full min-w-0 bg-transparent text-base text-on-surface placeholder:text-outline focus:outline-none py-2">
            </div>
            <p class="text-xs text-on-surface-variant px-1" id="phone-helper">
                Contoh: 812-3456-7890 (minimal 9 digit, tanpa angka 0 di depan)
            </p>
        </div>

        <div class="flex items-center gap-2.5 px-4 py-3 rounded-2xl bg-surface-container-low">
            <span class="material-symbols-outlined text-[20px] text-secondary shrink-0" style="font-variation-settings: 'FILL' 1;">verified_user</span>
            <p class="text-xs text-on-surface-variant">
                Tanpa kata sandi. Masuk lebih aman dan praktis dengan kode OTP sekali pakai.
            </p>
        </div>

        <button type="submit"
                class="w-full h-12 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary font-semibold text-sm shadow-md flex items-center justify-center gap-2 active:scale-[0.98] transition-all">
            <span>Lanjutkan</span>
            <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
        </button>
    </form>

    <script>
        (function () {
            const input = document.getElementById('phone-input');
            input.addEventListener('input', function (e) {
                let digits = e.target.value.replace(/\D/g, '');
                if (digits.startsWith('0')) digits = digits.slice(1);
                if (digits.startsWith('62')) digits = digits.slice(2);
                digits = digits.slice(0, 12);
                if (digits.length <= 3) e.target.value = digits;
                else if (digits.length <= 7) e.target.value = digits.slice(0, 3) + '-' + digits.slice(3);
                else e.target.value = digits.slice(0, 3) + '-' + digits.slice(3, 7) + '-' + digits.slice(7);
            });
        })();
    </script>
@endsection

