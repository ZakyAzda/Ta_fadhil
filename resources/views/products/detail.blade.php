@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-sm border border-slate-100 p-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- IMAGE -->
        <div class="flex justify-center items-center bg-slate-50 rounded-xl p-6">
            @if($product->image)
                <img src="{{ asset('images/products/'.$product->image) }}" class="w-full max-h-80 object-contain">
            @else
                <div class="text-slate-400">Tidak ada gambar</div>
            @endif
        </div>

        <!-- DETAIL -->
        <div>
            <h1 class="text-2xl font-bold text-slate-800">{{ $product->name }}</h1>

            <p class="text-sm text-slate-500 mt-2">
                Kategori: <span class="font-semibold">{{ $product->category->name ?? 'Umum' }}</span>
            </p>

            <p class="text-xl font-black text-blue-600 mt-4">
                Rp {{ number_format($product->price) }}
            </p>

            <div class="grid grid-cols-2 gap-3 mt-4">
                <div class="bg-slate-50 rounded-xl p-3">
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Harga Modal</p>
                    <p class="text-sm font-black text-slate-700 mt-1">Rp {{ number_format($product->cost_price) }}</p>
                </div>
                @php $margin = $product->price - $product->cost_price; @endphp
                <div class="{{ $margin >= 0 ? 'bg-emerald-50' : 'bg-rose-50' }} rounded-xl p-3">
                    <p class="text-[10px] {{ $margin >= 0 ? 'text-emerald-500' : 'text-rose-500' }} font-bold uppercase tracking-widest">Margin / Unit</p>
                    <p class="text-sm font-black {{ $margin >= 0 ? 'text-emerald-600' : 'text-rose-600' }} mt-1">Rp {{ number_format($margin) }}</p>
                </div>
            </div>

            <p class="mt-3 text-sm text-slate-600">
                Stok: <span class="font-bold">{{ $product->stock }}</span>
            </p>

            <a href="/products"
               class="inline-block mt-6 bg-slate-100 hover:bg-slate-200 px-4 py-2 rounded-xl text-sm font-semibold">
                Kembali
            </a>
        </div>

    </div>
</div>

@endsection
