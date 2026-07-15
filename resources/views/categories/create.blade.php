@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')

<div class="max-w-2xl mx-auto">
    <!-- Breadcrumb & Header -->
    <div class="mb-6">
        <div class="flex items-center gap-2 text-slate-400 mb-2 text-xs font-bold uppercase tracking-widest">
            <a href="/categories" class="hover:text-blue-600 transition-colors">Kategori</a>
            <i data-lucide="chevron-right" class="w-3 h-3"></i>
            <span class="text-slate-800">Tambah Baru</span>
        </div>
        <h1 class="text-2xl font-bold text-slate-800">Tambah Kategori</h1>
        <p class="text-sm text-slate-500">Buat grup baru untuk mengelompokkan produk Anda</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-slate-100">
        <form method="POST" action="/categories" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Kategori</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i data-lucide="tag" class="w-4 h-4 text-slate-400"></i>
                    </div>
                    <input type="text" name="name" placeholder="Contoh: Minuman Dingin, Sembako, dll"
                           class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none"
                           required autofocus>
                </div>
                <p class="text-xs text-slate-400 mt-2 italic">*Kategori membantu Anda melihat laporan per jenis barang.</p>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="/categories" class="flex-1 text-center bg-slate-100 text-slate-600 py-3 rounded-xl font-bold hover:bg-slate-200 transition-all">
                    Batal
                </a>
                <button type="submit" class="flex-[2] bg-blue-600 text-white py-3 rounded-xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 hover:scale-[1.02] transition-all">
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
