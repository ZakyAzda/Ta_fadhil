@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')

<div class="max-w-2xl mx-auto">
    <!-- Breadcrumb & Header -->
    <div class="mb-6">
        <div class="flex items-center gap-2 text-slate-400 mb-2 text-xs font-bold uppercase tracking-widest">
            <a href="/products" class="hover:text-blue-600 transition-colors">Produk</a>
            <i data-lucide="chevron-right" class="w-3 h-3"></i>
            <span class="text-slate-800">Tambah Baru</span>
        </div>
        <h1 class="text-2xl font-bold text-slate-800">Tambah Barang Baru</h1>
        <p class="text-sm text-slate-500">Daftarkan produk baru ke dalam sistem inventaris Anda.</p>
    </div>

    <!-- Alert Error Modern -->
    @if ($errors->any())
    <div class="mb-6 bg-rose-50 border border-rose-100 p-4 rounded-xl">
        <div class="flex items-center gap-2 mb-2 text-rose-700 font-bold text-sm">
            <i data-lucide="alert-circle" class="w-4 h-4"></i>
            Oops! Terjadi kesalahan:
        </div>
        <ul class="list-disc list-inside text-xs text-rose-600 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Form Card -->
    <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-slate-100">

        <!-- IMPORTANT: tambah enctype -->
        <form method="POST" action="/products" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- KATEGORI -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori Produk</label>
                <div class="relative">
                    <select name="category_id"
                        class="w-full p-3 pl-10 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none appearance-none"
                        required>
                        <option value="" disabled selected>-- Pilih Kategori --</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>

                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="layout-grid" class="w-4 h-4"></i>
                    </div>
                </div>
            </div>

            <!-- NAMA BARANG -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Barang</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="package" class="w-4 h-4"></i>
                    </div>
                    <input type="text" name="name" placeholder="Contoh: Minyak Goreng 2L"
                        class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none"
                        required>
                </div>
            </div>

            <!-- HARGA -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Harga Jual</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none font-bold text-slate-400 text-sm">
                        Rp
                    </div>
                    <input type="number" name="price" placeholder="0"
                        class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none"
                        required>
                </div>
            </div>

            <!-- 🔥 FOTO PRODUK BARU -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Foto Produk</label>

                <input type="file" name="image" accept="image/*"
                    class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4
                    file:rounded-xl file:border-0 file:text-sm file:font-semibold
                    file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100
                    border border-slate-200 rounded-xl p-2"
                >

                <p class="mt-2 text-[10px] text-slate-400 italic">
                    *Format: JPG, PNG (maks 2MB)
                </p>
            </div>

            <!-- BUTTON -->
            <div class="flex gap-3 pt-4 border-t border-slate-50">
                <a href="/products"
                    class="flex-1 text-center bg-slate-100 text-slate-600 py-3 rounded-xl font-bold hover:bg-slate-200 transition-all">
                    Batal
                </a>

                <button type="submit"
                    class="flex-[2] bg-blue-600 text-white py-3 rounded-xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 hover:scale-[1.02] transition-all">
                    Simpan Produk
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
