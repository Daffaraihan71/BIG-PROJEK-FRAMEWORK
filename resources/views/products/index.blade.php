@extends('layouts.app')

@section('title', 'Kelola Produk — ATELIER')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-black">Kelola Produk</h1>
        <p class="text-xs text-neutral-500 mt-1">Tambah, perbarui stok per ukuran, dan kelola katalog produk toko.</p>
    </div>
    <button onclick="openAddModal()" class="bg-black text-white text-xs font-medium uppercase tracking-wider px-5 py-3 hover:bg-neutral-800 transition">
        + Tambah Produk
    </button>
</div>

@if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 text-xs p-4 mb-6">
        <p class="font-semibold uppercase tracking-wider mb-1">Gagal menyimpan produk:</p>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Tabel Daftar Produk -->
<div class="border border-neutral-200 overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="border-b border-neutral-200 bg-neutral-50 text-[11px] font-semibold uppercase tracking-wider text-neutral-500">
                <th class="py-3.5 px-4">Produk</th>
                <th class="py-3.5 px-4">Kategori & Gender</th>
                <th class="py-3.5 px-4">Harga</th>
                <th class="py-3.5 px-4">Rincian Stok & Ukuran</th>
                <th class="py-3.5 px-4 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200 text-sm">
            @forelse($products as $product)
                @php
                    $photoCount = is_array($product->images) ? count($product->images) : ($product->image ? 1 : 0);
                @endphp
                <tr class="hover:bg-neutral-50/70 transition">
                    <td class="py-3.5 px-4 flex items-center gap-3.5">
                        <div class="relative shrink-0">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-12 h-14 object-cover bg-neutral-100 border border-neutral-200">
                            @else
                                <div class="w-12 h-14 bg-neutral-100 border border-neutral-200 flex items-center justify-center text-[10px] text-neutral-400">NO IMG</div>
                            @endif
                            @if($photoCount > 1)
                                <span class="absolute -bottom-1.5 -right-1.5 bg-black text-white text-[9px] px-1.5 py-0.5 font-medium">
                                    {{ $photoCount }} foto
                                </span>
                            @endif
                        </div>
                        <div>
                            <p class="font-medium text-neutral-900">{{ $product->name }}</p>
                            <p class="text-xs text-neutral-500 line-clamp-1">{{ $product->description ?? '-' }}</p>
                        </div>
                    </td>
                    <td class="py-3.5 px-4 text-xs uppercase tracking-wider text-neutral-600">
                        <span class="block font-medium text-neutral-900">{{ $product->category->name ?? '-' }}</span>
                        <span class="inline-block mt-1 px-2 py-0.5 bg-neutral-100 text-[10px] text-neutral-700">{{ $product->gender }}</span>
                    </td>
                    <td class="py-3.5 px-4 font-medium">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </td>
                    <td class="py-3.5 px-4">
                        <div class="flex flex-wrap gap-1.5">
                            @if($product->size_stocks)
                                @foreach($product->size_stocks as $sz => $qty)
                                    <span class="text-[11px] px-2 py-0.5 border {{ $qty > 0 ? 'border-neutral-300 bg-white text-neutral-800' : 'border-red-200 bg-red-50 text-red-500 line-through' }}">
                                        {{ $sz }}: {{ $qty }}
                                    </span>
                                @endforeach
                            @else
                                <span class="text-xs px-2 py-0.5 bg-neutral-100">{{ $product->stock }} pcs</span>
                            @endif
                        </div>
                        <p class="text-[11px] text-neutral-400 mt-1">Total: {{ $product->stock }} pcs</p>
                    </td>
                    <td class="py-3.5 px-4 text-right space-x-2">
                        <button onclick='openEditModal(@json($product))' class="border border-neutral-300 text-xs px-3 py-1.5 hover:border-black transition">
                            Edit
                        </button>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="border border-red-200 text-red-600 text-xs px-3 py-1.5 hover:bg-red-600 hover:text-white transition">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-10 text-center text-sm text-neutral-500">Belum ada data produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Tambah / Edit Produk -->
