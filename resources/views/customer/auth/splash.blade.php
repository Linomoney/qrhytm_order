@extends('layouts.customer')

@section('title', 'Splash')
@section('container_class', 'max-w-md mx-auto p-4 min-h-screen flex items-center justify-center')

@section('content')
    <div class="relative w-full overflow-hidden rounded-3xl bg-gradient-to-br from-primary-container via-secondary to-primary px-6 py-10 flex flex-col items-center justify-between text-on-primary shadow-xl min-h-[620px]">
        <svg class="absolute -top-12 -right-12 w-56 h-56 text-primary-fixed opacity-10 pointer-events-none" fill="none" viewBox="0 0 200 200">
            <circle cx="100" cy="100" r="80" stroke="currentColor" stroke-dasharray="8 8" stroke-width="2"></circle>
            <circle cx="100" cy="100" r="56" stroke="currentColor" stroke-width="1.5"></circle>
        </svg>

        <div class="flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-on-primary/10 backdrop-blur-sm">
            <span class="material-symbols-outlined text-tertiary-fixed-dim text-sm" style="font-variation-settings: 'FILL' 1;">eco</span>
            <span class="text-[11px] font-semibold tracking-widest uppercase text-primary-fixed">Ritual Kopi &amp; Segar Harian</span>
        </div>

        <div class="flex flex-col items-center text-center my-8 z-10">
            <div class="relative flex items-center justify-center w-40 h-40 rounded-full bg-on-primary/15 backdrop-blur-md shadow-lg p-2">
                <img src="{{ asset('storage/rindang.jpg') }}" alt="Logo Warkop Rindang Teduh"
                     class="w-full h-full rounded-full object-cover shadow-md">
            </div>

            <h1 class="mt-6 font-heading text-3xl font-bold tracking-tight text-on-primary">
                QRHYTM <span class="text-tertiary-fixed-dim">ORDER</span>
            </h1>
            <p class="mt-2 text-sm text-primary-fixed">Pesan Mudah, Nikmati Lebih.</p>
            <p class="mt-1 text-xs text-primary-fixed/75">Warkop Rindang Teduh · Meja {{ session('table_number', '01') }}</p>

            <div class="mt-6 flex items-end justify-center gap-1.5 h-6" id="rhythm-bars">
                <span class="w-1 h-2 bg-tertiary-fixed-dim rounded-full transition-all duration-300"></span>
                <span class="w-1 h-4 bg-primary-fixed rounded-full transition-all duration-300"></span>
                <span class="w-1 h-6 bg-tertiary-fixed-dim rounded-full transition-all duration-300"></span>
                <span class="w-1 h-3 bg-primary-fixed rounded-full transition-all duration-300"></span>
                <span class="w-1 h-5 bg-tertiary-fixed-dim rounded-full transition-all duration-300"></span>
            </div>
        </div>

        <div class="w-full flex flex-col items-center gap-3 z-10">
            <div class="w-36 h-1.5 rounded-full bg-on-primary/20 overflow-hidden">
                <div class="h-full w-1/3 bg-tertiary-fixed-dim rounded-full transition-all duration-1000" id="splash-progress"></div>
            </div>
            <a href="{{ $targetUrl }}" class="text-xs font-medium text-primary-fixed/80 hover:text-on-primary">
                Menyiapkan menu terbaik untukmu...
            </a>
        </div>
    </div>

    <script>
        (function () {
            const bars = document.querySelectorAll('#rhythm-bars span');
            const heights = ['h-2', 'h-3', 'h-4', 'h-5', 'h-6'];
            setInterval(() => {
                bars.forEach((bar) => {
                    heights.forEach((h) => bar.classList.remove(h));
                    bar.classList.add(heights[Math.floor(Math.random() * heights.length)]);
                });
            }, 300);

            const progress = document.getElementById('splash-progress');
            setTimeout(() => {
                progress.classList.remove('w-1/3');
                progress.classList.add('w-full');
            }, 150);

            setTimeout(() => {
                window.location.href = @json($targetUrl);
            }, 1500);
        })();
    </script>
@endsection

