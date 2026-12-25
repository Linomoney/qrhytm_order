@extends('layouts.customer')

@section('title', 'Verifikasi OTP')
@section('container_class', 'max-w-md mx-auto px-4 py-6 min-h-screen flex flex-col')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('customer.login') }}"
           class="w-11 h-11 rounded-full bg-surface-container-lowest shadow-sm flex items-center justify-center text-on-surface active:scale-95 transition-transform">
            <span class="material-symbols-outlined text-[22px]">arrow_back</span>
        </a>
        <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-secondary-container/40 text-on-secondary-container">
            <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">verified_user</span>
            <span class="text-xs font-semibold">Keamanan Akun</span>
        </div>
    </div>

    <div class="flex flex-col items-center text-center gap-3 mb-6">
        <div class="w-20 h-20 rounded-3xl bg-primary-container text-on-primary flex items-center justify-center shadow-md">
            <span class="material-symbols-outlined text-[38px]" style="font-variation-settings: 'FILL' 1;">sms</span>
        </div>
        <h1 class="font-heading text-xl font-bold text-on-surface">Verifikasi Nomor Telepon</h1>
        <p class="text-sm text-on-surface-variant">
            Kode verifikasi 6-digit telah dikirim ke <span class="font-semibold text-primary">{{ $phone }}</span>
        </p>
    </div>

    @if (session('dev_otp'))
        <div class="mb-5 px-4 py-3 rounded-2xl bg-tertiary-fixed text-on-tertiary-fixed text-center shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider">Mode Development (OTP Simulasi)</p>
            <p class="font-heading text-2xl font-bold tracking-[0.25em] mt-1">{{ session('dev_otp') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 px-4 py-3 rounded-2xl bg-error-container text-on-error-container text-sm font-medium text-center">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('customer.otp.verify') }}" id="otp-form" class="flex flex-col gap-6">
        @csrf
        <input type="hidden" name="otp" id="otp-hidden">

        <div class="flex items-center justify-center gap-2 sm:gap-3" id="otp-boxes">
            @for ($i = 0; $i < 6; $i++)
                <input type="text" inputmode="numeric" maxlength="1" autocomplete="one-time-code"
                       class="otp-digit w-12 h-14 rounded-2xl bg-surface-container-lowest shadow-sm text-center font-heading text-xl font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary-container transition-all">
            @endfor
        </div>

        <button type="submit"
                class="w-full h-12 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary font-semibold text-sm shadow-md flex items-center justify-center gap-2 active:scale-[0.98] transition-all">
            <span>Verifikasi</span>
            <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
        </button>
    </form>

    <form method="POST" action="{{ route('customer.otp.resend') }}" class="mt-5 text-center">
        @csrf
        <p class="text-xs text-on-surface-variant mb-2" id="timer-text">
            Kirim ulang kode dalam <span id="countdown" class="font-semibold text-primary">00:45</span>
        </p>
        <button type="submit" id="resend-btn" disabled
                class="text-xs font-semibold text-primary disabled:text-outline disabled:cursor-not-allowed hover:underline">
            Kirim Ulang OTP
        </button>
    </form>

    <script>
        (function () {
            const digits = document.querySelectorAll('.otp-digit');
            const hidden = document.getElementById('otp-hidden');
            const form = document.getElementById('otp-form');

            function syncOtp() {
                hidden.value = Array.from(digits).map(d => d.value).join('');
            }

            digits[0].focus();

            digits.forEach((input, idx) => {
                input.addEventListener('input', (e) => {
                    const val = e.target.value.replace(/\D/g, '');
                    e.target.value = val.slice(-1);
                    syncOtp();
                    if (val && idx < digits.length - 1) {
                        digits[idx + 1].focus();
                    }
                });

                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Backspace' && !e.target.value && idx > 0) {
                        digits[idx - 1].focus();
                    }
                });

                input.addEventListener('paste', (e) => {
                    e.preventDefault();
                    const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
                    pasted.split('').forEach((ch, i) => {
                        if (digits[i]) digits[i].value = ch;
                    });
                    syncOtp();
                    if (pasted.length > 0) {
                        digits[Math.min(pasted.length - 1, 5)].focus();
                    }
                });
            });

            form.addEventListener('submit', syncOtp);

            // Timer 45 detik
            let seconds = 45;
            const countdownEl = document.getElementById('countdown');
            const resendBtn = document.getElementById('resend-btn');
            const timer = setInterval(() => {
                seconds--;
                const mm = String(Math.floor(seconds / 60)).padStart(2, '0');
                const ss = String(seconds % 60).padStart(2, '0');
                countdownEl.textContent = `${mm}:${ss}`;
                if (seconds <= 0) {
                    clearInterval(timer);
                    resendBtn.disabled = false;
                    document.getElementById('timer-text').textContent = 'Belum menerima kode?';
                }
            }, 1000);
        })();
    </script>
@endsection

