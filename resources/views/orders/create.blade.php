@extends('layouts.app')

@section('title', 'Checkout — ATELIER')

@section('content')
@php
    $rawStocks = $product->size_stocks ?? ['All Size' => $product->stock];
    if (isset($rawStocks['All Size']) && count($rawStocks) === 1) {
        $maxStock = (int) $rawStocks['All Size'];
    } else {
        $maxStock = $rawStocks[$selectedSize] ?? $product->stock;
    }

    $paymentOptions = [
        ['value' => 'Transfer Bank BCA', 'label' => 'Transfer Bank BCA', 'desc' => 'Virtual Account / Transfer Manual BCA'],
        ['value' => 'Transfer Bank Mandiri', 'label' => 'Transfer Bank Mandiri', 'desc' => 'Virtual Account / Transfer Manual Mandiri'],
        ['value' => 'QRIS', 'label' => 'QRIS', 'desc' => 'Scan QR via GoPay, DANA, OVO, ShopeePay, atau M-Banking'],
        ['value' => 'COD (Bayar di Tempat)', 'label' => 'COD (Bayar di Tempat)', 'desc' => 'Bayar tunai ke kurir saat paket tiba'],
    ];
@endphp

<div class="max-w-4xl mx-auto">
    <h1 class="text-2xl font-semibold tracking-tight text-black mb-8">Checkout & Pembayaran</h1>

    <div class="grid grid-cols-1 md:grid-cols-5 gap-8">
        <form action="{{ route('orders.store') }}" method="POST" class="md:col-span-3 border border-neutral-200 p-6 space-y-5">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="size" value="{{ $selectedSize }}">

            <div>
                <label class="block text-xs font-medium uppercase tracking-wider text-neutral-600 mb-1.5">Nama Penerima</label>
                <input type="text" value="{{ auth()->user()?->name }}" disabled class="w-full border border-neutral-200 bg-neutral-50 px-3.5 py-2.5 text-sm text-neutral-500">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-neutral-600 mb-1.5">Ukuran Dipilih</label>
                    <input type="text" value="{{ $selectedSize }}" disabled class="w-full border border-neutral-200 bg-neutral-50 px-3.5 py-2.5 text-sm font-semibold text-black">
                </div>
                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-neutral-600 mb-1.5">Jumlah (Maks. {{ $maxStock }})</label>
                    <input type="number" name="quantity" id="qtyInput" value="{{ min($initialQty, max(1, $maxStock)) }}" min="1" max="{{ $maxStock }}" required
                        oninput="updateTotal()" class="w-full border border-neutral-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-black">
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium uppercase tracking-wider text-neutral-600 mb-1.5">Alamat Lengkap Pengiriman</label>
                <textarea name="shipping_address" rows="3" required placeholder="Nama jalan, nomor rumah, kecamatan, kota, kode pos..."
                    class="w-full border border-neutral-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-black"></textarea>
            </div>

            <!-- Pilihan Metode Pembayaran -->
            <div>
                <label class="block text-xs font-medium uppercase tracking-wider text-neutral-600 mb-2">Metode Pembayaran</label>
                <div class="space-y-2.5">
                    @foreach($paymentOptions as $idx => $opt)
                        <label class="flex items-start gap-3 border border-neutral-300 p-3.5 cursor-pointer hover:border-black transition has-[:checked]:border-black has-[:checked]:bg-neutral-50">
                            <input type="radio" name="payment_method" value="{{ $opt['value'] }}" {{ $idx === 0 ? 'checked' : '' }} class="mt-0.5 accent-black">
                            <div>
                                <p class="text-xs font-semibold text-neutral-900">{{ $opt['label'] }}</p>
                                <p class="text-[11px] text-neutral-500 mt-0.5">{{ $opt['desc'] }}</p>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="w-full bg-black text-white text-xs font-medium uppercase tracking-wider py-4 hover:bg-neutral-800 transition">
                Buat Pesanan & Lanjut Bayar
            </button>
        </form>

        <div class="md:col-span-2 border border-neutral-200 p-6 bg-neutral-50/60 h-fit sticky top-24">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-neutral-500 mb-4">Ringkasan Pesanan</h2>
            <div class="flex gap-4 pb-4 border-b border-neutral-200">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="w-16 h-20 object-cover border border-neutral-200">
                @else
                    <div class="w-16 h-20 bg-neutral-200 flex items-center justify-center text-[10px] text-neutral-500">NO IMG</div>
                @endif
                <div>
                    <p class="text-sm font-medium text-neutral-900">{{ $product->name }}</p>
                    <p class="text-xs text-neutral-500 mt-0.5">Ukuran: <strong class="text-black">{{ $selectedSize }}</strong></p>
                    <p class="text-xs font-medium text-neutral-800 mt-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="space-y-2 py-3 border-b border-neutral-200 text-xs">
                <div class="flex justify-between text-neutral-500">
                    <span>Ongkos Kirim</span>
                    <span class="text-neutral-900 font-medium">Gratis</span>
                </div>
            </div>

            <div class="flex items-center justify-between pt-4 text-sm font-semibold">
                <span>Total Pembayaran</span>
                <span id="totalDisplay">Rp {{ number_format($product->price * min($initialQty, max(1, $maxStock)), 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>

<script>
    const unitPrice = {{ $product->price }};
    function updateTotal() {
        const qty = Math.max(1, parseInt(document.getElementById('qtyInput').value) || 1);
        document.getElementById('totalDisplay').innerText = 'Rp ' + (unitPrice * qty).toLocaleString('id-ID');
    }
</script>
@endsection