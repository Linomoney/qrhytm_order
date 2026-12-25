@extends('layouts.customer')

@section('title', 'Simulasi Pembayaran')
@section('container_class', 'max-w-md mx-auto px-4 py-6')

@section('content')
    <div class="flex items-center justify-between mb-5">
        <a href="{{ route('customer.home') }}"
           class="w-10 h-10 rounded-full bg-surface-container-lowest shadow-sm flex items-center justify-center text-on-surface">
            <span class="material-symbols-outlined text-[20px]">home</span>
        </a>
        <div class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed text-xs font-semibold">
            <span class="material-symbols-outlined text-[16px]">schedule</span>
            <span>Batas waktu: <span id="pay-countdown">15:00</span></span>
        </div>
    </div>

    <div class="rounded-3xl bg-surface-container-lowest p-6 shadow-md text-center">
        <span class="px-3 py-1 rounded-full bg-secondary-container/50 text-on-secondary-container text-xs font-semibold">
            {{ strtoupper(str_replace('_', ' ', $order->payment_method)) }} · SIMULASI
        </span>

        <h1 class="mt-3 font-heading text-lg font-bold text-on-surface">{{ $order->order_number }}</h1>
        <p class="text-xs text-on-surface-variant">
            {{ $order->customer->name ?: 'Pelanggan' }} · <strong>MEJA {{ $order->table->table_number }}</strong> · Antrean #{{ $order->queue_number }}
        </p>

        <div class="my-4 py-3 px-4 rounded-2xl bg-surface-container-low">
            <p class="text-xs text-on-surface-variant">Total Tagihan</p>
            <p class="font-heading text-2xl font-bold text-primary">Rp{{ number_format($order->total, 0, ',', '.') }}</p>
        </div>

        @if ($order->payment_method === 'qris')
            @php
                // Generate deterministic 21x21 dummy QR matrix per order + meja + total
                $seed = md5($order->order_number . '|' . $order->table->table_number . '|' . $order->total);
                $size = 21;
                $isFinder = function (int $r, int $c) use ($size): bool {
                    $inTopLeft = $r < 7 && $c < 7;
                    $inTopRight = $r < 7 && $c >= $size - 7;
                    $inBottomLeft = $r >= $size - 7 && $c < 7;
                    return $inTopLeft || $inTopRight || $inBottomLeft;
                };
            @endphp
            <!-- Dynamic Dummy QRIS Code -->
            <div class="mx-auto w-60 p-4 rounded-3xl bg-white border-2 border-primary-container/20 shadow-sm flex flex-col items-center">
                <div class="w-full flex items-center justify-between text-[10px] font-bold text-primary mb-2">
                    <span>QRIS WARKOP RINDANG TEDUH</span>
                    <span class="text-secondary">MEJA {{ $order->table->table_number }}</span>
                </div>
                <svg viewBox="0 0 {{ $size }} {{ $size }}" class="w-44 h-44 text-primary" fill="currentColor" aria-label="QRIS Dummy {{ $order->order_number }}">
                    <!-- Finder Patterns -->
                    @foreach ([[0, 0], [0, $size - 7], [$size - 7, 0]] as [$fr, $fc])
                        <rect x="{{ $fc }}" y="{{ $fr }}" width="7" height="7" rx="1"/>
                        <rect x="{{ $fc + 1 }}" y="{{ $fr + 1 }}" width="5" height="5" fill="#ffffff"/>
                        <rect x="{{ $fc + 2 }}" y="{{ $fr + 2 }}" width="3" height="3" fill="#064e3b"/>
                    @endforeach
                    <!-- Data Modules -->
                    @for ($r = 0; $r < $size; $r++)
                        @for ($c = 0; $c < $size; $c++)
                            @if (! $isFinder($r, $c))
                                @php
                                    $idx = ($r * $size + $c) % 32;
                                    $bit = hexdec($seed[$idx]) % 2 === 1;
                                @endphp
                                @if ($bit)
                                    <rect x="{{ $c }}" y="{{ $r }}" width="0.9" height="0.9" rx="0.15"/>
                                @endif
                            @endif
                        @endfor
                    @endfor
                </svg>
                <p class="mt-2 text-[11px] font-medium text-on-surface-variant">
                    {{ $order->order_number }} · QR Dummy
                </p>
            </div>
        @else
            <div class="p-4 rounded-2xl bg-surface-container-low text-left text-xs space-y-2">
                <p class="font-semibold text-on-surface">Instruksi Pembayaran ({{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}):</p>
                <p class="text-on-surface-variant">Nomor Virtual / Referensi Dummy:</p>
                <p class="font-heading text-base font-bold text-primary tracking-wider">8801 {{ str_pad((string) $order->id, 8, '0', STR_PAD_LEFT) }}</p>
            </div>
        @endif

        <!-- Ringkasan Struk Singkat -->
        <div class="mt-5 p-3.5 rounded-2xl bg-surface-container-low text-left text-xs space-y-1.5">
            <div class="flex justify-between font-semibold text-on-surface border-b border-surface-container pb-1.5">
                <span>Struk Pesanan ({{ $order->items->sum('qty') }} Item)</span>
                <span>MEJA {{ $order->table->table_number }}</span>
            </div>
            @foreach ($order->items as $item)
                <div class="flex justify-between text-on-surface-variant">
                    <span>{{ $item->qty }}x {{ $item->menu_name }}</span>
                    <span>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
            @endforeach
        </div>

        <!-- Dev Simulation Panel -->
        <div class="mt-5 pt-5 border-t border-surface-container">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant mb-3">
                Konfirmasi Pembayaran (Simulasi)
            </p>
            <div class="flex flex-col gap-2.5">
                <form method="POST" action="{{ route('customer.payment.simulate', $order) }}">
                    @csrf
                    <input type="hidden" name="outcome" value="success">
                    <button type="submit"
                            class="w-full h-12 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary font-semibold text-sm shadow-md flex items-center justify-center gap-2 active:scale-[0.98] transition-all">
                        <span class="material-symbols-outlined text-[20px]">check_circle</span>
                        <span>Simulasikan Pembayaran Berhasil</span>
                    </button>
                </form>

                <form method="POST" action="{{ route('customer.payment.simulate', $order) }}">
                    @csrf
                    <input type="hidden" name="outcome" value="failed">
                    <button type="submit"
                            class="w-full h-11 rounded-full bg-error-container text-on-error-container font-semibold text-sm flex items-center justify-center gap-2 hover:opacity-90 active:scale-[0.98] transition-all">
                        <span class="material-symbols-outlined text-[18px]">cancel</span>
                        <span>Simulasikan Pembayaran Gagal</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        (function () {
            let remaining = 15 * 60;
            const el = document.getElementById('pay-countdown');
            setInterval(() => {
                if (remaining <= 0) return;
                remaining--;
                const m = String(Math.floor(remaining / 60)).padStart(2, '0');
                const s = String(remaining % 60).padStart(2, '0');
                el.textContent = `${m}:${s}`;
            }, 1000);
        })();
    </script>
@endsection
