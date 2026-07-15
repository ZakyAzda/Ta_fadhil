<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startDate = Carbon::now()->subDays(30);

        // 💰 Penjualan hari ini & total
        $penjualanHariIni = Transaction::whereDate('date', $today)->sum('total');
        $totalPenjualan = Transaction::sum('total');

        // 🏆 Produk terlaris (ALL TIME - card kecil tetap)
        $produkTerlaris = Transaction::select('product_id', DB::raw('SUM(qty) as total_qty'))
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->with('product')
            ->first();

        // ⚠️ Stok menipis (untuk card)
        $stokMenipis = Product::where('stock', '<', 10)->get();

        // 📊 Grafik penjualan 7 hari
        $labels = [];
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i)->toDateString();
            $total = Transaction::whereDate('date', $tanggal)->sum('total');

            $labels[] = Carbon::parse($tanggal)->format('d M');
            $data[] = $total;
        }

        // 🏆 Top 5 produk terlaris (1 BULAN)
        $topProducts = Transaction::select('product_id', DB::raw('SUM(qty) as total_qty'))
            ->where('date', '>=', $startDate)
            ->whereNotNull('product_id')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->with('product')
            ->limit(5)
            ->get();

        $topLabels = [];
        $topData = [];

        foreach ($topProducts as $item) {
            if ($item->product) {
                $topLabels[] = $item->product->name;
                $topData[] = $item->total_qty;
            }
        }

        // 📉 Produk kurang laris (1 BULAN)
        $slowMoving = Transaction::select('product_id', DB::raw('SUM(qty) as total_qty'))
            ->where('date', '>=', $startDate)
            ->groupBy('product_id')
            ->orderBy('total_qty', 'asc')
            ->with('product')
            ->limit(5)
            ->get();

        // 📦 Stok hampir habis (LIST DETAIL)
        $stokHampirHabis = Product::where('stock', '<', 20)->get();

        // 🧾 Transaksi terakhir
        $recentTransactions = Transaction::with('product')
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'penjualanHariIni',
            'totalPenjualan',
            'produkTerlaris',
            'stokMenipis',
            'labels',
            'data',
            'topLabels',
            'topData',
            'slowMoving',
            'recentTransactions',
            'stokHampirHabis'
        ));
    }
}
