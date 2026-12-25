@extends('layouts.customer')

@section('title', 'Status Pesanan')

@section('content')
    @php
        $steps = [
            'diterima' => ['label' => 'Pesanan Diterima', 'desc' => 'Dapur & bar sudah menerima pesananmu.', 'icon' => 'check'],
            'diproses' => ['label' => 'Sedang Diproses', 'desc' => 'Barista & koki sedang menyiapkan hidanganmu.', 'icon' => 'local_cafe'],
            'siap_diambil' => ['label' => 'Siap Diambil', 'desc' => 'Pesanan siap! Silakan ambil atau tunggu waiters.', 'icon' => 'shopping_bag'],
            'selesai' => ['label' => 'Selesai', 'desc' => 'Pesanan telah diterima. Selamat menikmati!', 'icon' => 'celebration'],
        ];
        $orderFlow = ['diterima', 'diproses', 'siap_diambil', 'selesai'];
        $currentIndex = array_search($order->order_status, $orderFlow, true);
        if ($currentIndex === false) $currentIndex = 0;

        $bannerTitles = [
            'diterima' => ['Pesanan Diterima', 'Pesananmu masuk antrean #' . $order->queue_number],
            'diproses' => ['Sedang Diproses', 'Racikanmu sedang disiapkan!'],
            'siap_diambil' => ['Siap Diambil!', 'Pesananmu sudah selesai diracik'],
            'selesai' => ['Pesanan Selesai', 'Terima kasih sudah memesan di Warkop Rindang Teduh!'],
            'dibatalkan' => ['Pesanan Dibatalkan', 'Silakan hubungi kasir jika butuh bantuan'],
        ];
        [$bannerHeading, $bannerSub] = $bannerTitles[$order->order_status] ?? ['Status Pesanan', ''];
    @endphp

    <div class="flex items-center justify-between mb-4">
        <h1 class="font-heading text-xl font-bold text-on-surface">Status Pesanan</h1>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-lowest shadow-sm text-xs font-semibold text-secondary">
            <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
            Live Update
        </span>
    </div>

    <!-- Active Status Banner -->
    <div class="rounded-3xl bg-gradient-to-br from-primary-container via-secondary to-primary text-on-primary p-5 shadow-md mb-5">
        <div class="flex items-center justify-between text-xs text-primary-fixed mb-2">
            <span class="px-2.5 py-0.5 rounded-full bg-on-primary/15 font-semibold">
                MEJA {{ $order->table->table_number }} · Antrean #{{ $order->queue_number }}
            </span>
            <span>{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
        </div>

        <h2 id="banner-heading" class="font-heading text-2xl font-bold">{{ $bannerHeading }}</h2>
        <p id="banner-sub" class="text-sm text-primary-fixed mt-0.5">{{ $bannerSub }}</p>

        @if (!in_array($order->order_status, ['selesai', 'dibatalkan'], true))
            <div class="mt-4 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-on-primary/15 text-xs font-semibold">
                <span class="material-symbols-outlined text-[16px] text-tertiary-fixed-dim">schedule</span>
                <span>Estimasi siap dalam ~{{ $order->estimated_minutes }} menit</span>
            </div>
        @endif
    </div>

    <!-- 4-Step Progress Indicator -->
    <div class="rounded-3xl bg-surface-container-lowest p-5 shadow-sm mb-5" id="tracking-steps">
        <h3 class="font-heading text-base font-bold text-on-surface mb-4">Progres Pesanan</h3>

        <div class="relative flex flex-col gap-5">
            @foreach ($orderFlow as $idx => $key)
                @php
                    $step = $steps[$key];
                    $isDone = $idx < $currentIndex || ($order->order_status === 'selesai' && $idx === 3);
                    $isCurrent = $idx === $currentIndex && $order->order_status !== 'selesai';
                @endphp
                <div class="flex items-start gap-3.5" data-step-key="{{ $key }}">
                    <div class="step-circle w-10 h-10 rounded-full flex items-center justify-center shrink-0 transition-all
                        {{ $isDone ? 'bg-secondary text-on-primary shadow-sm' : ($isCurrent ? 'bg-primary-container text-tertiary-fixed-dim ring-4 ring-primary-fixed shadow-md' : 'bg-surface-container text-outline') }}">
                        <span class="material-symbols-outlined text-[20px]">{{ $step['icon'] }}</span>
                    </div>

                    <div class="flex-1 min-w-0 pt-0.5">
                        <div class="flex items-center gap-2">
                            <p class="step-title font-heading text-sm font-bold {{ ($isDone || $isCurrent) ? 'text-on-surface' : 'text-outline' }}">
                                {{ $step['label'] }}
                            </p>
                            @if ($isCurrent)
                                <span class="step-active-badge px-2 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed text-[10px] font-bold">Aktif</span>
                            @endif
                        </div>
                        <p class="text-xs text-on-surface-variant mt-0.5">{{ $step['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Order Items Detail -->
    <div class="rounded-3xl bg-surface-container-lowest p-5 shadow-sm mb-5">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs text-on-surface-variant">Nomor Pesanan</span>
            <span class="font-heading font-bold text-sm text-primary">{{ $order->order_number }}</span>
        </div>

        <div class="divide-y divide-surface-container">
            @foreach ($order->items as $item)
                <div class="py-2.5 flex items-start justify-between gap-3 text-sm">
                    <div>
                        <p class="font-semibold text-on-surface">{{ $item->qty }}x {{ $item->menu_name }}</p>
                        @if ($item->notes)
                            <p class="text-xs text-on-surface-variant">{{ $item->notes }}</p>
                        @endif
                    </div>
                    <span class="font-semibold text-on-surface">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
            @endforeach
        </div>

        <div class="mt-3 pt-3 border-t border-surface-container flex justify-between font-heading font-bold text-base text-primary">
            <span>Total Lunas</span>
            <span>Rp{{ number_format($order->total, 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- Action Buttons: Kode Ambil & Bantuan -->
    <div class="grid grid-cols-2 gap-3">
        <button type="button" onclick="document.getElementById('modal-pickup').classList.remove('hidden')"
                class="h-12 rounded-full bg-primary-container text-on-primary font-semibold text-sm shadow-md flex items-center justify-center gap-2 active:scale-95 transition-transform">
            <span class="material-symbols-outlined text-[18px]">qr_code_2</span>
            <span>Kode Ambil</span>
        </button>
        <button type="button" onclick="document.getElementById('modal-help').classList.remove('hidden')"
                class="h-12 rounded-full bg-surface-container-lowest text-primary font-semibold text-sm shadow-sm flex items-center justify-center gap-2 hover:bg-surface-container transition-colors">
            <span class="material-symbols-outlined text-[18px]">support_agent</span>
            <span>Bantuan</span>
        </button>
    </div>

    <!-- Modal Kode Ambil -->
    <div id="modal-pickup" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="w-full max-w-sm rounded-3xl bg-surface-container-lowest p-6 text-center shadow-xl">
            <h3 class="font-heading text-lg font-bold text-on-surface">Kode Ambil Pesanan</h3>
            <p class="text-xs text-on-surface-variant mt-1">Tunjukkan nomor antrean ini ke staf bar jika diperlukan</p>

            <div class="my-5 py-6 rounded-2xl bg-primary-container text-on-primary">
                <p class="text-xs uppercase tracking-widest text-primary-fixed">Nomor Antrean</p>
                <p class="font-heading text-5xl font-bold text-tertiary-fixed-dim mt-1">#{{ $order->queue_number }}</p>
                <p class="text-xs font-semibold mt-2">{{ $order->order_number }} · MEJA {{ $order->table->table_number }}</p>
            </div>

            <button type="button" onclick="document.getElementById('modal-pickup').classList.add('hidden')"
                    class="w-full h-11 rounded-full bg-surface-container-low text-primary font-semibold text-sm">
                Tutup
            </button>
        </div>
    </div>

    <!-- Modal Bantuan -->
    <div id="modal-help" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="w-full max-w-sm rounded-3xl bg-surface-container-lowest p-6 shadow-xl">
            <h3 class="font-heading text-lg font-bold text-on-surface">Butuh Bantuan?</h3>
            <p class="text-sm text-on-surface-variant mt-2 leading-relaxed">
                Jika ada kendala dengan pesanan <strong>{{ $order->order_number }}</strong> di <strong>MEJA {{ $order->table->table_number }}</strong>, silakan sampaikan langsung ke staf bar Warkop Rindang Teduh dengan menyebutkan nomor antrean <strong>#{{ $order->queue_number }}</strong>.
            </p>
            <button type="button" onclick="document.getElementById('modal-help').classList.add('hidden')"
                    class="mt-5 w-full h-11 rounded-full bg-primary-container text-on-primary font-semibold text-sm">
                Mengerti
            </button>
        </div>
    </div>

    <!-- Real-time Polling Script -->
    <script>
        (function () {
            const pollUrl = @json(route('customer.order.status-json', $order));
            let currentStatus = @json($order->order_status);

            if (['selesai', 'dibatalkan'].includes(currentStatus)) return;

            setInterval(async () => {
                try {
                    const res = await fetch(pollUrl, { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) return;
                    const data = await res.json();
                    if (data.order_status && data.order_status !== currentStatus) {
                        window.location.reload();
                    }
                } catch (e) {}
            }, 5000);
        })();
    </script>
@endsection

@section('bottom_nav')
    @include('customer.partials.bottom-nav', ['cartCount' => $cartCount])
@endsection

