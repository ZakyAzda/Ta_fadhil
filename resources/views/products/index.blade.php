@extends('layouts.app')

@section('title', 'Manajemen Data Barang')

@section('content')

<!-- Header Section -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Master Data Barang</h1>
        <p class="text-sm text-slate-500">Kelola informasi produk, harga, dan pantau ketersediaan stok.</p>
    </div>

    <a href="/products/create"
       class="flex items-center justify-center gap-2 bg-blue-600 text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-blue-100 hover:bg-blue-700 hover:scale-[1.02] transition-all duration-300 text-sm">
        <i data-lucide="plus" class="w-5 h-5"></i>
        Tambah Barang Baru
    </a>
</div>

<!-- Search Bar -->
<div class="mb-6">
    <form method="GET" action="/products" class="relative max-w-md">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama barang..."
            class="w-full pl-10 pr-4 py-3 rounded-xl border border-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm shadow-sm"
        >

        <div class="absolute left-3 top-3.5 text-slate-400">
            <i data-lucide="search" class="w-5 h-5"></i>
        </div>

    </form>
</div>

@if(request('search'))
<div class="mb-4 text-sm text-slate-500">
    Hasil pencarian untuk:
    <span class="font-semibold text-blue-600">
        "{{ request('search') }}"
    </span>
</div>
@endif

<!-- Table Card -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-slate-400 font-bold">No</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-slate-400 font-bold">Informasi Produk</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-slate-400 font-bold">Kategori</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-slate-400 font-bold">Harga Modal</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-slate-400 font-bold">Harga Jual</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-slate-400 font-bold">Margin</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-slate-400 font-bold">Status Stok</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-slate-400 font-bold text-center">Opsi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($products as $p)
                <tr class="hover:bg-blue-50/30 transition-colors group">
                    <td class="px-6 py-4 text-sm text-slate-400 font-medium">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-700 group-hover:text-blue-600 transition-colors">{{ $p->name }}</div>
                        <div class="text-[10px] text-slate-400 font-mono tracking-tighter">SKU-{{ str_pad($p->id, 5, '0', STR_PAD_LEFT) }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center bg-blue-50 text-blue-600 px-3 py-1 rounded-lg text-[10px] font-bold border border-blue-100 uppercase tracking-tight">
                            {{ $p->category->name ?? 'Umum' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm font-bold text-slate-400">
                        <span class="text-xs font-normal text-slate-400 mr-0.5">Rp</span>{{ number_format($p->cost_price, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 text-sm font-black text-slate-700">
                        <span class="text-xs font-normal text-slate-400 mr-0.5">Rp</span>{{ number_format($p->price, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4">
                        @php $margin = $p->price - $p->cost_price; @endphp
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-[10px] font-bold border uppercase tracking-tight {{ $margin >= 0 ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-rose-50 text-rose-600 border-rose-100' }}">
                            <span class="font-normal">Rp</span>{{ number_format($margin, 0, ',', '.') }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($p->stock <= 5)
                            <div class="inline-flex items-center gap-1.5 bg-rose-50 text-rose-600 px-3 py-1 rounded-lg border border-rose-100">
                                <span class="relative flex h-2 w-2">
                                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                                  <span class="relative inline-flex rounded-full h-2 w-2 bg-rose-600"></span>
                                </span>
                                <span class="font-bold text-sm">{{ $p->stock }}</span>
                                <span class="text-[9px] font-bold uppercase tracking-tighter">Kritis</span>
                            </div>
                        @else
                            <div class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-600 px-3 py-1 rounded-lg border border-emerald-100">
                                <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                                <span class="font-bold text-sm">{{ $p->stock }}</span>
                                <span class="text-[9px] font-bold uppercase tracking-tighter italic">Aman</span>
                            </div>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-center items-center gap-1">
                            <!-- Tombol Edit -->
                            <a href="/products/{{ $p->id }}/edit"
                               class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all"
                               title="Edit Produk">
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </a>

                            <a href="/products/{{ $p->id }}/detail"
                                class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all"
                                title="Detail Produk">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </a>

                            <!-- Tombol Hapus -->
                            <form action="/products/{{ $p->id }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all"
                                        onclick="return confirm('Hapus produk ini secara permanen?')"
                                        title="Hapus Produk">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center justify-center text-slate-300">
                            <i data-lucide="package-search" class="w-12 h-12 mb-3 opacity-20"></i>
                            <p class="text-sm font-medium">Belum ada produk yang terdaftar dalam sistem.</p>
                            <a href="/products/create" class="mt-4 text-blue-600 text-xs font-bold hover:underline italic">Mulai tambah produk pertama &rarr;</a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
