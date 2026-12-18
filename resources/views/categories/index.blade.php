@extends('layouts.app')

@section('title', 'Kelola Kategori — ATELIER')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-black">Kelola Kategori</h1>
        <p class="text-xs text-neutral-500 mt-1">Atur pengelompokan koleksi produk di etalase toko.</p>
    </div>
    <button onclick="openAddCatModal()" class="bg-black text-white text-xs font-medium uppercase tracking-wider px-5 py-3 hover:bg-neutral-800 transition">
        + Tambah Kategori
    </button>
</div>

<div class="border border-neutral-200 overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="border-b border-neutral-200 bg-neutral-50 text-[11px] font-semibold uppercase tracking-wider text-neutral-500">
                <th class="py-3.5 px-4">Nama Kategori</th>
                <th class="py-3.5 px-4">Slug</th>
                <th class="py-3.5 px-4">Jumlah Produk</th>
                <th class="py-3.5 px-4">Deskripsi</th>
                <th class="py-3.5 px-4 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200 text-sm">
            @forelse($categories as $category)
                <tr class="hover:bg-neutral-50/70 transition">
                    <td class="py-3.5 px-4 font-medium text-neutral-900">{{ $category->name }}</td>
                    <td class="py-3.5 px-4 text-xs text-neutral-500 font-mono">{{ $category->slug }}</td>
                    <td class="py-3.5 px-4 text-xs">
                        <span class="px-2 py-1 bg-neutral-100 text-neutral-800">{{ $category->products_count }} produk</span>
                    </td>
                    <td class="py-3.5 px-4 text-xs text-neutral-600">{{ $category->description ?? '-' }}</td>
                    <td class="py-3.5 px-4 text-right space-x-2">
                        <button onclick='openEditCatModal(@json($category))' class="border border-neutral-300 text-xs px-3 py-1.5 hover:border-black transition">
                            Edit
                        </button>
                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini? Produk di dalamnya juga akan terhapus.')">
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
                    <td colspan="5" class="py-10 text-center text-sm text-neutral-500">Belum ada data kategori.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Tambah / Edit Kategori -->
<div id="categoryModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white w-full max-w-md border border-neutral-200 p-6 shadow-xl">
        <div class="flex items-center justify-between border-b border-neutral-200 pb-4 mb-5">
            <h2 id="catModalTitle" class="text-base font-semibold uppercase tracking-wider">Tambah Kategori</h2>
            <button onclick="closeCatModal()" class="text-neutral-400 hover:text-black text-lg">&times;</button>
        </div>

        <form id="categoryForm" action="{{ route('categories.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="_method" id="catFormMethod" value="POST">

            <div>
                <label class="block text-xs font-medium uppercase tracking-wider text-neutral-600 mb-1">Nama Kategori</label>
                <input type="text" name="name" id="catInputName" required class="w-full border border-neutral-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-black">
            </div>

            <div>
                <label class="block text-xs font-medium uppercase tracking-wider text-neutral-600 mb-1">Deskripsi</label>
                <textarea name="description" id="catInputDescription" rows="3" class="w-full border border-neutral-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-black"></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-neutral-200">
                <button type="button" onclick="closeCatModal()" class="border border-neutral-300 text-xs uppercase tracking-wider px-4 py-2.5 hover:border-black">Batal</button>
                <button type="submit" class="bg-black text-white text-xs uppercase tracking-wider px-5 py-2.5 hover:bg-neutral-800">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    const catModal = document.getElementById('categoryModal');
    const catForm = document.getElementById('categoryForm');

    function openAddCatModal() {
        document.getElementById('catModalTitle').innerText = 'Tambah Kategori';
        catForm.action = "{{ route('categories.store') }}";
        document.getElementById('catFormMethod').value = 'POST';
        catForm.reset();
        catModal.classList.remove('hidden');
        catModal.classList.add('flex');
    }

    function openEditCatModal(category) {
        document.getElementById('catModalTitle').innerText = 'Edit Kategori';
        catForm.action = `/categories/${category.id}`;
        document.getElementById('catFormMethod').value = 'PUT';
        document.getElementById('catInputName').value = category.name;
        document.getElementById('catInputDescription').value = category.description ?? '';
        catModal.classList.remove('hidden');
        catModal.classList.add('flex');
    }

    function closeCatModal() {
        catModal.classList.add('hidden');
        catModal.classList.remove('flex');
    }
</script>
@endsection