@extends('layouts.app')

@section('title', $product->name . ' — ATELIER')

@section('content')
@php
    $rawStocks = $product->size_stocks ?? ['All Size' => $product->stock];

    // Jika produk tersimpan sebagai 'All Size', otomatis tampilkan pilihan ukuran S, M, L, XL dengan stok rata
    if (isset($rawStocks['All Size']) && count($rawStocks) === 1) {
        $allQty = (int) $rawStocks['All Size'];
        $sizeStocks = [
            'S'  => $allQty,
            'M'  => $allQty,
            'L'  => $allQty,
            'XL' => $allQty,
        ];
    } else {
        $sizeStocks = $rawStocks;
    }

    $defaultSize = collect($sizeStocks)->filter(fn($qty) => $qty > 0)->keys()->first() ?? array_key_first($sizeStocks);
    $galleryImages = !empty($product->images)
        ? $product->images
        : ($product->image ? [$product->image] : []);
@endphp

<div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
    <!-- Kolom Kiri: Foto Utama + Galeri Thumbnail -->
    <div class="lg:col-span-5">
        <div class="aspect-[3/4] bg-neutral-100 border border-neutral-200 overflow-hidden mb-3">
            @if(count($galleryImages) > 0)
                <img id="mainProductImage" src="{{ asset('storage/' . $galleryImages[0]) }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition duration-300">
            @else
                <div class="w-full h-full flex items-center justify-center text-sm text-neutral-400">Tidak ada gambar</div>
            @endif
        </div>

        @if(count($galleryImages) > 1)
            <div class="grid grid-cols-5 gap-2.5">
                @foreach($galleryImages as $idx => $img)
                    <button type="button"
                        onclick="switchMainImage('{{ asset('storage/' . $img) }}', this)"
                        class="thumb-btn aspect-[3/4] border overflow-hidden bg-neutral-100 transition {{ $idx === 0 ? 'border-black ring-1 ring-black' : 'border-neutral-200 opacity-70 hover:opacity-100' }}">
                        <img src="{{ asset('storage/' . $img) }}" alt="Thumbnail {{ $idx + 1 }}" class="w-full h-full object-cover">
                    </button>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Kolom Tengah: Detail & Pilih Ukuran -->
    <div class="lg:col-span-4">
        <div class="flex items-center gap-2 text-xs uppercase tracking-[0.2em] text-neutral-500 mb-2">
            <span>{{ $product->category->name ?? 'Koleksi' }}</span>
            <span>&bull;</span>
            <span>{{ $product->gender }}</span>
        </div>

        <h1 class="text-2xl font-medium text-black leading-snug mb-2">
            {{ $product->name }} — <span id="titleSize">{{ $defaultSize }}</span>
        </h1>
        <p class="text-2xl font-semibold text-neutral-900 mb-6">
            Rp {{ number_format($product->price, 0, ',', '.') }}
        </p>

        <div class="border-t border-neutral-200 pt-5 mb-5">
            <p class="text-xs text-neutral-600 mb-3">
                Pilih ukuran: <strong id="selectedSizeLabel" class="text-black">{{ $defaultSize }}</strong>
            </p>

            <div class="flex flex-wrap gap-2.5" id="sizeButtons">
                @foreach($sizeStocks as $size => $qty)
                    <button type="button"
                        onclick="selectSize('{{ $size }}')"
                        data-size="{{ $size }}"
                        class="size-btn min-w-[46px] px-3.5 py-2 text-xs font-medium border transition
                        {{ $qty > 0 ? 'border-neutral-300 text-neutral-900 hover:border-black' : 'border-dashed border-neutral-300 text-neutral-400 bg-neutral-50' }}">
                        {{ $size }}
                    </button>
                @endforeach
            </div>

            <p id="outOfStockAlert" class="hidden text-xs text-red-600 mt-3 leading-relaxed">
                Stok varian ini habis. Silakan pilih ukuran lain yang tersedia.
            </p>
        </div>

        <div class="border-t border-neutral-200 pt-5">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-black mb-2">Detail Produk</h2>
            <p class="text-sm text-neutral-600 leading-relaxed">
                {{ $product->description ?? 'Produk esensial minimalis dengan kualitas bahan pilihan dari ATELIER.' }}
            </p>
        </div>
    </div>

    <!-- Kolom Kanan: Kartu Atur Jumlah & Subtotal -->
    <div class="lg:col-span-3 border border-neutral-200 p-5 bg-white sticky top-24">
        <h2 class="text-sm font-semibold text-black mb-3">Atur jumlah</h2>
        <p id="cardSizeText" class="text-xs text-neutral-600 pb-3 mb-4 border-b border-neutral-200">{{ $defaultSize }}</p>

        <div class="flex items-center justify-between mb-4">
            <div class="inline-flex items-center border border-neutral-300">
                <button type="button" id="btnMinus" onclick="changeQty(-1)" class="px-3 py-1.5 text-sm text-neutral-600 hover:text-black disabled:opacity-30">&minus;</button>
                <span id="qtyDisplay" class="px-3.5 py-1.5 text-xs font-semibold">1</span>
                <button type="button" id="btnPlus" onclick="changeQty(1)" class="px-3 py-1.5 text-sm text-neutral-600 hover:text-black disabled:opacity-30">&plus;</button>
            </div>

            <span id="stockLabel" class="text-xs text-neutral-600">Stok: <strong class="text-black">Sisa 0</strong></span>
        </div>

        <div class="flex items-center justify-between py-3 border-t border-neutral-200 mb-4">
            <span class="text-xs text-neutral-500">Subtotal</span>
            <span id="subtotalLabel" class="text-base font-semibold text-black">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
        </div>

        <a id="buyButton" href="{{ route('orders.create', ['product_id' => $product->id, 'size' => $defaultSize, 'quantity' => 1]) }}"
           class="block w-full text-center bg-black text-white text-xs font-medium uppercase tracking-wider py-3.5 hover:bg-neutral-800 transition">
            Beli Sekarang
        </a>

        <button id="disabledBuyButton" disabled
            class="hidden w-full bg-neutral-200 text-neutral-500 text-xs font-medium uppercase tracking-wider py-3.5 cursor-not-allowed">
            Stok Habis
        </button>
    </div>
