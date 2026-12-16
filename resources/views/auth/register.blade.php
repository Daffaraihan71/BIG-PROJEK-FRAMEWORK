@extends('layouts.app')

@section('title', 'Daftar Akun — ATELIER')

@section('content')
<div class="max-w-md mx-auto my-8 border border-neutral-200 p-8 sm:p-10 bg-white">
    <div class="text-center mb-8">
        <p class="text-xs font-bold tracking-[0.25em] uppercase text-black mb-2">ATELIER</p>
        <h1 class="text-xl font-light text-neutral-900">Buat Akun Baru</h1>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 text-xs p-3 mb-5">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-medium uppercase tracking-wider text-neutral-600 mb-1.5">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                class="w-full border border-neutral-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-black">
        </div>

        <div>
            <label class="block text-xs font-medium uppercase tracking-wider text-neutral-600 mb-1.5">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                class="w-full border border-neutral-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-black">
        </div>

        <div>
            <label class="block text-xs font-medium uppercase tracking-wider text-neutral-600 mb-1.5">Kata Sandi</label>
            <input type="password" name="password" required placeholder="Minimal 6 karakter"
                class="w-full border border-neutral-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-black">
        </div>

        <div>
            <label class="block text-xs font-medium uppercase tracking-wider text-neutral-600 mb-1.5">Konfirmasi Kata Sandi</label>
            <input type="password" name="password_confirmation" required
                class="w-full border border-neutral-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-black">
        </div>

        <button type="submit" class="w-full bg-black text-white text-xs font-medium uppercase tracking-wider py-3.5 hover:bg-neutral-800 transition mt-2">
            Daftar Sekarang
        </button>
    </form>

    <p class="text-center text-xs text-neutral-500 mt-6">
        Sudah memiliki akun?
        <a href="{{ route('login') }}" class="text-black font-medium underline">Masuk di sini</a>
    </p>
</div>
@endsection