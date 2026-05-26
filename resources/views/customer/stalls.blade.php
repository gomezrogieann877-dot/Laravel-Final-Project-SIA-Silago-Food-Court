@extends('layouts.app')

@section('title', 'Browse Food Stalls - Silago Food Court')

@section('content')
<div class="bg-gradient-to-r from-slate-900 to-slate-800 text-white p-8 rounded-3xl shadow-xl mb-10 border border-slate-700/50 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 relative overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center opacity-10 pointer-events-none" style="background-image: url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=400&q=80')"></div>
    <div class="relative z-10">
        <span class="text-orange-400 font-black text-xs uppercase tracking-widest bg-orange-950/50 border border-orange-500/20 px-3.5 py-1.5 rounded-full">Active Pavilion</span>
        <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-white mt-3">Select a Culinary Merchant</h1>
        <p class="text-sm text-slate-300 mt-2 max-w-xl">Explore authentic local delicacies, home-cooked food items, and fresh comfort food items cooked hot to order.</p>
    </div>
    <div class="relative z-10 bg-white/10 backdrop-blur-md border border-white/15 text-white font-black px-5 py-3 rounded-2xl text-sm flex items-center gap-2 shadow-lg">
        <span class="flex h-2.5 w-2.5 relative">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
        </span>
        🏪 {{ $stalls->count() }} Stall Merchants Active
    </div>
</div>

@if($stalls->isEmpty())
    <div class="text-center py-20 max-w-md mx-auto bg-white rounded-3xl border border-slate-100 p-10 shadow-sm">
        <div class="w-20 h-20 bg-orange-50 text-orange-500 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl">
            <ion-icon name="storefront-outline"></ion-icon>
        </div>
        <h2 class="font-extrabold text-slate-950 text-xl">No active food stalls!</h2>
        <p class="text-sm text-slate-500 mt-2">Check back later once the food court merchants register their menus.</p>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($stalls as $stall)
            <div class="bg-white border border-slate-100 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl hover:border-orange-200 hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <!-- Stall image banner -->
                    <div class="h-52 bg-slate-100 relative overflow-hidden">
                        @if($stall->image_path && (str_starts_with($stall->image_path, 'data:') || str_starts_with($stall->image_path, 'http:') || str_starts_with($stall->image_path, 'https:')))
                            <img src="{{ $stall->image_path }}" alt="{{ $stall->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <img src="{{ asset('storage/' . ($stall->image_path ?: 'stalls/default.jpg')) }}" alt="{{ $stall->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @endif
                        <span class="absolute top-4 right-4 bg-emerald-500/90 backdrop-blur-md text-white font-black text-[10px] tracking-widest uppercase px-3 py-1.5 rounded-full shadow-sm">
                            OPEN
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent opacity-60"></div>
                        <div class="absolute bottom-4 left-4">
                            <span class="text-orange-400 font-extrabold text-xs uppercase tracking-wider">Chef Master</span>
                            <p class="text-white font-bold text-sm">Chef {{ $stall->owner }}</p>
                        </div>
                    </div>

                    <!-- Stall info -->
                    <div class="p-6">
                        <h3 class="font-black text-slate-900 text-xl tracking-tight group-hover:text-orange-600 transition duration-200">{{ $stall->name }}</h3>
                        <p class="text-sm text-slate-500 mt-3 leading-relaxed italic border-l-2 border-orange-500/30 pl-3">"{{ $stall->tagline }}"</p>
                    </div>
                </div>

                <div class="p-6 pt-0 flex items-center justify-between">
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Traditional Cuisines</span>
                    <a 
                        href="{{ route('customer.menu', $stall->id) }}"
                        class="bg-orange-500 hover:bg-orange-600 text-white font-extrabold text-xs tracking-wider uppercase px-5 py-3.5 rounded-2xl transition-all duration-300 shadow-md shadow-orange-500/10 hover:shadow-orange-500/20 flex items-center gap-1.5"
                    >
                        Browse Menu
                        <ion-icon name="arrow-forward-outline" class="text-sm"></ion-icon>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
