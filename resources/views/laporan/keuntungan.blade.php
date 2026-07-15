@extends('layouts.app')

@section('title', 'Laporan Keuntungan')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- HEADER & FILTER SECTION -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight italic uppercase">Arus Kas Keuangan <span class="text-blue-600">.</span></h1>
            <p class="text-slate-500 font-medium tracking-tight">
                @if(request('start_date') && request('end_date'))
                    Periode: <span class="text-slate-800 font-bold">{{ \Carbon\Carbon::parse(request('start_date'))->translatedFormat('d M Y') }} — {{ \Carbon\Carbon::parse(request('end_date'))->translatedFormat('d M Y') }}</span>
                @else
                    Ringkasan uang kotor (omset) dan uang bersih (laba) <span class="text-slate-800 font-bold">seluruh transaksi</span>
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <!-- Form Filter Rentang Tanggal -->
            <form method="GET" class="flex items-center bg-white p-1.5 rounded-2xl border border-slate-100 shadow-sm w-full md:w-auto">
                <div class="relative flex items-center px-3">
                    <i data-lucide="calendar" class="w-4 h-4 text-blue-500 mr-2"></i>
                    <input type="date" name="start_date" value="{{ request('start_date') }}"
                        class="bg-transparent border-none font-bold text-slate-700 focus:ring-0 text-sm py-2 cursor-pointer w-32">
                </div>
                <span class="text-slate-300 font-bold">—</span>
                <div class="relative flex items-center px-3">
                    <input type="date" name="end_date" value="{{ request('end_date') }}"
                        class="bg-transparent border-none font-bold text-slate-700 focus:ring-0 text-sm py-2 cursor-pointer w-32">
                </div>
                <button type="submit" class="bg-slate-900 text-white p-3 rounded-xl hover:bg-blue-600 transition-all shadow-lg shadow-slate-200">
                    <i data-lucide="filter" class="w-4 h-4"></i>
                </button>
            </form>

            <!-- Tombol Cetak -->
            <button onclick="window.print()" class="bg-white text-slate-700 border border-slate-200 px-5 py-3 rounded-2xl hover:bg-slate-50 transition-all shadow-sm flex items-center gap-2">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span class="text-xs font-black uppercase tracking-tight">Cetak</span>
            </button>
        </div>
    </div>

    <!-- STATISTICS CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <!-- Uang Kotor / Omset -->
        <div class="bg-gradient-to-br from-blue-600 to-indigo-700 p-8 rounded-[32px] shadow-xl shadow-blue-100 relative overflow-hidden group">
            <div class="absolute -right-6 -bottom-6 w-44 h-44 bg-white/10 rounded-full blur-3xl group-hover:bg-white/20 transition-all duration-700"></div>
            <div class="flex items-center gap-2 mb-4">
                <i data-lucide="wallet" class="w-4 h-4 text-blue-100"></i>
                <p class="text-xs font-black text-blue-100 uppercase tracking-[0.3em]">Uang Kotor (Omset)</p>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-blue-200 font-black text-xl uppercase italic">Rp</span>
                <h2 class="text-4xl font-black text-white tracking-tighter">{{ number_format($totalPenjualan) }}</h2>
            </div>
        </div>

        <!-- Total Modal / HPP -->
        <div class="bg-white p-8 rounded-[32px] border border-slate-100 shadow-sm relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-6 opacity-5 text-slate-900 group-hover:rotate-12 transition-transform duration-500">
                <i data-lucide="package-search" class="w-20 h-20"></i>
            </div>
            <div class="flex items-center gap-2 mb-4">
                <i data-lucide="minus-circle" class="w-4 h-4 text-rose-500"></i>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Total Modal (HPP)</p>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-slate-400 font-black text-xl uppercase italic">Rp</span>
                <h2 class="text-4xl font-black text-slate-800 tracking-tighter">{{ number_format($totalModal) }}</h2>
            </div>
        </div>

        <!-- Uang Bersih / Laba -->
        <div class="bg-gradient-to-br from-emerald-500 to-teal-600 p-8 rounded-[32px] shadow-xl shadow-emerald-100 relative overflow-hidden group">
            <div class="absolute -right-6 -bottom-6 w-44 h-44 bg-white/10 rounded-full blur-3xl group-hover:bg-white/20 transition-all duration-700"></div>
            <div class="flex items-center gap-2 mb-4">
                <i data-lucide="trending-up" class="w-4 h-4 text-emerald-100"></i>
                <p class="text-xs font-black text-emerald-100 uppercase tracking-[0.3em]">Uang Bersih (Laba)</p>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-emerald-200 font-black text-xl uppercase italic">Rp</span>
                <h2 class="text-4xl font-black text-white tracking-tighter">{{ number_format($totalKeuntungan) }}</h2>
            </div>
            @if($totalPenjualan > 0)
            <p class="text-[10px] font-black text-emerald-100 uppercase tracking-widest mt-3">
                Margin {{ number_format(($totalKeuntungan / $totalPenjualan) * 100, 1) }}%
            </p>
            @endif
        </div>
    </div>

    <!-- TABLE AREA: BREAKDOWN PER PRODUK -->
    <div class="bg-white rounded-[32px] shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-slate-900 rounded-xl text-white shadow-lg shadow-slate-200">
                    <i data-lucide="pie-chart" class="w-4 h-4"></i>
                </div>
                <h3 class="text-sm font-black text-slate-700 uppercase tracking-widest">Rincian Laba per Produk</h3>
            </div>
            <span class="text-[10px] font-black text-blue-600 bg-blue-50 px-3 py-1.5 rounded-xl border border-blue-100 uppercase">
                {{ $perProduk->count() }} Produk Terjual
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-8 py-5 text-[10px] uppercase tracking-widest text-slate-400 font-black">Produk</th>
                        <th class="px-8 py-5 text-[10px] uppercase tracking-widest text-slate-400 font-black text-center">Qty</th>
                        <th class="px-8 py-5 text-[10px] uppercase tracking-widest text-slate-400 font-black text-right">Omset</th>
                        <th class="px-8 py-5 text-[10px] uppercase tracking-widest text-slate-400 font-black text-right">Modal</th>
                        <th class="px-8 py-5 text-[10px] uppercase tracking-widest text-slate-400 font-black text-right">Laba</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($perProduk as $row)
                    <tr class="hover:bg-slate-50/80 transition-all group">
                        <td class="px-8 py-5">
                            <div class="font-black text-slate-700 uppercase italic tracking-tighter leading-none mb-1">
                                {{ $row['product']->name ?? 'Produk Dihapus' }}
                            </div>
                            <div class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">
                                {{ $row['product']->category->name ?? 'Umum' }}
                            </div>
                        </td>
                        <td class="px-8 py-5 text-center">
                            <span class="bg-white text-slate-700 px-4 py-2 rounded-xl text-xs font-black border border-slate-100 shadow-sm">
                                {{ $row['qty'] }} <span class="text-[10px] text-slate-400 ml-1 italic font-normal">Pcs</span>
                            </span>
                        </td>
                        <td class="px-8 py-5 text-right font-black text-slate-700">
                            <span class="text-[10px] text-blue-600 italic mr-0.5">Rp</span>{{ number_format($row['omset']) }}
                        </td>
                        <td class="px-8 py-5 text-right font-black text-slate-400">
                            <span class="text-[10px] text-rose-400 italic mr-0.5">Rp</span>{{ number_format($row['modal']) }}
                        </td>
                        <td class="px-8 py-5 text-right font-black {{ $row['laba'] >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                            <span class="text-[10px] italic mr-0.5">Rp</span>{{ number_format($row['laba']) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-32 text-center">
                            <div class="flex flex-col items-center">
                                <div class="p-6 bg-slate-50 rounded-full text-slate-200 mb-4">
                                    <i data-lucide="file-x" class="w-12 h-12"></i>
                                </div>
                                <h3 class="font-black text-slate-700 uppercase italic">Data Masih Kosong</h3>
                                <p class="text-xs text-slate-400 font-medium">Belum ada transaksi pada periode ini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($perProduk->count() > 0)
                <tfoot>
                    <tr class="bg-slate-900 text-white">
                        <td class="px-8 py-7 rounded-bl-[32px] font-black uppercase text-xs tracking-[0.2em]" colspan="2">Total</td>
                        <td class="px-8 py-7 text-right font-black">
                            <span class="text-[10px] text-blue-400 italic mr-1">Rp</span>{{ number_format($totalPenjualan) }}
                        </td>
                        <td class="px-8 py-7 text-right font-black">
                            <span class="text-[10px] text-rose-400 italic mr-1">Rp</span>{{ number_format($totalModal) }}
                        </td>
                        <td class="px-8 py-7 text-right rounded-br-[32px] font-black text-xl">
                            <span class="text-[10px] text-emerald-400 italic mr-1">Rp</span>{{ number_format($totalKeuntungan) }}
                        </td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

<style>
    @media print {
        nav, .flex.flex-col.md\:flex-row.md\:items-center, form, button { display: none !important; }
        body { background: white !important; padding: 0 !important; }
        .max-w-7xl { max-width: 100% !important; width: 100% !important; margin: 0 !important; padding: 0 !important; }
    }
</style>
@endsection
