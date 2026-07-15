<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Product;
use Carbon\Carbon;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with('product');

        // FILTER TANGGAL (tetap kamu)
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        if ($request->start_date && !$request->end_date) {
            $query->whereDate('date', $request->start_date);
        }

        // 🔥 GROUP PER INVOICE (STRUK)
        $transactions = $query
            ->orderBy('date', 'desc')
            ->get()
            ->groupBy('invoice_code');

        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $products = Product::all();
        return view('transactions.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'products' => 'required|array',
            'date' => 'required',
            'payment_method' => 'required'
        ]);

        // 1 TRANSAKSI = 1 INVOICE
        $invoiceCode = 'INV-' . date('YmdHis') . '-' . rand(100, 999);

        foreach ($request->products as $productId) {

            $qty = $request->qty[$productId] ?? 0;
            if ($qty <= 0) continue;

            $product = Product::findOrFail($productId);

            if ($product->stock < $qty) continue;

            $total = $product->price * $qty;

            Transaction::create([
            'invoice_code' => $invoiceCode,
            'payment_method' => $request->payment_method,
            'product_id' => $productId,
            'qty' => $qty,
            'price' => $product->price,
            'cost_price' => $product->cost_price,
            'total' => $total,
            'date' => $request->date
            ]);

            $product->stock -= $qty;
            $product->save();
        }

        return redirect('/transactions')->with('success', 'Transaksi berhasil disimpan');
    }

    public function laporanHarian(Request $request)
    {
        $tanggal = $request->tanggal ?? Carbon::today()->toDateString();

        $transactions = Transaction::whereDate('date', $tanggal)->get();

        $total = $transactions->sum('total');

        return view('laporan.harian', compact('transactions', 'total', 'tanggal'));
    }

    public function laporanBulanan(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $transactions = Transaction::whereMonth('date', $bulan)
            ->whereYear('date', $tahun)
            ->get();

        $total = $transactions->sum('total');

        return view('laporan.bulanan', compact('transactions', 'total', 'bulan', 'tahun'));
    }

    public function laporanKeuntungan(Request $request)
    {
        $query = Transaction::with('product');

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        $transactions = $query->get();

        $totalPenjualan = $transactions->sum('total');
        $totalModal = $transactions->sum(fn($t) => $t->qty * $t->cost_price);
        $totalKeuntungan = $totalPenjualan - $totalModal;

        $perProduk = $transactions->groupBy('product_id')->map(function ($items) {
            $omset = $items->sum('total');
            $modal = $items->sum(fn($t) => $t->qty * $t->cost_price);

            return [
                'product' => $items->first()->product,
                'qty' => $items->sum('qty'),
                'omset' => $omset,
                'modal' => $modal,
                'laba' => $omset - $modal,
            ];
        })->sortByDesc('laba')->values();

        return view('laporan.keuntungan', compact('totalPenjualan', 'totalModal', 'totalKeuntungan', 'perProduk'));
    }

    public function show($invoiceCode)
    {
        // Menggunakan with('product') sudah benar agar tidak N+1 query
        $transactions = Transaction::with('product')
                        ->where('invoice_code', $invoiceCode)
                        ->get();

        if ($transactions->isEmpty()) {
            return redirect()->back()->with('error', 'Transaksi tidak ditemukan');
        }

        $totalBelanja = $transactions->sum('total');

        // Kita ambil instance pertama untuk mendapatkan info global seperti tanggal & metode bayar
        $transactionInfo = $transactions->first();

        return view('transactions.detail', compact('transactions', 'totalBelanja', 'invoiceCode', 'transactionInfo'));
    }

    public function print($invoiceCode)
    {
        $transactions = Transaction::with('product')
                        ->where('invoice_code', $invoiceCode)
                        ->get();

        if ($transactions->isEmpty()) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }

        $totalBelanja = $transactions->sum('total');
        $transactionInfo = $transactions->first();

        return view('transactions.print', compact('transactions', 'totalBelanja', 'invoiceCode', 'transactionInfo'));
    }
}
