@extends('layouts.app')

@section('content')

<!-- Header Section -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Data Kategori</h1>
        <p class="text-sm text-slate-500">Kelola kategori produk untuk pengelompokan barang yang lebih rapi.</p>
    </div>

    <a href="/categories/create" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-semibold transition-all shadow-sm shadow-blue-200">
        <i data-lucide="plus-circle" class="w-5 h-5"></i>
        Tambah Kategori
    </a>
</div>

<!-- Notifikasi Sukses -->
@if(session('success'))
<div class="mb-6 flex items-center gap-3 bg-emerald-50 border border-emerald-100 text-emerald-700 px-4 py-3 rounded-xl shadow-sm">
    <i data-lucide="check-circle" class="w-5 h-5 text-emerald-500"></i>
    <span class="text-sm font-medium">{{ session('success') }}</span>
</div>
@endif

<!-- Table Card -->
<div class="bg-white rounded-2xl shadow-sm border border-blue-50 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50/50 text-slate-400 text-xs uppercase tracking-wider border-b border-slate-100">
                    <th class="px-6 py-4 font-semibold">No</th>
                    <th class="px-6 py-4 font-semibold">Nama Kategori</th>
                    <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($categories as $c)
                <tr class="hover:bg-blue-50/30 transition-colors group">
                    <td class="px-6 py-4 text-sm text-slate-500">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm font-semibold text-slate-700 group-hover:text-blue-600 transition-colors">
                            {{ $c->name }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-center">
                            <form action="/categories/{{ $c->id }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                @csrf
                                @method('DELETE')

                                <button class="inline-flex items-center gap-1.5 text-rose-500 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-lg text-xs font-bold transition-all">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center gap-2">
                            <i data-lucide="folder-open" class="w-12 h-12 text-slate-200"></i>
                            <p class="text-slate-400 text-sm italic">Belum ada kategori yang ditambahkan.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
