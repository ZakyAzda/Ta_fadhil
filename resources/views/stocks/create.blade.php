@extends('layouts.app')

@section('title', 'Restock Massal')

@section('content')

<div class="max-w-7xl mx-auto pb-24">
    <form method="POST" action="/stocks">
        @csrf

        <!-- HEADER SECTION -->
        <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
            <div class="space-y-1">
                <div class="flex items-center gap-2 text-blue-600 mb-2">
                    <div class="p-2 bg-blue-50 rounded-lg">
                        <i data-lucide="package-plus" class="w-5 h-5"></i>
                    </div>
                    <span class="text-xs font-black uppercase tracking-[0.2em]">Inventory System</span>
                </div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight">Input Stok Masuk</h1>
                <p class="text-slate-500 text-sm font-medium">Perbarui stok gudang untuk beberapa produk sekaligus secara akurat.</p>
            </div>

            <!-- CONTROLS -->
            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto bg-white p-2 rounded-2xl border border-slate-100 shadow-sm">
                <div class="relative">
                    <label class="absolute -top-2.5 left-3 px-2 bg-white text-[9px] font-black text-slate-400 uppercase">Tgl Masuk</label>
                    <input type="date" name="date" value="{{ date('Y-m-d') }}"
                           class="w-full sm:w-44 p-3 bg-slate-50 border-none rounded-xl font-bold text-slate-700 outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                </div>
                <div class="relative group min-w-[280px]">
                    <i data-lucide="search" class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-blue-500 transition-colors"></i>
                    <input type="text" id="productSearch" placeholder="Cari nama produk..."
                           class="w-full pl-11 pr-4 py-3 bg-slate-50 border-none rounded-xl outline-none focus:ring-2 focus:ring-blue-500 transition-all font-medium">
                </div>
            </div>
        </div>

        <!-- PRODUCT GRID -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4" id="productList">
            @foreach($products as $p)
            <div class="product-item group bg-white border border-slate-100 p-4 rounded-[24px] shadow-sm hover:shadow-xl hover:shadow-blue-900/5 hover:border-blue-200 transition-all duration-300"
                 data-name="{{ strtolower($p->name) }}">

                <div class="relative mb-4">
                    <div class="w-full aspect-square bg-slate-50 rounded-2xl overflow-hidden mb-3 flex items-center justify-center group-hover:bg-blue-50 transition-colors">
                         @if($p->image)
                            <img src="{{ asset('images/products/'.$p->image) }}" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-110 transition-all duration-500">
                        @else
                            <i data-lucide="box" class="w-10 h-10 text-slate-200 group-hover:text-blue-200"></i>
                        @endif
                    </div>
                    <!-- Badge Stok Saat Ini -->
                    <div class="absolute top-2 left-2 bg-white/90 backdrop-blur-md border border-slate-100 px-2 py-1 rounded-lg">
                        <p class="text-[9px] font-black text-slate-400 uppercase leading-none mb-0.5 text-center">Stok</p>
                        <p class="text-xs font-black text-slate-800 leading-none text-center">{{ $p->stock }}</p>
                    </div>
                </div>

                <div class="space-y-3">
                    <h3 class="font-bold text-slate-700 text-sm line-clamp-2 min-h-[40px] leading-snug">{{ $p->name }}</h3>

                    <div class="relative overflow-hidden rounded-xl">
                        <input type="hidden" name="products[]" value="{{ $p->id }}">
                        <input type="number" name="qty[{{ $p->id }}]" min="0" placeholder="0"
                               class="qty-input w-full p-3 bg-slate-50 border-2 border-transparent rounded-xl text-center font-black text-slate-400 focus:text-blue-600 focus:bg-white focus:border-blue-500 outline-none transition-all placeholder:text-slate-200">
                        <div class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none opacity-0 transition-opacity">
                             <i data-lucide="plus-circle" class="w-4 h-4 text-blue-500"></i>
                        </div>
                    </div>

                    <input type="number" name="cost_price[{{ $p->id }}]" min="0" value="{{ $p->cost_price }}" placeholder="Harga modal"
                           class="w-full p-2 bg-slate-50 border-2 border-transparent rounded-xl text-center text-xs font-bold text-slate-500 focus:text-blue-600 focus:bg-white focus:border-blue-500 outline-none transition-all placeholder:text-slate-200">
                </div>
            </div>
            @endforeach
        </div>

        <!-- EMPTY STATE -->
        <div id="noProduct" class="hidden py-32 text-center">
            <div class="inline-flex p-6 bg-slate-50 rounded-full mb-4">
                <i data-lucide="database-zap" class="w-12 h-12 text-slate-200"></i>
            </div>
            <h3 class="text-slate-800 font-bold">Produk Tidak Ditemukan</h3>
            <p class="text-slate-400 text-sm">Coba cari dengan kata kunci lain.</p>
        </div>

        <!-- FLOATING ACTION BAR -->
        <div class="fixed bottom-8 left-0 right-0 z-50 px-6 flex justify-center">
            <div class="bg-slate-900/90 backdrop-blur-xl p-2 rounded-[28px] shadow-2xl shadow-blue-900/20 border border-white/10 w-full max-w-lg flex items-center justify-between gap-4">
                <div class="pl-6">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">Item Terisi</p>
                    <p id="filledCount" class="text-xl font-black text-white leading-none">0 <span class="text-[10px] text-blue-400">Produk</span></p>
                </div>
                <button type="submit" class="bg-blue-600 text-white px-8 py-4 rounded-[22px] font-black text-xs uppercase tracking-widest hover:bg-blue-500 hover:scale-[1.02] active:scale-95 transition-all flex items-center gap-3">
                    <i data-lucide="send-horizontal" class="w-4 h-4"></i>
                    Simpan Stok
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    const searchInput = document.getElementById('productSearch');
    const productItems = document.querySelectorAll('.product-item');
    const noProduct = document.getElementById('noProduct');
    const filledCountLabel = document.getElementById('filledCount');

    // Search Logic
    searchInput.addEventListener('input', function() {
        let filter = this.value.toLowerCase();
        let hasVisible = false;

        productItems.forEach(item => {
            let name = item.getAttribute('data-name');
            if(name.includes(filter)) {
                item.style.display = 'block';
                hasVisible = true;
            } else {
                item.style.display = 'none';
            }
        });
        noProduct.style.display = hasVisible ? 'none' : 'block';
    });

    // Indicator Logic
    document.addEventListener('input', function(e) {
        if(e.target.classList.contains('qty-input')) {
            const allInputs = document.querySelectorAll('.qty-input');
            let count = 0;
            allInputs.forEach(input => {
                if(parseInt(input.value) > 0) {
                    count++;
                    input.closest('.product-item').classList.add('border-blue-500', 'bg-blue-50/30');
                } else {
                    input.closest('.product-item').classList.remove('border-blue-500', 'bg-blue-50/30');
                }
            });
            filledCountLabel.innerHTML = `${count} <span class="text-[10px] text-blue-400">Produk</span>`;
        }
    });
</script>
@endsection
