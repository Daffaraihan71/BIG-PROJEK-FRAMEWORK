@extends('layouts.app')

@section('title', 'Detail Pesanan #' . str_pad($order->id, 5, '0', STR_PAD_LEFT) . ' — ATELIER')

@section('content')
@php
    $isPending = $order->status === 'pending';
    $isCod = $order->payment_method === 'COD (Bayar di Tempat)';
    $statusLabels = [
        'pending'   => 'Menunggu Bayar',
        'paid'      => 'Sudah Dibayar',
        'shipped'   => 'Sedang Dikirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];
    $vaNumber = $order->payment_method === 'Transfer Bank Mandiri'
        ? '137000' . str_pad($order->id, 10, '0', STR_PAD_LEFT)
        : '88010' . str_pad($order->id, 11, '0', STR_PAD_LEFT);
@endphp

<div class="max-w-xl mx-auto my-6 border border-neutral-200 p-8 bg-white">
    <div class="text-center mb-6">
        <div class="w-12 h-12 mx-auto flex items-center justify-center text-lg mb-4 {{ $isPending ? 'border border-black text-black' : 'bg-black text-white' }}">
            {{ $isPending ? '!' : '✓' }}
        </div>
        <p class="text-[11px] uppercase tracking-[0.25em] text-neutral-500">Order #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</p>
        <h1 class="text-2xl font-light text-black mt-1">
            @if($isPending && !$isCod)
                Menunggu Pembayaran
            @elseif($isPending && $isCod)
                Pesanan COD Diterima
            @elseif($order->status === 'paid')
                Pembayaran Berhasil
            @elseif($order->status === 'shipped')
                Pesanan Sedang Dikirim
            @elseif($order->status === 'completed')
                Pesanan Selesai
            @else
                Pesanan Dibatalkan
            @endif
        </h1>
    </div>

    <!-- Rincian Transaksi -->
    <div class="border-y border-neutral-200 py-4 text-xs space-y-2.5 mb-6">
        <div class="flex justify-between">
            <span class="text-neutral-500">Produk</span>
            <span class="font-medium text-neutral-900">{{ $order->product->name ?? 'Produk' }} ({{ $order->size }} &times; {{ $order->quantity }})</span>
        </div>
        <div class="flex justify-between">
            <span class="text-neutral-500">Metode Pembayaran</span>
            <span class="font-medium text-neutral-900">{{ $order->payment_method }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-neutral-500">Status</span>
            <span class="uppercase font-semibold px-2 py-0.5 {{ in_array($order->status, ['paid', 'shipped', 'completed']) ? 'bg-black text-white' : 'bg-neutral-100 text-neutral-800' }}">
                {{ $statusLabels[$order->status] ?? $order->status }}
            </span>
        </div>
        <div class="flex justify-between">
            <span class="text-neutral-500">Alamat Pengiriman</span>
            <span class="text-right max-w-[60%] text-neutral-800">{{ $order->shipping_address }}</span>
        </div>
        @if($order->payment_proof)
            <div class="flex justify-between items-center">
                <span class="text-neutral-500">Bukti Pembayaran</span>
                <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="underline font-medium text-black">Lihat Bukti Transfer</a>
            </div>
        @endif
        <div class="flex justify-between pt-3 border-t border-neutral-100 text-sm font-semibold">
            <span>Total Tagihan</span>
            <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- Blok 1: Instruksi & Konfirmasi Pembayaran (Saat Pending & Non-COD) -->
    @if($isPending && !$isCod && auth()->id() === $order->user_id)
        <div class="border border-neutral-200 bg-neutral-50 p-5 mb-6">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-neutral-700 mb-3">Instruksi Pembayaran</p>

            @if($order->payment_method === 'QRIS')
                <div class="flex flex-col items-center text-center py-3 bg-white border border-neutral-200 mb-4">
                    <svg class="w-32 h-32 text-black mb-2" viewBox="0 0 100 100" fill="currentColor">
                        <rect x="10" y="10" width="25" height="25" fill="none" stroke="currentColor" stroke-width="5"/>
                        <rect x="17" y="17" width="11" height="11"/>
                        <rect x="65" y="10" width="25" height="25" fill="none" stroke="currentColor" stroke-width="5"/>
                        <rect x="72" y="17" width="11" height="11"/>
                        <rect x="10" y="65" width="25" height="25" fill="none" stroke="currentColor" stroke-width="5"/>
                        <rect x="17" y="72" width="11" height="11"/>
                        <rect x="45" y="12" width="8" height="8"/><rect x="45" y="28" width="8" height="14"/>
                        <rect x="14" y="45" width="14" height="8"/><rect x="36" y="45" width="16" height="8"/>
                        <rect x="60" y="45" width="10" height="16"/><rect x="78" y="45" width="10" height="8"/>
                        <rect x="45" y="65" width="12" height="12"/><rect x="65" y="65" width="10" height="23"/>
                        <rect x="80" y="75" width="10" height="13"/>
                    </svg>
                    <p class="text-[11px] font-medium text-neutral-800">ATELIER STORE — QRIS</p>
                    <p class="text-[10px] text-neutral-500">NMID: ID1020260000{{ $order->id }}</p>
                </div>
            @else
                <div class="bg-white border border-neutral-200 p-3.5 mb-4 flex items-center justify-between">
                    <div>
                        <p class="text-[11px] text-neutral-500">Nomor Virtual Account ({{ $order->payment_method }})</p>
                        <p id="vaText" class="text-base font-mono font-semibold tracking-wider text-black mt-0.5">{{ $vaNumber }}</p>
                        <p class="text-[10px] text-neutral-400 mt-0.5">a.n. PT ATELIER INDONESIA</p>
                    </div>
                    <button type="button" onclick="copyVA()" id="copyBtn" class="border border-neutral-300 text-[11px] uppercase tracking-wider px-3 py-1.5 hover:border-black transition">
                        Salin
                    </button>
                </div>
            @endif

            <form action="{{ route('orders.pay', $order->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-[11px] font-medium text-neutral-600 mb-1">Unggah Bukti Transfer (Opsional)</label>
                    <input type="file" name="payment_proof" accept="image/*" class="w-full border border-neutral-300 bg-white px-3 py-1.5 text-xs">
                </div>
                <button type="submit" class="w-full bg-black text-white text-xs font-medium uppercase tracking-wider py-3.5 hover:bg-neutral-800 transition">
                    Konfirmasi Sudah Bayar
                </button>
            </form>
        </div>
    @elseif($isPending && $isCod)
        <div class="border border-neutral-200 bg-neutral-50 p-4 mb-6 text-xs text-neutral-600">
            Siapkan uang tunai sebesar <strong class="text-black">Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong> untuk dibayarkan kepada kurir saat paket sampai di alamat tujuan.
        </div>
    @endif

    <!-- Blok 2: Konfirmasi Barang Diterima (Muncul saat status SHIPPED / Sedang Dikirim) -->
    @if($order->status === 'shipped' && auth()->id() === $order->user_id)
        <div class="border border-neutral-200 bg-neutral-50 p-5 mb-6">
            <p class="text-xs text-neutral-600 mb-3 leading-relaxed">
                Paket Anda sedang dalam perjalanan menuju alamat tujuan. Klik tombol di bawah jika barang sudah Anda terima dengan baik.
            </p>
            <form action="{{ route('orders.receive', $order->id) }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-black text-white text-xs font-medium uppercase tracking-wider py-3.5 hover:bg-neutral-800 transition">
                    Konfirmasi Barang Diterima
                </button>
            </form>
        </div>
    @endif

    <div class="flex gap-3">
        <a href="{{ route('home') }}" class="flex-1 text-center border border-neutral-300 text-xs uppercase tracking-wider py-3 hover:border-black transition">
            Lanjut Belanja
        </a>
        <a href="{{ route('orders.index') }}" class="flex-1 text-center bg-black text-white text-xs uppercase tracking-wider py-3 hover:bg-neutral-800 transition">
            Daftar Pesanan
        </a>
    </div>
</div>

<script>
    function copyVA() {
        const va = document.getElementById('vaText').innerText;
        navigator.clipboard.writeText(va);
        const btn = document.getElementById('copyBtn');
        btn.innerText = 'Tersalin';
        setTimeout(() => btn.innerText = 'Salin', 2000);
    }
</script>
@endsection