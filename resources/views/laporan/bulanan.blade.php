@extends('layouts.app')

@section('title', 'Laporan Bulanan')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight italic uppercase">Laporan Bulanan <span class="text-blue-600">.</span></h1>
            <p class="text-slate-500 font-medium tracking-tight">
                Periode: <span class="text-slate-800 font-bold">{{ \Carbon\Carbon::create()->month((int)$bulan)->translatedFormat('F') }} {{ $tahun }}</span>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <form method="GET" class="flex items-center bg-white p-1.5 rounded-2xl border border-slate-100 shadow-sm">
                <div class="flex items-center px-3">
                    <i data-lucide="calendar" class="w-4 h-4 text-blue-500 mr-2"></i>
                    <select name="bulan" class="bg-transparent border-none font-bold text-slate-700 focus:ring-0 text-sm cursor-pointer">
                        @foreach(range(1, 12) as $m)
                            <option value="{{ $m }}" {{ (int)$bulan == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month((int)$m)->translatedFormat('F') }}
                            </option>
                        @endforeach
                    </select>
                    <input type="number" name="tahun" value="{{ $tahun }}" class="w-20 bg-transparent border-none font-bold text-slate-700 focus:ring-0 text-sm">
                </div>
                <button type="submit" class="bg-slate-900 text-white p-3 rounded-xl hover:bg-blue-600 transition-all shadow-lg">
                    <i data-lucide="filter" class="w-4 h-4"></i>
                </button>
            </form>

            <button onclick="window.print()" class="bg-white text-slate-700 border border-slate-200 px-5 py-3 rounded-2xl hover:bg-slate-50 transition-all shadow-sm flex items-center gap-2">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span class="text-xs font-black uppercase tracking-tight">Cetak</span>
            </button>
        </div>
    </div>

    <!-- Top Product Trophy Badge -->
    @if($topProduct)
    <div class="mb-8 flex items-center gap-4 bg-amber-50 border border-amber-100 p-4 rounded-[24px] shadow-sm">
        <div class="bg-amber-400 text-white p-3 rounded-2xl shadow-md">
            <i data-lucide="trophy" class="w-5 h-5"></i>
        </div>
        <div>
            <p class="text-[10px] font-black text-amber-600 uppercase tracking-[0.2em] mb-0.5">MVP Produk Bulan Ini</p>
            <p class="text-sm font-black text-amber-900 uppercase italic">
                {{ $topProduct['product']->name }} <span class="text-amber-500/60 mx-2">—</span> {{ $topProduct['qty'] }} Unit Terjual
            </p>
        </div>
    </div>
    @endif

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="md:col-span-2 bg-gradient-to-br from-indigo-600 to-blue-700 p-8 rounded-[32px] shadow-xl shadow-blue-100 relative overflow-hidden">
            <p class="text-xs font-black text-blue-100 uppercase tracking-[0.3em] mb-4">Omzet Bulanan</p>
            <div class="flex items-baseline gap-3">
                <span class="text-blue-200 font-black text-2xl uppercase italic">Rp</span>
                <h2 class="text-5xl font-black text-white tracking-tighter">{{ number_format($total) }}</h2>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[32px] border border-slate-100 shadow-sm flex flex-col justify-between">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-8">Total Volume</p>
            <div>
                <p class="text-4xl font-black text-slate-800 leading-none">{{ $transactions->sum('qty') }}</p>
                <p class="text-xs font-bold text-slate-400 uppercase mt-2 italic">Unit Keluar</p>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-[32px] shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
            <h3 class="text-sm font-black text-slate-700 uppercase tracking-widest">Peringkat Penjualan</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-8 py-5 text-[10px] uppercase tracking-widest text-slate-400 font-black text-center w-16">Rank</th>
                        <th class="px-8 py-5 text-[10px] uppercase tracking-widest text-slate-400 font-black">Produk</th>
                        <th class="px-8 py-5 text-[10px] uppercase tracking-widest text-slate-400 font-black text-center">Qty</th>
                        <th class="px-8 py-5 text-[10px] uppercase tracking-widest text-slate-400 font-black text-right">Kontribusi Omzet</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($transactions as $index => $t)
                    <tr class="hover:bg-slate-50/80 transition-all group">
                        <td class="px-8 py-5 text-center">
                            @if($loop->first)
                                <span class="bg-amber-100 text-amber-600 w-8 h-8 rounded-full flex items-center justify-center font-black text-xs mx-auto">1</span>
                            @else
                                <span class="text-slate-400 font-bold text-xs">{{ $loop->iteration }}</span>
                            @endif
                        </td>
                        <td class="px-8 py-5">
                            <div class="font-black text-slate-700 uppercase italic tracking-tighter leading-none mb-1">
                                {{ $t['product']->name }}
                            </div>
                            <div class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">
                                {{ $t['product']->category->name ?? 'Umum' }}
                            </div>
                        </td>
                        <td class="px-8 py-5 text-center">
                            <span class="font-black text-slate-700">{{ $t['qty'] }} <span class="text-[10px] text-slate-400 font-normal ml-1">Pcs</span></span>
                        </td>
                        <td class="px-8 py-5 text-right font-black text-slate-800">
                            <span class="text-[10px] text-blue-600 italic mr-0.5">Rp</span> {{ number_format($t['total']) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-32 text-center text-slate-400 italic">Data tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    @media print {
        nav, form, button, .mt-6 { display: none !important; }
        body { background: white !important; padding: 0 !important; }
        .max-w-7xl { max-width: 100% !important; width: 100% !important; margin: 0 !important; }
        .rounded-\[32px\] { border-radius: 0 !important; border: none !important; }
        .shadow-sm, .shadow-xl { shadow: none !important; }
    }
</style>
@endsection