</div>

<script>
    function switchMainImage(src, btnEl) {
        const mainImg = document.getElementById('mainProductImage');
        if (mainImg) mainImg.src = src;

        document.querySelectorAll('.thumb-btn').forEach(btn => {
            btn.classList.remove('border-black', 'ring-1', 'ring-black');
            btn.classList.add('border-neutral-200', 'opacity-70');
        });
        btnEl.classList.remove('border-neutral-200', 'opacity-70');
        btnEl.classList.add('border-black', 'ring-1', 'ring-black');
    }

    const sizeStocks = @json($sizeStocks);
    const unitPrice = {{ $product->price }};
    const checkoutBaseUrl = "{{ route('orders.create', ['product_id' => $product->id]) }}";
    let currentSize = "{{ $defaultSize }}";
    let currentQty = 1;

    function selectSize(size) {
        currentSize = size;
        const maxStock = parseInt(sizeStocks[size] ?? 0);

        document.getElementById('titleSize').innerText = size;
        document.getElementById('selectedSizeLabel').innerText = size;
        document.getElementById('cardSizeText').innerText = size;

        document.querySelectorAll('.size-btn').forEach(btn => {
            if (btn.dataset.size === size) {
                btn.classList.add('border-black', 'bg-black', 'text-white');
                btn.classList.remove('border-neutral-300', 'border-dashed', 'text-neutral-900', 'text-neutral-400', 'bg-neutral-50');
            } else {
                btn.classList.remove('border-black', 'bg-black', 'text-white');
                const st = parseInt(sizeStocks[btn.dataset.size] ?? 0);
                if (st > 0) {
                    btn.classList.add('border-neutral-300', 'text-neutral-900');
                } else {
                    btn.classList.add('border-dashed', 'border-neutral-300', 'text-neutral-400', 'bg-neutral-50');
                }
            }
        });

        const alertEl = document.getElementById('outOfStockAlert');
        const stockLabel = document.getElementById('stockLabel');
        const buyBtn = document.getElementById('buyButton');
        const disabledBtn = document.getElementById('disabledBuyButton');

        if (maxStock > 0) {
            currentQty = 1;
            alertEl.classList.add('hidden');
            stockLabel.innerHTML = `Stok: <strong class="text-amber-600">Sisa ${maxStock}</strong>`;
            buyBtn.classList.remove('hidden');
            disabledBtn.classList.add('hidden');
        } else {
            currentQty = 0;
            alertEl.classList.remove('hidden');
            stockLabel.innerHTML = `Stok: <strong class="text-red-600">Habis</strong>`;
            buyBtn.classList.add('hidden');
            disabledBtn.classList.remove('hidden');
        }

        renderQtyAndSubtotal(maxStock);
    }

    function changeQty(delta) {
        const maxStock = parseInt(sizeStocks[currentSize] ?? 0);
        if (maxStock <= 0) return;

        currentQty = Math.min(maxStock, Math.max(1, currentQty + delta));
        renderQtyAndSubtotal(maxStock);
    }

    function renderQtyAndSubtotal(maxStock) {
        document.getElementById('qtyDisplay').innerText = currentQty;
        document.getElementById('btnMinus').disabled = currentQty <= 1;
        document.getElementById('btnPlus').disabled = currentQty >= maxStock;

        if (maxStock > 0) {
            const total = unitPrice * currentQty;
            document.getElementById('subtotalLabel').innerText = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('buyButton').href = `${checkoutBaseUrl}&size=${encodeURIComponent(currentSize)}&quantity=${currentQty}`;
        } else {
            document.getElementById('subtotalLabel').innerText = '-';
        }
    }

    selectSize(currentSize);
</script>
@endsection