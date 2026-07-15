@extends('layouts.app')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-blue-50 flex items-center gap-4 transition-transform hover:scale-[1.02]">
        <div class="p-3 bg-blue-600 rounded-xl text-white">
            <i data-lucide="circle-dollar-sign" class="w-8 h-8"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-slate-500">Penjualan Hari Ini</p>
            <h3 class="text-xl font-bold text-blue-600">Rp {{ number_format($penjualanHariIni) }}</h3>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-blue-50 flex items-center gap-4 transition-transform hover:scale-[1.02]">
        <div class="p-3 bg-blue-100 rounded-xl text-blue-600">
            <i data-lucide="trending-up" class="w-8 h-8"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-slate-500">Total Omzet</p>
            <h3 class="text-xl font-bold text-slate-800">Rp {{ number_format($totalPenjualan) }}</h3>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-blue-50 flex items-center gap-4 transition-transform hover:scale-[1.02]">
        <div class="p-3 bg-blue-50 rounded-xl text-blue-500">
            <i data-lucide="trophy" class="w-8 h-8"></i>
        </div>
        <div class="overflow-hidden">
            <p class="text-sm font-medium text-slate-500">Produk Terlaris</p>
            <h3 class="text-lg font-bold text-slate-800 truncate">{{ $produkTerlaris->product->name ?? '-' }}</h3>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-blue-50 flex items-center gap-4 transition-transform hover:scale-[1.02]">
        <div class="p-3 bg-rose-50 rounded-xl text-rose-600">
            <i data-lucide="alert-triangle" class="w-8 h-8"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-slate-500">Stok Menipis</p>
            <h3 class="text-xl font-bold text-rose-600">
                {{ $stokMenipis->count() }}
                <span class="text-sm font-normal text-slate-400">Barang</span>
            </h3>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-blue-50">
        <h2 class="text-lg font-bold text-slate-700 mb-6 flex items-center gap-2">
            <i data-lucide="line-chart" class="w-5 h-5 text-blue-500"></i> Tren Penjualan (7 Hari)
        </h2>
        <div class="h-[300px]">
            <canvas id="chartPenjualan"></canvas>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-blue-50">
        <h2 class="text-lg font-bold text-slate-700 mb-6 flex items-center gap-2">
            <i data-lucide="bar-chart-big" class="w-5 h-5 text-blue-500"></i> Top 5 Produk Terlaris (30 Hari)
        </h2>
        <div class="h-[300px]">
            <canvas id="chartProduk"></canvas>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Transaksi -->
    <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-blue-50">
        <h2 class="text-lg font-bold text-slate-700 mb-6 flex items-center gap-2">
            <i data-lucide="history" class="w-5 h-5 text-blue-500"></i> Transaksi Terakhir
        </h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-slate-400 text-xs uppercase border-b border-slate-50">
                        <th class="px-2 py-3">Nama Barang</th>
                        <th class="px-2 py-3">Qty</th>
                        <th class="px-2 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($recentTransactions as $tr)
                    <tr class="hover:bg-blue-50/50 transition-colors">
                        <td class="px-2 py-4 text-sm font-medium text-slate-700">{{ $tr->product->name }}</td>
                        <td class="px-2 py-4 text-sm text-slate-500">{{ $tr->qty }}</td>
                        <td class="px-2 py-4 text-sm font-bold text-blue-600 text-right">
                            Rp {{ number_format($tr->total) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Kurang Laris -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-blue-50">
        <h2 class="text-lg font-bold text-slate-700 mb-6 flex items-center gap-2">
            <i data-lucide="trending-down" class="w-5 h-5 text-slate-400"></i> Kurang Laris (30 Hari)
        </h2>
        <div class="space-y-4">
            @foreach($slowMoving as $sm)
            <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-100">
                <span class="text-sm text-slate-600 italic truncate pr-2">{{ $sm->product->name }}</span>
                <span class="text-xs text-slate-400 font-bold">{{ $sm->total_qty }} terjual</span>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Stok Hampir Habis -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-blue-50">
        <h2 class="text-lg font-bold text-rose-600 mb-6 flex items-center gap-2">
            <i data-lucide="package-x" class="w-5 h-5"></i> Stok Hampir Habis
        </h2>

        <div class="space-y-3">
            @forelse($stokHampirHabis as $item)
            <div class="flex justify-between items-center p-3 bg-rose-50 rounded-xl border border-rose-100">
                <span class="text-sm text-slate-700 truncate">{{ $item->name }}</span>
                <span class="text-xs font-bold text-rose-600">{{ $item->stock }} tersisa</span>
            </div>
            @empty
            <p class="text-sm text-slate-400 italic">Semua stok aman 👍</p>
            @endforelse
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Grafik Line
    const ctx1 = document.getElementById('chartPenjualan');
    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: @json($labels),
            datasets: [{
                data: @json($data),
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37,99,235,0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: { maintainAspectRatio: false }
    });

    // Grafik Bar
    const ctx2 = document.getElementById('chartProduk');
    new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: @json($topLabels),
            datasets: [{
                data: @json($topData),
                backgroundColor: '#3b82f6',
                borderRadius: 8
            }]
        },
        options: { maintainAspectRatio: false }
    });

    // Popup Notifikasi Stok
    document.addEventListener("DOMContentLoaded", function () {

        let stokMenipis = @json($stokHampirHabis);

        if (stokMenipis.length > 0) {
            let listProduk = stokMenipis
                .map(item => `• ${item.name} (${item.stock} tersisa)`)
                .join('<br>');

            Swal.fire({
                title: '⚠️ Stok Menipis!',
                html: `<div style="text-align:left">${listProduk}</div>`,
                icon: 'warning',
                confirmButtonColor: '#2563eb',
                confirmButtonText: 'Mengerti'
            });
        }

    });
</script>
@endsection