<div id="productModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white w-full max-w-lg border border-neutral-200 p-6 shadow-xl my-8">
        <div class="flex items-center justify-between border-b border-neutral-200 pb-4 mb-5">
            <h2 id="modalTitle" class="text-base font-semibold uppercase tracking-wider">Tambah Produk</h2>
            <button onclick="closeModal()" class="text-neutral-400 hover:text-black text-lg">&times;</button>
        </div>

        <form id="productForm" action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div>
                <label class="block text-xs font-medium uppercase tracking-wider text-neutral-600 mb-1">Nama Produk</label>
                <input type="text" name="name" id="inputName" required class="w-full border border-neutral-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-black">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-neutral-600 mb-1">Kategori</label>
                    <select name="category_id" id="inputCategory" required class="w-full border border-neutral-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-black">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-neutral-600 mb-1">Gender</label>
                    <select name="gender" id="inputGender" required class="w-full border border-neutral-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-black">
                        <option value="pria">Pria</option>
                        <option value="wanita">Wanita</option>
                        <option value="unisex">Unisex (Pria & Wanita)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium uppercase tracking-wider text-neutral-600 mb-1">Harga (Rp)</label>
                <input type="number" name="price" id="inputPrice" min="0" required class="w-full border border-neutral-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-black">
            </div>

            <!-- Pilihan Mode Ukuran & Stok (2 Opsi) -->
            <div class="border border-neutral-200 p-3.5 bg-neutral-50/70">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                    <label class="text-xs font-medium uppercase tracking-wider text-neutral-700">Pengaturan Stok & Ukuran</label>
                    <select name="size_type" id="inputSizeType" onchange="toggleSizeInputs()" class="border border-neutral-300 bg-white px-2.5 py-1 text-xs focus:outline-none focus:border-black">
                        <option value="rata">Stok Rata (S, M, L, XL)</option>
                        <option value="custom">Atur Manual per Ukuran (S, M, L, XL)</option>
                    </select>
                </div>

                <!-- Mode 1: Stok Rata untuk S, M, L, XL -->
                <div id="rataSizeInput">
                    <label class="block text-[11px] font-medium text-neutral-600 mb-1">Stok per Ukuran (Otomatis diratakan ke S, M, L, dan XL)</label>
                    <input type="number" name="stock_rata" id="stockRata" value="10" min="0" class="w-full border border-neutral-300 bg-white px-3 py-1.5 text-sm focus:outline-none focus:border-black">
                </div>

                <!-- Mode 2: Stok Manual per Ukuran -->
                <div id="customSizeInputs" class="hidden grid grid-cols-4 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-semibold text-center text-neutral-600 mb-1">S</label>
                        <input type="number" name="stock_s" id="stockS" value="0" min="0" class="w-full border border-neutral-300 bg-white px-2 py-1.5 text-sm text-center focus:outline-none focus:border-black">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-center text-neutral-600 mb-1">M</label>
                        <input type="number" name="stock_m" id="stockM" value="0" min="0" class="w-full border border-neutral-300 bg-white px-2 py-1.5 text-sm text-center focus:outline-none focus:border-black">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-center text-neutral-600 mb-1">L</label>
                        <input type="number" name="stock_l" id="stockL" value="0" min="0" class="w-full border border-neutral-300 bg-white px-2 py-1.5 text-sm text-center focus:outline-none focus:border-black">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-center text-neutral-600 mb-1">XL</label>
                        <input type="number" name="stock_xl" id="stockXL" value="0" min="0" class="w-full border border-neutral-300 bg-white px-2 py-1.5 text-sm text-center focus:outline-none focus:border-black">
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium uppercase tracking-wider text-neutral-600 mb-1">Deskripsi</label>
                <textarea name="description" id="inputDescription" rows="2" class="w-full border border-neutral-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-black"></textarea>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-xs font-medium uppercase tracking-wider text-neutral-600">Foto Produk (Bisa Pilih Banyak)</label>
                    <span class="text-[11px] text-neutral-400">Maks. 5 foto (Ctrl + Klik)</span>
                </div>
                <input type="file" name="images[]" id="inputImages" accept="image/*" multiple onchange="previewSelectedImages(event)" class="w-full border border-neutral-300 px-3 py-2 text-xs">

                <div id="imagePreviewWrapper" class="hidden mt-3 p-3 border border-neutral-200 bg-neutral-50">
                    <p id="imagePreviewLabel" class="text-[11px] font-medium text-neutral-700 mb-2">Pratinjau Foto</p>
                    <div id="imagePreviewGrid" class="flex flex-wrap gap-2.5"></div>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-neutral-200">
                <button type="button" onclick="closeModal()" class="border border-neutral-300 text-xs uppercase tracking-wider px-4 py-2.5 hover:border-black">Batal</button>
                <button type="submit" class="bg-black text-white text-xs uppercase tracking-wider px-5 py-2.5 hover:bg-neutral-800">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('productModal');
    const form = document.getElementById('productForm');
    const previewWrapper = document.getElementById('imagePreviewWrapper');
    const previewGrid = document.getElementById('imagePreviewGrid');
    const previewLabel = document.getElementById('imagePreviewLabel');

    let currentFiles = [];
    let draggedIndex = null;

    function syncFilesToInput() {
        const dt = new DataTransfer();
        currentFiles.forEach(file => dt.items.add(file));
        document.getElementById('inputImages').files = dt.files;
    }

    function setAsMain(index) {
        if (index <= 0 || index >= currentFiles.length) return;
        const [selected] = currentFiles.splice(index, 1);
        currentFiles.unshift(selected);
        syncFilesToInput();
        renderNewFileThumbnails();
    }

    function renderNewFileThumbnails() {
        previewGrid.innerHTML = '';
        if (!currentFiles || currentFiles.length === 0) {
            previewWrapper.classList.add('hidden');
            return;
        }

        previewLabel.innerText = `${currentFiles.length} foto dipilih (klik atau geser foto untuk ubah cover Utama):`;

        currentFiles.forEach((file, index) => {
            const url = URL.createObjectURL(file);
            const box = document.createElement('div');
            box.draggable = true;
            box.title = index === 0 ? 'Cover Utama' : 'Klik atau geser untuk jadikan cover Utama';
            box.className = `relative w-16 h-20 border overflow-hidden cursor-pointer select-none transition ${
                index === 0 ? 'border-black ring-2 ring-black' : 'border-neutral-300 opacity-80 hover:opacity-100 hover:border-black'
            }`;

            box.innerHTML = `
                <img src="${url}" class="w-full h-full object-cover pointer-events-none">
                ${index === 0
                    ? '<span class="absolute bottom-0 inset-x-0 bg-black text-white text-[9px] font-semibold text-center py-0.5 uppercase tracking-wider">Utama</span>'
                    : '<span class="absolute bottom-0 inset-x-0 bg-white/90 text-neutral-700 text-[8px] text-center py-0.5">Jadikan Utama</span>'
                }
            `;

            box.onclick = () => setAsMain(index);

            box.ondragstart = (e) => {
                draggedIndex = index;
                e.dataTransfer.effectAllowed = 'move';
            };
            box.ondragover = (e) => {
                e.preventDefault();
                e.dataTransfer.dropEffect = 'move';
            };
            box.ondrop = (e) => {
                e.preventDefault();
                if (draggedIndex === null || draggedIndex === index) return;
                const [moved] = currentFiles.splice(draggedIndex, 1);
                currentFiles.splice(index, 0, moved);
                draggedIndex = null;
                syncFilesToInput();
                renderNewFileThumbnails();
            };

            previewGrid.appendChild(box);
        });

        previewWrapper.classList.remove('hidden');
    }

    function renderExistingThumbnails(urls) {
        previewGrid.innerHTML = '';
        if (!urls || urls.length === 0) {
            previewWrapper.classList.add('hidden');
            return;
        }

        previewLabel.innerText = 'Foto saat ini (pilih file baru jika ingin mengganti foto):';
        urls.forEach((url, index) => {
            const box = document.createElement('div');
            box.className = 'relative w-16 h-20 border border-neutral-300 bg-white overflow-hidden';
            box.innerHTML = `
                <img src="${url}" class="w-full h-full object-cover">
                ${index === 0 ? '<span class="absolute bottom-0 inset-x-0 bg-black/80 text-white text-[9px] text-center py-0.5 uppercase">Utama</span>' : ''}
            `;
            previewGrid.appendChild(box);
        });
        previewWrapper.classList.remove('hidden');
    }

    function previewSelectedImages(event) {
        currentFiles = Array.from(event.target.files).slice(0, 5);
        syncFilesToInput();
        renderNewFileThumbnails();
    }

    function toggleSizeInputs() {
        const type = document.getElementById('inputSizeType').value;
        document.getElementById('rataSizeInput').classList.toggle('hidden', type !== 'rata');
        document.getElementById('customSizeInputs').classList.toggle('hidden', type !== 'custom');
    }

    function openAddModal() {
        document.getElementById('modalTitle').innerText = 'Tambah Produk';
        form.action = "{{ route('products.store') }}";
        document.getElementById('formMethod').value = 'POST';
        form.reset();
        currentFiles = [];
        renderNewFileThumbnails();
        document.getElementById('inputSizeType').value = 'rata';
        toggleSizeInputs();
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function openEditModal(product) {
        document.getElementById('modalTitle').innerText = 'Edit Produk';
        form.action = `/products/${product.id}`;
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('inputName').value = product.name;
        document.getElementById('inputCategory').value = product.category_id;
        document.getElementById('inputGender').value = product.gender ?? 'unisex';
        document.getElementById('inputPrice').value = product.price;
        document.getElementById('inputDescription').value = product.description ?? '';
        document.getElementById('inputImages').value = '';
        currentFiles = [];

        const existingPaths = (product.images && product.images.length > 0)
            ? product.images
            : (product.image ? [product.image] : []);
        const urls = existingPaths.map(path => `/storage/${path}`);
        renderExistingThumbnails(urls);

        const stocks = product.size_stocks || {};
        if (stocks['All Size'] !== undefined) {
            document.getElementById('inputSizeType').value = 'rata';
            document.getElementById('stockRata').value = stocks['All Size'];
        } else if (
            stocks['S'] !== undefined &&
            stocks['S'] === stocks['M'] &&
            stocks['M'] === stocks['L'] &&
            stocks['L'] === stocks['XL']
        ) {
            document.getElementById('inputSizeType').value = 'rata';
            document.getElementById('stockRata').value = stocks['S'];
        } else {
            document.getElementById('inputSizeType').value = 'custom';
            document.getElementById('stockS').value = stocks['S'] ?? 0;
            document.getElementById('stockM').value = stocks['M'] ?? 0;
            document.getElementById('stockL').value = stocks['L'] ?? 0;
            document.getElementById('stockXL').value = stocks['XL'] ?? 0;
        }
        toggleSizeInputs();

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection