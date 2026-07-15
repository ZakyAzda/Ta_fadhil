@extends('layouts.app')

@section('title', 'Log Inventaris')

@section('content')

<div class="max-w-7xl mx-auto">
    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 mb-10">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight italic uppercase">Iventaris Log <span class="text-blue-600">.</span></h1>
            <p class="text-slate-500 font-medium">Monitor setiap barang yang masuk ke sistem.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto">
            <!-- Filter Tanggal Modern -->
            <form action="/stocks" method="GET" class="flex items-center bg-white p-1.5 rounded-2xl border border-slate-100 shadow-sm grow lg:grow-0">
                <div class="relative">
                    <input type="date" name="search_date" value="{{ request('search_date') }}"
                           class="pl-4 pr-2 py-2 bg-transparent border-none font-bold text-slate-700 focus:ring-0 text-sm">
                </div>
                <button type="submit" class="bg-slate-900 text-white p-2.5 rounded-xl hover:bg-blue-600 transition-all shadow-lg shadow-slate-200">
                    <i data-lucide="filter" class="w-4 h-4"></i>
                </button>
                @if(request('search_date'))
                    <a href="/stocks" class="ml-1 text-slate-400 hover:text-red-500 p-2 transition-colors">
                        <i data-lucide="x-circle" class="w-5 h-5"></i>
                    </a>
                @endif
            </form>

            <a href="/stocks/create" class="bg-blue-600 text-white px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-blue-100 hover:bg-blue-700 hover:-translate-y-1 transition-all flex items-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i> Tambah Stok
            </a>
        </div>
    </div>

    <!-- TABLE AREA -->
    <div class="bg-white rounded-[32px] border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="text-left bg-slate-50/50 border-b border-slate-100">
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Waktu Input</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Informasi Produk</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Qty Masuk</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($batches as $batch)
                    <tr class="group hover:bg-slate-50/80 transition-all cursor-pointer" onclick="toggleDetail('{{ $batch->id }}')">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-white border border-slate-100 rounded-xl flex flex-col items-center justify-center shadow-sm">
                                    <span class="text-[10px] font-black text-blue-600 leading-none mb-0.5">{{ \Carbon\Carbon::parse($batch->date)->format('M') }}</span>
                                    <span class="text-sm font-black text-slate-800 leading-none">{{ \Carbon\Carbon::parse($batch->date)->format('d') }}</span>
                                </div>
                                <span class="text-xs font-bold text-slate-400 italic">{{ $batch->batch_code }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <p class="font-black text-slate-700 uppercase tracking-tight">{{ $batch->stocks->count() }} Jenis Produk</p>
                            <p class="text-[10px] font-bold text-slate-400 mt-1 uppercase">
                                {{ $batch->stocks->pluck('product.name')->take(2)->implode(', ') }}...
                            </p>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <div class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-50 text-emerald-600 rounded-xl font-black">
                                +{{ $batch->stocks->sum('qty') }} Total Unit
                            </div>
                            <p class="text-[10px] font-bold text-slate-400 mt-1.5">
                                Modal: Rp {{ number_format($batch->stocks->sum(fn($s) => $s->qty * $s->cost_price)) }}
                            </p>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <i data-lucide="chevron-down" class="w-5 h-5 ml-auto text-slate-300 transition-transform" id="icon-{{ $batch->id }}"></i>
                        </td>
                    </tr>

                    <!-- Detail Barang dalam Batch -->
                    <tr id="detail-{{ $batch->id }}" class="hidden bg-slate-50/50">
                        <td colspan="4" class="px-12 py-8">
                            <div class="bg-white rounded-3xl border border-slate-200/60 p-6 shadow-inner">
                                <div class="flex items-center gap-2 mb-6">
                                    <div class="w-1 h-4 bg-blue-600 rounded-full"></div>
                                    <h4 class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Rincian Barang Masuk</h4>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach($batch->stocks as $item)
                                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl border border-transparent hover:border-blue-100 hover:bg-blue-50/30 transition-all group">
                                        <div class="flex items-center gap-3">
                                            <div class="p-2 bg-white rounded-xl shadow-sm text-slate-400 group-hover:text-blue-500 transition-colors">
                                                <i data-lucide="package" class="w-4 h-4"></i>
                                            </div>
                                            <div>
                                                <p class="text-xs font-black text-slate-700 uppercase leading-none mb-1">{{ $item->product->name }}</p>
                                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">Kategori: {{ $item->product->category->name ?? 'Umum' }}</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-[10px] font-black text-slate-400 uppercase leading-none mb-1">Jumlah</p>
                                            <p class="text-sm font-black text-blue-600">+{{ $item->qty }}</p>
                                            <p class="text-[10px] font-bold text-slate-400 mt-0.5">Modal: Rp {{ number_format($item->cost_price) }}</p>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>

                                <div class="mt-6 pt-6 border-t border-dashed border-slate-200 flex flex-wrap justify-between items-center gap-3">
                                    <p class="text-[10px] font-bold text-slate-400 italic">Dicatat pada: {{ $batch->created_at->format('H:i') }} WIB</p>
                                    <div class="flex items-center gap-4">
                                        <div class="flex items-center gap-2 text-slate-500">
                                            <span class="text-[10px] font-black uppercase tracking-widest">Total Modal:</span>
                                            <span class="text-sm font-black">Rp {{ number_format($batch->stocks->sum(fn($s) => $s->qty * $s->cost_price)) }}</span>
                                        </div>
                                        <div class="flex items-center gap-2 text-blue-600">
                                            <span class="text-[10px] font-black uppercase tracking-widest">Total Batch:</span>
                                            <span class="text-lg font-black">{{ $batch->stocks->sum('qty') }} Unit</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-32 text-center">
                            <div class="flex flex-col items-center">
                                <div class="p-6 bg-slate-50 rounded-full text-slate-200 mb-4">
                                    <i data-lucide="inbox" class="w-12 h-12"></i>
                                </div>
                                <h3 class="font-bold text-slate-700">Tidak ada riwayat stok</h3>
                                <p class="text-sm text-slate-400">Silakan lakukan input barang masuk pertama Anda.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
    <script>
        function toggleDetail(id) {
            const detailRow = document.getElementById('detail-' + id);
            const icon = document.getElementById('icon-' + id);

            // Cek status hidden
            const isHidden = detailRow.classList.contains('hidden');

            // Tutup semua detail lain yang mungkin sedang terbuka (Opsional, agar rapi)
            document.querySelectorAll('[id^="detail-"]').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('[id^="icon-"]').forEach(el => el.classList.remove('rotate-180'));

            if (isHidden) {
                detailRow.classList.remove('hidden');
                icon.classList.add('rotate-180', 'text-blue-600');
                icon.classList.remove('text-slate-300');
            } else {
                detailRow.classList.add('hidden');
                icon.classList.remove('rotate-180', 'text-blue-600');
                icon.classList.add('text-slate-300');
            }
        }
    </script>
@endsection

<style>
    .rotate-180 {
        transform: rotate(180deg);
    }
    tr.group:active {
        background-color: rgb(239 246 255 / 0.8); /* blue-50 */
        transform: scale(0.995);
    }
</style>
