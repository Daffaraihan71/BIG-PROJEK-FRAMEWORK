@extends('layouts.app')

@section('title', auth()->user()->role === 'admin' ? 'Kelola Pesanan — ATELIER' : 'Pesanan Saya — ATELIER')

@section('content')
@php
    $statusLabels = [
        'pending'   => 'Menunggu Bayar',
        'paid'      => 'Sudah Dibayar',
        'shipped'   => 'Dikirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];
@endphp

<div class="mb-8">
    <h1 class="text-2xl font-semibold tracking-tight text-black">
        {{ auth()->user()->role === 'admin' ? 'Kelola Pesanan' : 'Pesanan Saya' }}
    </h1>
    <p class="text-xs text-neutral-500 mt-1">
        {{ auth()->user()->role === 'admin' ? 'Pantau pembayaran masuk dan perbarui status pengiriman.' : 'Riwayat pembelian, konfirmasi pembayaran, dan konfirmasi penerimaan barang.' }}
    </p>
</div>

<div class="border border-neutral-200 overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="border-b border-neutral-200 bg-neutral-50 text-[11px] font-semibold uppercase tracking-wider text-neutral-500">
                <th class="py-3.5 px-4">ID</th>
                @if(auth()->user()->role === 'admin')
                    <th class="py-3.5 px-4">Pemesan</th>
                @endif
                <th class="py-3.5 px-4">Produk</th>
                <th class="py-3.5 px-4">Total & Pembayaran</th>
                <th class="py-3.5 px-4">Alamat</th>
                <th class="py-3.5 px-4">Status</th>
                <th class="py-3.5 px-4 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200 text-sm">
            @forelse($orders as $order)
                <tr class="hover:bg-neutral-50/70 transition">
                    <td class="py-3.5 px-4 text-xs font-mono text-neutral-500">#{{ $order->id }}</td>
                    @if(auth()->user()->role === 'admin')
                        <td class="py-3.5 px-4 text-xs font-medium text-neutral-900">{{ $order->user->name ?? '-' }}</td>
                    @endif
                    <td class="py-3.5 px-4">
                        <p class="font-medium text-neutral-900">{{ $order->product->name ?? 'Produk dihapus' }}</p>
                        <p class="text-xs text-neutral-500">Ukuran {{ $order->size }} &bull; {{ $order->quantity }} pcs</p>
                    </td>
                    <td class="py-3.5 px-4">
                        <p class="font-medium text-neutral-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                        <p class="text-[11px] text-neutral-500 mt-0.5">
                            {{ $order->payment_method }}
                            @if($order->payment_proof)
                                &bull; <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="underline text-black">Bukti</a>
                            @endif
                        </p>
                    </td>
                    <td class="py-3.5 px-4 text-xs text-neutral-600 max-w-xs truncate">{{ $order->shipping_address }}</td>
                    <td class="py-3.5 px-4">
                        @if(auth()->user()->role === 'admin')
                            <form action="{{ route('orders.update', $order->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <select name="status" onchange="this.form.submit()" class="border border-neutral-300 text-xs uppercase px-2.5 py-1.5 bg-white focus:border-black">
                                    @foreach($statusLabels as $key => $label)
                                        <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </form>
                        @else
                            <span class="text-[11px] uppercase px-2.5 py-1 font-medium {{ in_array($order->status, ['paid', 'shipped', 'completed']) ? 'bg-black text-white' : 'bg-neutral-100 text-neutral-800' }}">
                                {{ $statusLabels[$order->status] ?? $order->status }}
                            </span>
                        @endif
                    </td>
                    <td class="py-3.5 px-4 text-right space-x-2">
                        @if($order->status === 'shipped' && auth()->user()->role !== 'admin')
                            <form action="{{ route('orders.receive', $order->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-black text-white text-xs px-3 py-1.5 hover:bg-neutral-800 transition">
                                    Terima Barang
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('orders.show', $order->id) }}" class="border border-neutral-300 text-xs px-3 py-1.5 hover:border-black transition inline-block">
                            {{ $order->status === 'pending' && auth()->user()->role !== 'admin' ? 'Bayar / Detail' : 'Detail' }}
                        </a>

                        @if(auth()->user()->role === 'admin')
                            <form action="{{ route('orders.destroy', $order->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data pesanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="border border-red-200 text-red-600 text-xs px-3 py-1.5 hover:bg-red-600 hover:text-white transition">
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-10 text-center text-sm text-neutral-500">Belum ada riwayat pesanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection