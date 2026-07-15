@extends('layouts.app')

@section('title', 'Laporan Harian')

@section('content')

<div class="max-w-7xl mx-auto">
    <!-- HEADER & FILTER SECTION -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight italic uppercase">Laporan Harian <span class="text-blue-600">.</span></h1>
            <p class="text-slate-500 font-medium tracking-tight">
                Ringkasan aktivitas: <span class="text-slate-800 font-bold">{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</span>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <!-- Form Filter Tanggal -->
            <form method="GET" class="flex items-center bg-white p-1.5 rounded-2xl border border-slate-100 shadow-sm w-full md:w-auto">
                <div class="relative grow flex items-center px-3">
                    <i data-lucide="calendar" class="w-4 h-4 text-blue-500 mr-2"></i>
                    <input type="date" name="tanggal" value="{{ $tanggal }}"
                        class="bg-transparent border-none font-bold text-slate-700 focus:ring-0 text-sm py-2 cursor-pointer">
                </div>
                <button type="submit" class="bg-slate-900 text-white p-3 rounded-xl hover:bg-blue-600 transition-all shadow-lg shadow-slate-200">
                    <i data-lucide="filter" class="w-4 h-4"></i>
                </button>
            </form>

            <!-- Tombol Cetak (Sama dengan Bulanan) -->
            <button onclick="window.print()" class="bg-white text-slate-700 border border-slate-200 px-5 py-3 rounded-2xl hover:bg-slate-50 transition-all shadow-sm flex items-center gap-2">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span class="text-xs font-black uppercase tracking-tight">Cetak</span>
            </button>
        </div>
    </div>

    <!-- POIN 4: TOP PRODUCT BADGE -->
    @if($topProduct)
    <div class="mb-8 flex items-center gap-4 bg-amber-50 border border-amber-100 p-4 rounded-[24px] shadow-sm animate-in fade-in slide-in-from-top-4 duration-700">
        <div class="bg-amber-400 text-white p-3 rounded-2xl shadow-md shadow-amber-200">
            <i data-lucide="trophy" class="w-5 h-5"></i>
        </div>
        <div>
            <p class="text-[10px] font-black text-amber-600 uppercase tracking-[0.2em] mb-0.5">Produk Terlaris Hari Ini</p>
            <p class="text-sm font-black text-amber-900 uppercase italic">
                {{ $topProduct['name'] }} <span class="text-amber-500/60 mx-2">—</span> {{ $topProduct['qty'] }} Unit Terjual
            </p>
        </div>
    </div>
    @endif

    <!-- STATISTICS CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <!-- Revenue Card -->
        <div class="md:col-span-2 bg-gradient-to-br from-blue-600 to-indigo-700 p-8 rounded-[32px] shadow-xl shadow-blue-100 relative overflow-hidden group">
            <div class="absolute -right-6 -bottom-6 w-44 h-44 bg-white/10 rounded-full blur-3xl group-hover:bg-white/20 transition-all duration-700"></div>
            <p class="text-xs font-black text-blue-100 uppercase tracking-[0.3em] mb-4">Total Omzet</p>
            <div class="flex items-baseline gap-3">
                <span class="text-blue-200 font-black text-2xl uppercase italic">Rp</span>
                <h2 class="text-5xl font-black text-white tracking-tighter">{{ number_format($total) }}</h2>
            </div>
        </div>

        <!-- Volume Card -->
        <div class="bg-white p-8 rounded-[32px] border border-slate-100 shadow-sm flex flex-col justify-between relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-6 opacity-5 text-slate-900 group-hover:rotate-12 transition-transform duration-500">
                <i data-lucide="shopping-bag" class="w-20 h-20"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-8">Volume Penjualan</p>
            <div>
                <p class="text-4xl font-black text-slate-800 leading-none">{{ $transactions->sum('qty') }}</p>
                <p class="text-xs font-bold text-slate-400 uppercase mt-2 italic">Total Unit Terjual</p>
            </div>
        </div>
    </div>

    <!-- TABLE AREA -->
    <div class="bg-white rounded-[32px] shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-slate-900 rounded-xl text-white shadow-lg shadow-slate-200">
                    <i data-lucide="list" class="w-4 h-4"></i>
                </div>
                <h3 class="text-sm font-black text-slate-700 uppercase tracking-widest">Rincian Transaksi</h3>
            </div>
            <span class="text-[10px] font-black text-blue-600 bg-blue-50 px-3 py-1.5 rounded-xl border border-blue-100 uppercase">
                {{ $transactions->count() }} Transaksi Tercatat
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-8 py-5 text-[10px] uppercase tracking-widest text-slate-400 font-black">Produk & Waktu</th>
                        <th class="px-8 py-5 text-[10px] uppercase tracking-widest text-slate-400 font-black text-center">Qty</th>
                        <th class="px-8 py-5 text-[10px] uppercase tracking-widest text-slate-400 font-black text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($groupedTransactions as $invoice => $items)
                    <tr class="hover:bg-slate-50/80 transition-all group">
                        <!-- Kolom Invoice & Waktu -->
                        <td class="px-8 py-5">
                            <div class="flex flex-col gap-1">
                                <span class="text-[10px] font-black text-blue-600 bg-blue-50 px-2 py-1 rounded-lg w-fit border border-blue-100 uppercase tracking-tighter mb-1">
                                    #{{ $invoice }}
                                </span>
                                <div class="space-y-1.5">
                                    @foreach($items as $item)
                                    <div class="flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 bg-slate-300 rounded-full"></span>
                                        <span class="font-bold text-slate-700 text-sm uppercase italic tracking-tighter">
                                            {{ $item->product->name }}
                                            <span class="text-slate-400 font-normal not-italic ml-1">({{ $item->qty }}x)</span>
                                        </span>
                                    </div>
                                    @endforeach
                                </div>
                                <div class="mt-2 flex items-center gap-2 opacity-60">
                                    <i data-lucide="clock" class="w-3 h-3 text-slate-400"></i>
                                    <span class="text-[10px] text-slate-400 font-bold uppercase">
                                        {{ $items->first()->created_at->format('H:i') }} WIB
                                    </span>
                                </div>
                            </div>
                        </td>

                        <!-- Kolom Total Qty dalam 1 Invoice -->
                        <td class="px-8 py-5 text-center">
                            <span class="bg-white text-slate-700 px-4 py-2 rounded-xl text-xs font-black border border-slate-100 shadow-sm">
                                {{ $items->sum('qty') }} <span class="text-[10px] text-slate-400 ml-1 italic font-normal">Pcs</span>
                            </span>
                        </td>

                        <!-- Total Bayar per Invoice -->
                        <td class="px-8 py-5 text-right">
                            <div class="flex flex-col">
                                <span class="font-black text-slate-800">
                                    <span class="text-[10px] text-blue-600 italic mr-0.5 font-bold uppercase">Rp</span> {{ number_format($items->sum('total')) }}
                                </span>
                                <a href="{{ url('/transactions/print/'.$invoice) }}" target="_blank" class="text-[10px] text-blue-500 font-bold hover:underline mt-1 uppercase tracking-tighter">
                                    <i data-lucide="printer" class="w-2.5 h-2.5 inline mr-1"></i> Cetak Struk
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-8 py-32 text-center">
                            <div class="flex flex-col items-center">
                                <div class="p-6 bg-slate-50 rounded-full text-slate-200 mb-4">
                                    <i data-lucide="file-x" class="w-12 h-12"></i>
                                </div>
                                <h3 class="font-black text-slate-700 uppercase italic">Data Masih Kosong</h3>
                                <p class="text-xs text-slate-400 font-medium">Belum ada transaksi penjulan yang tercatat hari ini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($transactions->count() > 0)
                <tfoot>
                    <tr class="bg-slate-900 text-white">
                        <td class="px-8 py-7 rounded-bl-[32px] font-black uppercase text-xs tracking-[0.2em]">Total Pendapatan</td>
                        <td class="px-8 py-7 text-center font-black">{{ $transactions->sum('qty') }} <span class="text-[10px] text-slate-400 italic font-normal ml-1">Pcs</span></td>
                        <td class="px-8 py-7 text-right rounded-br-[32px] font-black text-xl">
                            <span class="text-[10px] text-blue-400 italic mr-1">IDR</span>{{ number_format($total) }}
                        </td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>


</div>

@endsection

<style>
    @media print {
        /* Sembunyikan Sidebar, Form Filter, dan Tombol Cetak saat diprint */
        nav, .flex.flex-col.md\:flex-row.md\:items-center, form, button, .mt-8.flex.items-center.gap-4 {
            display: none !important;
        }

        body {
            background: white !important;
            padding: 0 !important;
        }

        .max-w-7xl {
            max-width: 100% !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }
    }
</style>
