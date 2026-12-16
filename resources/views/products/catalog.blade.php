@extends('layouts.app')

@section('title', 'ATELIER — Koleksi Esensial Minimalis')

@section('content')
@php
    $activeGender = request('gender');

    $heroContent = match ($activeGender) {
        'pria' => [
            'eyebrow' => 'KOLEKSI PRIA',
            'title'   => 'Esensial Minimalis Pria',
            'desc'    => 'Siluet terstruktur, material katun piqué, dan potongan kasual yang dirancang untuk kenyamanan aktivitas harian pria.',
            'file'    => 'banner-pria',
        ],
        'wanita' => [
            'eyebrow' => 'KOLEKSI WANITA',
            'title'   => 'Esensial Minimalis Wanita',
            'desc'    => 'Potongan bersih, tekstur ringan, dan palet warna monokrom yang mudah dipadukan untuk gaya modern sehari-hari.',
            'file'    => 'banner-wanita',
        ],
        default => [
            'eyebrow' => 'KOLEKSI MUSIM INI',
            'title'   => 'Esensial Minimalis untuk Gaya Sehari-hari',
            'desc'    => 'Potongan bersih, material pilihan, dan palet warna netral yang dirancang untuk bertahan lintas musim.',
            'file'    => 'banner-katalog',
        ],
    };

    // Deteksi otomatis file gambar di public/img/ (prioritas .png)
    $bannerUrl = null;
    foreach (['png', 'jpg', 'jpeg', 'webp'] as $ext) {
        if (file_exists(public_path("img/{$heroContent['file']}.{$ext}"))) {
            $bannerUrl = asset("img/{$heroContent['file']}.{$ext}");
            break;
        }
    }

    // Fallback ke banner-katalog.png jika banner-pria / banner-wanita belum diisi
    if (!$bannerUrl && $heroContent['file'] !== 'banner-katalog') {
        foreach (['png', 'jpg', 'jpeg', 'webp'] as $ext) {
            if (file_exists(public_path("img/banner-katalog.{$ext}"))) {
                $bannerUrl = asset("img/banner-katalog.{$ext}");
                break;
            }
        }
    }
@endphp

<!-- Highlight Banner Persegi Panjang (Teks Kiri + Foto Editorial Utuh Kanan) -->
<section class="bg-neutral-100 border border-neutral-200 mb-10 overflow-hidden">
    <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch">
        <!-- Kolom Kiri: Teks & Tombol -->
        <div class="lg:col-span-6 p-8 md:p-12 flex flex-col justify-center">
            <p class="text-[11px] uppercase tracking-[0.25em] text-neutral-500 mb-3">
                {{ $heroContent['eyebrow'] }}
            </p>
            <h1 class="text-3xl md:text-4xl font-light tracking-tight text-black leading-tight mb-4">
                {{ $heroContent['title'] }}
            </h1>
            <p class="text-xs md:text-sm text-neutral-600 leading-relaxed max-w-md mb-7">
                {{ $heroContent['desc'] }}
            </p>

            <div>
                <a href="#koleksi-produk"
                   onclick="document.getElementById('koleksi-produk').scrollIntoView({ behavior: 'smooth' }); return false;"
                   class="inline-block bg-black text-white text-[11px] font-medium uppercase tracking-[0.15em] px-6 py-3.5 hover:bg-neutral-800 transition">
                    Jelajahi Koleksi
                </a>
            </div>
        </div>

        <!-- Kolom Kanan: Foto Editorial PNG Utuh Tanpa Terpotong -->
        <div class="lg:col-span-6 h-[300px] md:h-[400px] bg-[#e5e5e5] border-t lg:border-t-0 lg:border-l border-neutral-200 flex items-end justify-center overflow-hidden">
            @if($bannerUrl)
                <img src="{{ $bannerUrl }}"
                     alt="{{ $heroContent['title'] }}"
                     class="w-full h-full object-contain object-bottom">
            @else
                <div class="w-full h-full flex flex-col items-center justify-center p-8 text-center text-neutral-400">
                    <p class="text-[11px] uppercase tracking-[0.2em] font-medium">Lookbook Image</p>
                    <p class="text-xs mt-1">Simpan foto di <code class="text-neutral-600">public/img/{{ $heroContent['file'] }}.png</code></p>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Filter Kategori & Pencarian -->
<div id="koleksi-produk" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8 scroll-mt-24">
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('home', array_filter(['gender' => request('gender')])) }}"
           class="px-4 py-2 text-[11px] font-medium uppercase tracking-wider border transition
           {{ !request('category') ? 'bg-black text-white border-black' : 'bg-white text-neutral-600 border-neutral-300 hover:border-black' }}">
            Semua
        </a>

        @foreach($categories as $category)
            <a href="{{ route('home', array_filter(['gender' => request('gender'), 'category' => $category->id])) }}"
               class="px-4 py-2 text-[11px] font-medium uppercase tracking-wider border transition
               {{ (string) request('category') === (string) $category->id ? 'bg-black text-white border-black' : 'bg-white text-neutral-600 border-neutral-300 hover:border-black' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <form action="{{ route('home') }}" method="GET" class="flex items-center gap-2">
        @if(request('gender'))
            <input type="hidden" name="gender" value="{{ request('gender') }}">
        @endif
        @if(request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..."
               class="border border-neutral-300 px-3.5 py-2 text-xs focus:outline-none focus:border-black w-48 sm:w-56">
        <button type="submit" class="border border-black bg-black text-white px-4 py-2 text-[11px] uppercase tracking-wider hover:bg-neutral-800 transition">
            Cari
        </button>
    </form>
</div>

<!-- Grid Katalog Produk -->
@if($products->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($products as $product)
            <a href="{{ route('products.show', $product->id) }}" class="group block">
                <div class="relative aspect-[3/4] bg-neutral-100 border border-neutral-200 overflow-hidden mb-3">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-xs text-neutral-400">NO IMAGE</div>
                    @endif

                    <span class="absolute top-2.5 left-2.5 bg-white/95 border border-neutral-200 px-2 py-0.5 text-[9px] font-semibold uppercase tracking-wider text-neutral-800">
                        {{ $product->gender }}
                    </span>

                    @if($product->stock <= 0)
                        <div class="absolute inset-0 bg-white/75 flex items-center justify-center">
                            <span class="bg-black text-white text-[10px] font-semibold uppercase tracking-widest px-3 py-1.5">
                                Stok Habis
                            </span>
                        </div>
                    @endif
                </div>

                <p class="text-[10px] uppercase tracking-wider text-neutral-400">
                    {{ $product->category->name ?? 'Koleksi' }}
                </p>
                <h3 class="text-sm font-medium text-neutral-900 group-hover:underline underline-offset-4 mt-0.5">
                    {{ $product->name }}
                </h3>
                <p class="text-xs font-medium text-neutral-700 mt-1">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </p>
            </a>
        @endforeach
    </div>
@else
    <div class="border border-dashed border-neutral-300 py-16 text-center">
        <p class="text-xs text-neutral-500">Belum ada produk yang tersedia pada pilihan ini.</p>
    </div>
@endif
@endsection