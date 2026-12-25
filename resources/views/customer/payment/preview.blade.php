@extends('layouts.customer')

@section('title', 'Pembayaran')
@section('container_class', 'max-w-md mx-auto px-4 py-6')

@section('content')
    <div class="rounded-3xl bg-surface-container-lowest p-6 shadow-md text-center">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-primary-container text-on-primary flex items-center justify-center mb-4">
            <span class="material-symbols-outlined text-[34px] text-tertiary-fixed-dim">qr_code_scanner</span>
        </div>

        <span class="px-3 py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed text-xs font-semibold">
            Menunggu Pembayaran ({{ strtoupper($order->payment_method) }})
        </span>

        <h1 class="mt-3 font-heading text-xl font-bold text-on-surface">{{ $order->order_number }}</h1>
        <p class="text-xs text-on-surface-variant mt-1">
            MEJA {{ $order->table->table_number }} · Antrean #{{ $order->queue_number }}
        </p>

        <div class="my-5 p-4 rounded-2xl bg-surface-container-low">
            <p class="text-xs text-on-surface-variant">Total Pembayaran</p>
            <p class="font-heading text-2xl font-bold text-primary mt-0.5">
                Rp{{ number_format($order->total, 0, ',', '.') }}
            </p>
        </div>

        <p class="text-xs text-on-surface-variant leading-relaxed mb-5">
            Pesanan berhasil dibuat! Halaman simulasi QRIS &amp; tombol konfirmasi pembayaran akan dilengkapi pada <strong>Modul 3: Payment Dummy</strong>.
        </p>

        <a href="{{ route('customer.home') }}"
           class="inline-flex items-center justify-center gap-2 w-full h-11 rounded-full bg-primary-container text-on-primary text-sm font-semibold">
            <span>Kembali ke Beranda</span>
        </a>
    </div>
@endsection

