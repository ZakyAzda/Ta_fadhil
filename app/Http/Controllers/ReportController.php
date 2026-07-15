<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Product;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function harian(Request $request)
    {
        $tanggal = $request->tanggal ?? \Carbon\Carbon::today()->toDateString();

        $transactions = Transaction::with(['product.category'])
            ->whereDate('date', $tanggal)
            ->latest()
            ->get();

        $total = $transactions->sum('total');

        // Grouping berdasarkan Invoice Code
        $groupedTransactions = $transactions->groupBy('invoice_code');

        // Logika Top Product (Tetap sama)
        $topProduct = null;
        if ($transactions->count() > 0) {
            $topProducts = $transactions->groupBy('product_id')->map(function ($group) {
                return [
                    'name' => $group->first()->product->name ?? 'N/A',
                    'qty'  => $group->sum('qty'),
                ];
            })->sortByDesc('qty');
            $topProduct = $topProducts->first();
        }

        return view('laporan.harian', compact('transactions', 'tanggal', 'total', 'topProduct', 'groupedTransactions'));
    }

    public function bulanan(Request $request)
    {
        // Mengambil input bulan dan tahun secara terpisah agar sesuai dengan form di Blade
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $transactionsRaw = Transaction::with(['product.category'])
            ->whereMonth('date', $bulan)
            ->whereYear('date', $tahun)
            ->get();

        $total = $transactionsRaw->sum('total');

        // Kita kelompokkan berdasarkan produk agar tabelnya ringkas
        $transactions = $transactionsRaw->groupBy('product_id')->map(function ($group) {
            return [
                'product' => $group->first()->product,
                'qty'     => $group->sum('qty'),
                'total'   => $group->sum('total'),
            ];
        })->sortByDesc('qty'); // Urutkan dari yang paling laku

        // Ambil produk teratas untuk badge trophy
        $topProduct = $transactions->first();

        return view('laporan.bulanan', compact('transactions', 'bulan', 'tahun', 'total', 'topProduct'));
    }
}
