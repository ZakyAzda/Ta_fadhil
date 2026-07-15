@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden mb-6">
        <!-- Header Struk -->
        <div class="bg-blue-600 p-8 text-white flex justify-between items-center">
            <div>
                <p class="text-blue-100 text-xs font-bold uppercase tracking-widest mb-1">Nomor Invoice</p>
                <h1 class="text-2xl font-black">{{ $invoiceCode }}</h1>
                <p class="text-blue-100 text-xs mt-2 italic">{{ \Carbon\Carbon::parse($transactionInfo->date)->format('d F Y') }}</p>
            </div>
            <div class="text-right">
                <p class="text-blue-100 text-xs font-bold uppercase tracking-widest mb-1">Metode Pembayaran</p>
                <span class="bg-white/20 px-4 py-1.5 rounded-xl font-bold uppercase text-sm italic">{{ $transactionInfo->payment_method }}</span>
            </div>
        </div>

        <!-- List Item -->
        <div class="p-8">
            <div class="space-y-6">
                @foreach($transactions as $t)
                <div class="flex justify-between items-center pb-4 border-b border-slate-50 last:border-0 last:pb-0">
                    <div>
                        <h4 class="font-bold text-slate-700">{{ $t->product->name }}</h4>
                        <p class="text-xs text-slate-400">{{ $t->qty }} x Rp {{ number_format($t->price) }}</p>
                    </div>
                    <span class="font-bold text-slate-700 font-mono">Rp {{ number_format($t->total) }}</span>
                </div>
                @endforeach
            </div>

            <!-- Total Akhir -->
            <div class="mt-10 pt-6 border-t-2 border-dashed border-slate-100 flex justify-between items-center">
                <span class="font-bold text-slate-400 uppercase tracking-widest">Total Belanja</span>
                <span class="text-3xl font-black text-emerald-600 font-mono">Rp {{ number_format($totalBelanja) }}</span>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex gap-4">
        <a href="/transactions" class="flex-1 text-center bg-slate-100 text-slate-600 py-4 rounded-2xl font-bold hover:bg-slate-200 transition-all"> Kembali </a>
        <a href="/transactions/print/{{ $invoiceCode }}" class="flex-1 text-center bg-emerald-500 text-white py-4 rounded-2xl font-bold hover:bg-emerald-600 transition-all shadow-lg shadow-emerald-100"> Cetak Struk </a>
    </div>
</div>
@endsection
