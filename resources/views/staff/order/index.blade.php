@extends('layouts.staff')

@section('title', 'Pesanan Masuk')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h1 class="font-heading text-xl sm:text-2xl font-bold text-on-surface">Pesanan Masuk</h1>
            <p class="text-xs text-on-surface-variant">Hanya menampilkan pesanan berstatus Lunas (Paid), urut nomor antrean</p>
        </div>

        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-surface-container-lowest shadow-sm text-xs font-semibold text-secondary">
            <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
            Auto-Refresh Aktif
        </span>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5">
        <div class="rounded-2xl bg-surface-container-lowest p-4 shadow-sm flex items-center justify-between gap-2">
            <div>
                <p class="text-xs text-on-surface-variant font-medium">Pesanan Baru</p>
                <p class="font-heading text-2xl font-bold text-primary mt-0.5">{{ $counts['diterima'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-tertiary-fixed/60 text-on-tertiary-fixed flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">notifications_active</span>
            </div>
        </div>
        <div class="rounded-2xl bg-surface-container-lowest p-4 shadow-sm flex items-center justify-between gap-2">
            <div>
                <p class="text-xs text-on-surface-variant font-medium">Sedang Diproses</p>
                <p class="font-heading text-2xl font-bold mt-0.5" style="color:#b47b00">{{ $counts['diproses'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-primary-fixed/60 text-on-primary-fixed flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">skillet</span>
            </div>
        </div>
        <div class="rounded-2xl bg-surface-container-lowest p-4 shadow-sm flex items-center justify-between gap-2">
            <div>
                <p class="text-xs text-on-surface-variant font-medium">Siap Diambil</p>
                <p class="font-heading text-2xl font-bold text-secondary mt-0.5">{{ $counts['siap_diambil'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-secondary-container/60 text-on-secondary-container flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">local_cafe</span>
            </div>
        </div>
        <div class="rounded-2xl bg-surface-container-lowest p-4 shadow-sm flex items-center justify-between gap-2">
            <div>
                <p class="text-xs text-on-surface-variant font-medium">Selesai Hari Ini</p>
                <p class="font-heading text-2xl font-bold text-on-surface-variant mt-0.5">{{ $counts['selesai'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-surface-container text-on-surface-variant flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">task_alt</span>
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-1 mb-5">
        @php
            $tabs = [
                'aktif' => 'Semua Aktif',
                'diterima' => 'Baru (' . $counts['diterima'] . ')',
                'diproses' => 'Diproses (' . $counts['diproses'] . ')',
                'siap_diambil' => 'Siap Diambil (' . $counts['siap_diambil'] . ')',
                'selesai' => 'Selesai (' . $counts['selesai'] . ')',
            ];
        @endphp
        @foreach ($tabs as $key => $label)
            <a href="{{ route('staff.order.index', ['status' => $key]) }}"
               class="shrink-0 px-4 py-2 rounded-full text-xs font-semibold transition-all {{ $tab === $key ? 'bg-primary-container text-on-primary shadow-sm' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <!-- Queue List -->
    @if ($orders->isEmpty())
        <div class="rounded-3xl bg-surface-container-lowest p-10 text-center shadow-sm">
            <span class="material-symbols-outlined text-[48px] text-outline mb-2">coffee_maker</span>
            <h2 class="font-heading text-base font-bold text-on-surface">Belum ada pesanan di tab ini</h2>
            <p class="text-xs text-on-surface-variant mt-1">Pesanan baru yang sudah dibayar akan muncul otomatis di sini.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach ($orders as $order)
                @php
                    $nextAction = match($order->order_status) {
                        'diterima' => ['status' => 'diproses', 'label' => 'Proses Pesanan'],
                        'diproses' => ['status' => 'siap_diambil', 'label' => 'Tandai Siap Diambil'],
                        'siap_diambil' => ['status' => 'selesai', 'label' => 'Selesaikan'],
                        default => null,
                    };
                    $statusColors = [
                        'diterima' => 'bg-tertiary-fixed text-on-tertiary-fixed',
                        'diproses' => 'bg-primary-fixed text-on-primary-fixed',
                        'siap_diambil' => 'bg-secondary-container/70 text-on-secondary-container',
                        'selesai' => 'bg-surface-container text-on-surface-variant',
                    ];
                @endphp

                <div class="rounded-3xl bg-surface-container-lowest p-5 shadow-sm flex flex-col justify-between gap-4">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-2">
                                <span class="px-3 py-1 rounded-full bg-primary-container text-on-primary font-heading font-bold text-xs">
                                    #{{ $order->queue_number }}
                                </span>
                                <span class="px-2.5 py-1 rounded-full bg-surface-container-low text-primary font-semibold text-xs">
                                    MEJA {{ $order->table->table_number }}
                                </span>
                            </div>

                            <span class="px-3 py-1 rounded-full text-[11px] font-semibold {{ $statusColors[$order->order_status] ?? 'bg-surface-container' }}">
                                {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between text-xs text-on-surface-variant mb-3">
                            <span class="font-semibold text-on-surface">{{ $order->order_number }}</span>
                            <span>{{ $order->customer->name ?: 'Pelanggan' }} · {{ $order->created_at->format('H:i') }} WIB</span>
                        </div>

                        <div class="space-y-1.5 border-t border-surface-container pt-3">
                            @foreach ($order->items as $item)
                                <div class="text-sm flex items-start justify-between gap-2">
                                    <div>
                                        <span class="font-bold text-primary">{{ $item->qty }}x</span>
                                        <span class="font-medium text-on-surface">{{ $item->menu_name }}</span>
                                        @if ($item->notes)
                                            <p class="text-xs text-error font-medium">Catatan: {{ $item->notes }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-3 border-t border-surface-container flex items-center justify-between gap-2">
                        <a href="{{ route('staff.order.show', $order) }}"
                           class="px-4 py-2 rounded-full bg-surface-container-low text-primary text-xs font-semibold hover:bg-surface-container">
                            Lihat Detail
                        </a>

                        @if ($nextAction)
                            <form method="POST" action="{{ route('staff.order.update-status', $order) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="order_status" value="{{ $nextAction['status'] }}">
                                <button type="submit"
                                        class="px-4 py-2 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary text-xs font-semibold shadow-sm hover:opacity-95 active:scale-95 transition-all">
                                    {{ $nextAction['label'] }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <script>
        (function () {
            const pollUrl = @json(route('staff.order.poll'));
            let lastUpdated = null;
            let lastCount = null;

            setInterval(async () => {
                try {
                    const res = await fetch(pollUrl, { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) return;
                    const data = await res.json();
                    if (lastUpdated !== null && (data.latest_updated !== lastUpdated || data.active_count !== lastCount)) {
                        window.location.reload();
                    }
                    lastUpdated = data.latest_updated;
                    lastCount = data.active_count;
                } catch (e) {}
            }, 5000);
        })();
    </script>
@endsection

