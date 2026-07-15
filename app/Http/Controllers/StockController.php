<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Stock;
use App\Models\StockBatch;

class StockController extends Controller
{

    public function index(Request $request)
    {
        $query = StockBatch::with('stocks.product');

        if ($request->has('search_date') && $request->search_date != null) {
            $query->whereDate('date', $request->search_date);
        }

        $batches = $query->latest()->get(); // variabelnya jadi $batches
        return view('stocks.index', compact('batches'));
    }

    public function create()
    {
        $products = Product::all();
        return view('stocks.create', compact('products'));
    }

    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'products' => 'required|array',
            'qty' => 'required|array',
            'date' => 'required|date'
        ]);

        // 2. BUAT BATCH BARU TERLEBIH DAHULU (PENTING!)
        // Ini agar data memiliki "Rumah" untuk dikelompokkan
        $batch = StockBatch::create([
            'date' => $request->date,
            'batch_code' => 'STK-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)))
        ]);

        foreach ($request->products as $productId) {
            $jumlahMasuk = $request->qty[$productId];
            $hargaModal = $request->cost_price[$productId] ?? 0;

            if ($jumlahMasuk > 0) {
                // 3. Simpan detail stok dan HUBUNGKAN ke batch_id
                Stock::create([
                    'stock_batch_id' => $batch->id, // Hubungkan dengan ID batch yang baru dibuat
                    'product_id' => $productId,
                    'qty' => $jumlahMasuk,
                    'cost_price' => $hargaModal,
                    'date' => $request->date
                ]);

                // 4. Update stok di tabel produk
                $product = Product::find($productId);
                if ($product) {
                    $product->stock += $jumlahMasuk;
                    if ($hargaModal > 0) {
                        $product->cost_price = $hargaModal;
                    }
                    $product->save();
                }
            }
        }

        return redirect('/stocks')->with('success', 'Batch stok berhasil disimpan!');
    }

}
