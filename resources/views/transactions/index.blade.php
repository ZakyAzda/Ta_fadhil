@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')

<!-- FILTER -->
<form method="GET" class="flex flex-col md:flex-row gap-3 mb-6">
    <input type="date" name="start_date" value="{{ request('start_date') }}" class="border border-slate-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
    <input type="date" name="end_date" value="{{ request('end_date') }}" class="border border-slate-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
    <button class="bg-blue-600 text-white px-5 py-2 rounded-xl font-bold hover:bg-blue-700 transition-all">Filter</button>
    <a href="/transactions" class="bg-slate-100 text-slate-600 px-5 py-2 rounded-xl font-bold hover:bg-slate-200 transition-all text-center">Reset</a>
</form>

<!-- HEADER -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Data Transaksi</h1>
        <p class="text-sm text-slate-500">Daftar seluruh transaksi penjualan di sistem</p>
    </div>
    <a href="/transactions/create" class="flex items-center justify-center gap-2 bg-blue-600 text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-blue-100 hover:bg-blue-700 hover:scale-[1.02] transition-all">
        <i data-lucide="plus-circle" class="w-5 h-5"></i> Tambah Transaksi
    </a>
</div>

<!-- TABLE -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-slate-400 font-bold">Kode Invoice</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-slate-400 font-bold">Produk</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-slate-400 font-bold text-center">Metode</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-slate-400 font-bold text-right">Total Transaksi</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-slate-400 font-bold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($transactions as $invoice => $items)
                    @php $first = $items->first(); @endphp
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4">
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-lg text-xs font-black tracking-wider">{{ $invoice }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-slate-700">
                                {{ $items->take(2)->pluck('product.name')->implode(', ') }}
                                @if($items->count() > 2) <span class="text-slate-400 font-medium italic"> (+{{ $items->count() - 2 }} lainnya)</span> @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($first->payment_method == 'qris')
                                <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded-md text-[10px] font-bold uppercase">QRIS</span>
                            @else
                                <span class="bg-slate-100 text-slate-600 px-2 py-1 rounded-md text-[10px] font-bold uppercase">Tunai</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <span class="text-md font-black text-emerald-600">Rp {{ number_format($items->sum('total')) }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="/transactions/print/{{ $invoice }}" class="p-2 bg-emerald-100 text-emerald-700 rounded-lg hover:bg-emerald-600 hover:text-white transition-all">
                                    <i data-lucide="printer" class="w-4 h-4"></i>
                                </a>
                                <a href="/transactions/{{ $invoice }}" class="p-2 bg-slate-100 text-slate-600 rounded-lg hover:bg-blue-600 hover:text-white transition-all">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-16 text-center text-slate-400 italic">Belum ada riwayat transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
