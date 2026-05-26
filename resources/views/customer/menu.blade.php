@extends('layouts.app')

@section('title', $stall->name . ' - Specialties')

@section('content')
<div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 border-b border-orange-100 pb-8 mb-8">
    <div class="flex items-center gap-5">
        <div class="bg-orange-50 text-orange-600 p-4 rounded-3xl text-3xl shadow-sm border border-orange-100 flex items-center justify-center">
            🍜
        </div>
        <div>
            <div class="flex items-center gap-3 flex-wrap">
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">{{ $stall->name }}</h1>
                <span class="bg-emerald-50 text-emerald-700 text-[10px] font-black border border-emerald-200 px-3 py-1 rounded-full uppercase tracking-wider">OPEN</span>
            </div>
            <p class="text-sm text-orange-600 font-extrabold mt-1">Stall Master: Chef {{ $stall->owner }}</p>
            <p class="text-xs text-slate-400 mt-1 italic">"{{ $stall->tagline }}"</p>
        </div>
    </div>
    <a href="{{ route('customer.stalls') }}" class="text-xs font-black text-slate-500 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 px-5 py-3 rounded-2xl transition uppercase tracking-wider flex items-center gap-1.5 border border-slate-200/50">
        <ion-icon name="arrow-back-outline"></ion-icon>
        Back to Food Stalls
    </a>
</div>

<h2 class="text-xl font-extrabold text-slate-900 mb-6 flex items-center gap-2">
    <span class="w-2.5 h-6 bg-orange-500 rounded-full"></span>
    Dishes & Specialties Menu
</h2>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    @foreach($menuItems as $item)
        <div class="bg-white border border-slate-100 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl hover:border-orange-200 hover:-translate-y-0.5 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="h-52 bg-slate-100 relative overflow-hidden">
                    @if($item->image_path && (str_starts_with($item->image_path, 'data:') || str_starts_with($item->image_path, 'http:') || str_starts_with($item->image_path, 'https:')))
                        <img src="{{ $item->image_path }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    @else
                        <img src="{{ asset('storage/' . ($item->image_path ?: 'menu/default.jpg')) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    @endif
                    <span class="absolute bottom-4 right-4 bg-slate-900/90 text-white font-mono font-black text-sm px-3.5 py-1.5 rounded-2xl shadow-md border border-slate-800">
                        ₱{{ number_format($item->price, 2) }}
                    </span>
                </div>
                <div class="p-6">
                    <div class="flex justify-between items-start gap-4">
                        <h3 class="font-extrabold text-slate-900 text-lg group-hover:text-orange-600 transition duration-200">{{ $item->name }}</h3>
                    </div>
                    <span class="inline-block bg-orange-50 text-orange-700 text-[9px] font-black uppercase tracking-wider px-2.5 py-0.5 rounded-full mt-2 border border-orange-100">
                        {{ $item->category->name }}
                    </span>
                    <p class="text-xs text-slate-500 mt-3 leading-relaxed font-semibold">{{ $item->description }}</p>
                </div>
            </div>

            <div class="p-6 bg-slate-50/50 border-t border-slate-100">
                <form action="{{ route('customer.cart.add', $item->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <input 
                            type="text"
                            name="special_instructions"
                            placeholder="Add special requests (e.g., extra spicy)"
                            class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-2.5 text-xs focus:ring-1 focus:ring-orange-500 focus:outline-none placeholder-slate-400 font-medium text-slate-800 transition"
                        />
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex items-center bg-white border border-slate-200 rounded-2xl p-1 w-28 justify-between shadow-sm">
                            <button type="button" onclick="adjustQty(this, -1)" class="w-8 h-8 rounded-xl flex items-center justify-center text-slate-500 hover:text-slate-900 transition font-black text-base">-</button>
                            <input type="number" name="quantity" value="1" min="1" class="w-10 text-center text-xs font-black border-none focus:ring-0 p-0 pointer-events-none text-slate-900" />
                            <button type="button" onclick="adjustQty(this, 1)" class="w-8 h-8 rounded-xl flex items-center justify-center text-slate-500 hover:text-slate-900 transition font-black text-base">+</button>
                        </div>
                        <button 
                            type="submit"
                            class="flex-grow bg-orange-500 hover:bg-orange-600 text-white font-extrabold text-xs tracking-wider uppercase py-3.5 rounded-2xl transition shadow-md shadow-orange-500/10 hover:shadow-orange-500/20 flex items-center justify-center gap-1.5"
                        >
                            <ion-icon name="cart-outline" class="text-base"></ion-icon>
                            Add to Cart
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
</div>

<script>
    function adjustQty(btn, delta) {
        const container = btn.parentElement;
        const input = container.querySelector('input[name="quantity"]');
        let val = parseInt(input.value) + delta;
        input.value = Math.max(1, val);
    }
</script>
@endsection