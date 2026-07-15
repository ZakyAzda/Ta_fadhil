@extends('layouts.app')

@section('title', 'Edit Data Barang')

@section('content')

<div class="max-w-2xl mx-auto">
    <!-- Header & Navigasi -->
    <div class="mb-6">
        <div class="flex items-center gap-2 text-slate-400 mb-2 text-xs font-bold uppercase tracking-widest">
            <a href="/products" class="hover:text-blue-600 transition-colors">Produk</a>
            <i data-lucide="chevron-right" class="w-3 h-3"></i>
            <span class="text-slate-800">Edit Produk</span>
        </div>
        <h1 class="text-2xl font-bold text-slate-800">Edit Informasi Produk</h1>
        <p class="text-sm text-slate-500">
            Mengubah detail untuk:
            <span class="font-semibold text-blue-600">{{ $product->name }}</span>
        </p>
    </div>

    <!-- FORM CARD -->
    <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-blue-50 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1.5 bg-blue-600"></div>

        <!-- IMPORTANT: enctype untuk upload -->
        <form method="POST" action="/products/{{ $product->id }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- FOTO PRODUK (BARU) -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Foto Produk</label>

                <div class="flex items-center gap-4 mb-3">
                    @if($product->image)
                        <img src="{{ asset('images/products/'.$product->image) }}"
                             class="w-20 h-20 object-cover rounded-xl border border-slate-200">
                    @else
                        <div class="w-20 h-20 flex items-center justify-center bg-slate-100 rounded-xl text-slate-400 text-xs">
                            No Image
                        </div>
                    @endif

                    <div class="text-xs text-slate-400">
                        Foto saat ini
                    </div>
                </div>

                <input type="file" name="image" accept="image/*"
                    class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4
                    file:rounded-xl file:border-0 file:text-sm file:font-semibold
                    file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100
                    border border-slate-200 rounded-xl p-2">
            </div>

            <!-- NAMA -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Barang</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-500 transition-colors">
                        <i data-lucide="package" class="w-5 h-5"></i>
                    </div>
                    <input type="text" name="name" value="{{ $product->name }}"
                           class="w-full pl-11 p-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none"
                           required>
                </div>
            </div>

            <!-- KATEGORI -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-500 transition-colors">
                        <i data-lucide="layout-grid" class="w-5 h-5"></i>
                    </div>

                    <select name="category_id"
                        class="w-full pl-11 p-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none bg-white appearance-none"
                        required>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" {{ $product->category_id == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>

                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                    </div>
                </div>
            </div>

            <!-- HARGA -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Harga Jual</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none font-bold text-slate-400 group-focus-within:text-blue-500 transition-colors text-sm">
                        Rp
                    </div>
                    <input type="number" name="price" value="{{ $product->price }}"
                           class="w-full pl-11 p-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all"
                           required>
                </div>
            </div>

            <!-- HARGA MODAL (READ-ONLY) -->
            <div class="bg-slate-50 border border-slate-100 rounded-xl p-4 flex items-center justify-between">
                <div>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">Harga Modal Saat Ini</p>
                    <p class="text-lg font-black text-slate-700">Rp {{ number_format($product->cost_price) }}</p>
                </div>
                <a href="/stocks/create" class="text-[10px] font-black text-blue-600 bg-blue-50 px-3 py-2 rounded-lg border border-blue-100 uppercase tracking-tight hover:bg-blue-100 transition-colors">
                    Update via Restock
                </a>
            </div>
            <p class="text-[10px] text-slate-400 -mt-4">Harga modal diperbarui otomatis lewat menu "Input Stok Masuk", bukan di sini — agar riwayat harga modal per batch tetap akurat.</p>

            <!-- META -->
            <div class="flex items-center justify-between gap-4 pt-4 border-t border-slate-50 text-[10px] text-slate-400 uppercase font-bold tracking-widest">
                <div class="flex items-center gap-1">
                    <i data-lucide="history" class="w-3 h-3"></i>
                    Update: {{ $product->updated_at->diffForHumans() }}
                </div>
                <div class="text-blue-600 bg-blue-50 px-2 py-0.5 rounded">
                    Mode Edit
                </div>
            </div>

            <!-- BUTTON -->
            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <a href="/products"
                    class="flex-1 text-center bg-slate-100 text-slate-600 py-3 rounded-xl font-bold hover:bg-slate-200 transition-all">
                    Batal
                </a>

                <button type="submit"
                    class="flex-[2] bg-blue-600 text-white py-3 rounded-xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-100 hover:scale-[1.02] transition-all flex items-center justify-center gap-2">
                    <i data-lucide="save" class="w-5 h-5"></i>
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
