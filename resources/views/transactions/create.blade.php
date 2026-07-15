@extends('layouts.app')

@section('title', 'Tambah Transaksi')

@section('content')

<div class="max-w-7xl mx-auto">

    <!-- HEADER -->
    <div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-slate-400 mb-2 text-xs font-bold uppercase tracking-widest">
                <a href="/transactions" class="hover:text-blue-600">Transaksi</a>
                <i data-lucide="chevron-right" class="w-3 h-3"></i>
                <span class="text-slate-800">Kasir Modern</span>
            </div>
            <h1 class="text-2xl font-bold text-slate-800">Kasir Penjualan</h1>
            <p class="text-sm text-slate-500">Pilih produk dan atur jumlah pembelian</p>
        </div>

        <!-- SEARCH BAR -->
        <div class="relative w-full md:w-80">
            <i data-lucide="search" class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" id="productSearch" placeholder="Cari nama produk..."
                   class="w-full pl-11 pr-4 py-3 bg-white border border-slate-200 rounded-2xl shadow-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all">
        </div>
    </div>

    <!-- FORM -->
    <form method="POST" action="/transactions" id="transactionForm">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- LIST PRODUK -->
            <div class="lg:col-span-8">
                <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4" id="productList">

                    @foreach($products as $p)
                    <div class="product-card transition-all" data-name="{{ strtolower($p->name) }}">
                        <label class="cursor-pointer group">
                            <input type="checkbox" name="products[]" value="{{ $p->id }}" class="peer hidden product-checkbox">

                            <div class="bg-white border-2 border-slate-100 rounded-2xl p-3 h-full shadow-sm group-hover:border-blue-200 transition-all peer-checked:border-blue-500 peer-checked:ring-4 peer-checked:ring-blue-50/50 relative overflow-hidden">

                                <!-- Badge Terpilih -->
                                <div class="absolute top-2 right-2 hidden peer-checked:block">
                                    <span class="bg-blue-500 text-white p-1 rounded-full">
                                        <i data-lucide="check" class="w-3 h-3"></i>
                                    </span>
                                </div>

                                <!-- FOTO -->
                                <div class="w-full h-24 bg-slate-50 rounded-xl overflow-hidden mb-3 flex items-center justify-center">
                                    @if($p->image)
                                        <img src="{{ asset('images/products/'.$p->image) }}" class="w-full h-full object-cover">
                                    @else
                                        <i data-lucide="image" class="w-8 h-8 text-slate-200"></i>
                                    @endif
                                </div>

                                <!-- INFO -->
                                <h3 class="font-bold text-slate-700 text-sm leading-tight mb-1 h-10 line-clamp-2">{{ $p->name }}</h3>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter mb-2">Stok: {{ $p->stock }}</p>
                                <p class="text-sm font-black text-blue-600 mb-3">
                                    Rp {{ number_format($p->price) }}
                                </p>

                                <!-- QTY INPUT -->
                                <input type="number" name="qty[{{ $p->id }}]" min="0" max="{{ $p->stock }}" placeholder="0"
                                       class="qty-input w-full p-2 bg-slate-50 border border-slate-100 rounded-xl text-center font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all">
                            </div>
                        </label>
                    </div>
                    @endforeach

                </div>

                <!-- Not Found State -->
                <div id="noProduct" class="hidden py-20 text-center">
                    <i data-lucide="package-search" class="w-12 h-12 mx-auto text-slate-300 mb-4"></i>
                    <p class="text-slate-500 font-medium">Produk tidak ditemukan...</p>
                </div>
            </div>

            <!-- SIDEBAR -->
            <div class="lg:col-span-4">
                <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm sticky top-6">
                    <h2 class="text-sm font-bold text-slate-800 mb-6 flex items-center gap-2 italic uppercase tracking-widest">
                        <i data-lucide="shopping-cart" class="w-4 h-4 text-blue-600"></i> Ringkasan
                    </h2>

                    <div class="space-y-4 mb-6">
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Tanggal Transaksi</label>
                            <input type="date" name="date" value="{{ date('Y-m-d') }}"
                                   class="w-full p-3 bg-slate-50 border-none rounded-2xl mt-1 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <!-- TOTAL DISPLAY -->
                    <div class="bg-slate-900 rounded-2xl p-5 mb-6 shadow-xl shadow-slate-200">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Bayar</span>
                        <h3 id="grandTotal" class="text-3xl font-black text-white mt-1 font-mono">Rp 0</h3>
                    </div>

                    <div class="flex flex-col gap-3">
                        <button type="button" onclick="showPaymentModal()" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-black hover:bg-blue-700 hover:scale-[1.02] transition-all shadow-lg shadow-blue-200 uppercase tracking-widest text-sm">
                            Proses Pembayaran
                        </button>
                        <a href="/transactions" class="block text-center bg-white border border-slate-100 py-4 rounded-2xl font-bold text-slate-400 hover:text-red-500 transition-all text-sm uppercase tracking-widest">Batal</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL QRIS (Metode Pembayaran) -->
        <div id="paymentModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-md z-50 hidden flex items-center justify-center p-4">
            <div class="bg-white rounded-[40px] max-w-sm w-full p-8 shadow-2xl scale-95 transition-all">
                <div class="text-center">
                    <div class="w-16 h-1 w-12 bg-slate-100 mx-auto mb-6 rounded-full"></div>
                    <h3 class="text-xl font-black text-slate-800 mb-1">Metode Pembayaran</h3>
                    <p class="text-sm text-slate-400 mb-8 font-medium">Selesaikan transaksi sekarang</p>

                    <!-- QRIS Image -->
                    <div class="bg-white border-2 border-slate-50 p-4 rounded-[32px] mb-6 inline-block shadow-sm">
                        <img src="{{ asset('images/qris-dana.jpeg') }}" alt="QRIS" class="w-44 h-44 mx-auto object-contain">
                    </div>

                    <div class="mb-8">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Tagihan</span>
                        <h2 id="modalTotal" class="text-3xl font-black text-blue-600 font-mono mt-1">Rp 0</h2>
                    </div>

                    <div class="space-y-3">
                        <input type="hidden" name="payment_method" id="paymentMethodInput" value="tunai">
                        <button type="submit" onclick="setMethod('qris')" class="w-full bg-emerald-500 text-white py-4 rounded-2xl font-black hover:bg-emerald-600 transition-all uppercase tracking-widest text-xs">
                            Selesaikan Via QRIS
                        </button>
                        <button type="submit" onclick="setMethod('tunai')" class="w-full bg-slate-900 text-white py-4 rounded-2xl font-black hover:bg-slate-800 transition-all uppercase tracking-widest text-xs">
                            Bayar Tunai / Cash
                        </button>
                        <button type="button" onclick="closeModal()" class="w-full text-slate-400 font-bold py-2 hover:text-slate-600 transition-all text-xs uppercase tracking-widest">Kembali</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    // 1. Fungsi Search Produk Real-time
    const searchInput = document.getElementById('productSearch');
    const productCards = document.querySelectorAll('.product-card');
    const noProduct = document.getElementById('noProduct');

    searchInput.addEventListener('input', function() {
        let filter = this.value.toLowerCase();
        let hasVisible = false;

        productCards.forEach(card => {
            let name = card.getAttribute('data-name');
            if(name.includes(filter)) {
                card.style.display = 'block';
                hasVisible = true;
            } else {
                card.style.display = 'none';
            }
        });

        noProduct.style.display = hasVisible ? 'none' : 'block';
    });

    // 2. Fungsi Hitung Total & Auto Checkbox
    function calculateTotal() {
        let total = 0;
        const qtyInputs = document.querySelectorAll('.qty-input');

        qtyInputs.forEach(input => {
            const card = input.closest('label');
            const checkbox = card.querySelector('.product-checkbox');
            const priceText = card.querySelector('.text-blue-600').innerText;
            const price = parseInt(priceText.replace(/[^0-9]/g, ''));
            const qty = parseInt(input.value) || 0;

            // Auto-check checkbox jika qty > 0
            if (qty > 0) {
                checkbox.checked = true;
                total += price * qty;
            } else {
                checkbox.checked = false;
            }
        });

        const formatted = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(total);

        document.getElementById('grandTotal').innerText = formatted;
        document.getElementById('modalTotal').innerText = formatted;
    }

    document.addEventListener('input', function(e) {
        if(e.target.classList.contains('qty-input') || e.target.classList.contains('product-checkbox')) {
            calculateTotal();
        }
    });

    // 3. Modal Logic
    function showPaymentModal() {
        const total = document.getElementById('grandTotal').innerText;
        if(total === 'Rp 0') return alert('Eitss! Pilih produk dan masukkan jumlahnya dulu ya.');

        const modal = document.getElementById('paymentModal');
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.firstElementChild.classList.remove('scale-95');
        }, 10);
    }

    function closeModal() {
        const modal = document.getElementById('paymentModal');
        modal.firstElementChild.classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 200);
    }

    function setMethod(method) {
        document.getElementById('paymentMethodInput').value = method;
    }
</script>

@endsection
