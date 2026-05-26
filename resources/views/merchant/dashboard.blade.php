@extends('layouts.app')

@section('title', 'Merchant Console - Silago Food Court')

@section('content')
<div class="bg-gradient-to-r from-emerald-900 via-emerald-800 to-teal-950 text-white p-8 rounded-3xl shadow-xl mb-10 border border-emerald-700/50 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 relative overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center opacity-10 pointer-events-none" style="background-image: url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=400&q=80')"></div>
    <div class="relative z-10">
        <span class="text-emerald-400 font-black text-xs uppercase tracking-widest bg-emerald-950/50 border border-emerald-500/20 px-3.5 py-1.5 rounded-full">Stall Master Console</span>
        <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-white mt-3">{{ $stall->name }}</h1>
        <p class="text-sm text-emerald-100/90 mt-2 max-w-xl">Manage your catalog, prepare freshly ordered tickets, and track your stall's daily earnings.</p>
    </div>
    <div class="relative z-10 flex gap-3 text-xs">
        <span class="inline-flex items-center gap-1.5 bg-emerald-500 px-4 py-2.5 rounded-2xl font-black text-white shadow-lg shadow-emerald-500/25">
            <ion-icon name="storefront-outline" class="text-sm"></ion-icon>
            {{ $stall->owner }}
        </span>
    </div>
</div>

<!-- Metric Cards Grid -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-10">
    <!-- Stall Earnings -->
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex items-center gap-5 hover:shadow-md transition">
        <div class="bg-emerald-50 text-emerald-600 p-4 rounded-2xl text-2xl font-bold flex items-center justify-center border border-emerald-100/50">
            ₱
        </div>
        <div>
            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-1">Your Earnings</span>
            <strong class="text-2xl font-black text-slate-900">₱{{ number_format($stats['total_sales'], 2) }}</strong>
        </div>
    </div>

    <!-- Active Tickets Queue -->
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex items-center gap-5 hover:shadow-md transition">
        <div class="bg-amber-50 text-amber-600 p-4 rounded-2xl text-2xl font-bold flex items-center justify-center border border-amber-100/50">
            🔥
        </div>
        <div>
            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-1">Fulfillment Queue</span>
            <strong class="text-2xl font-black text-slate-900">{{ $stats['active_orders'] }} Active Tickets</strong>
        </div>
    </div>

    <!-- Total Menu Recipes -->
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex items-center gap-5 hover:shadow-md transition">
        <div class="bg-blue-50 text-blue-600 p-4 rounded-2xl text-2xl font-bold flex items-center justify-center border border-blue-100/50">
            🍽️
        </div>
        <div>
            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-1">Stall Catalog Size</span>
            <strong class="text-2xl font-black text-slate-900">{{ $stats['menu_items_count'] }} Specialties</strong>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    <!-- Best Sellers -->
    <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-100 p-6 md:p-8 shadow-sm flex flex-col justify-between">
        <div>
            <div class="flex justify-between items-center mb-6">
                <h2 class="font-black text-slate-900 text-lg">Top Culinary Specialties</h2>
                <span class="text-[10px] font-black text-emerald-600 uppercase tracking-widest bg-emerald-50 px-3 py-1 rounded-full border border-emerald-100">Performance Index</span>
            </div>
            
            <div class="space-y-5">
                @forelse($topSellers as $seller)
                    <div class="space-y-2">
                        <div class="flex justify-between text-xs font-black">
                            <span class="text-slate-700 flex items-center gap-1">
                                🍳 {{ $seller->name }}
                            </span>
                            <span class="text-slate-950">₱{{ number_format($seller->revenue, 2) }} ({{ $seller->total_qty }} sold)</span>
                        </div>
                        <div class="w-full bg-slate-100 h-3 rounded-full overflow-hidden border border-slate-200/50">
                            <!-- Arbitrary bar sizing for visualization -->
                            @php
                                $maxQty = $topSellers->first() ? $topSellers->first()->total_qty : 1;
                                $pct = ($seller->total_qty / $maxQty) * 100;
                            @endphp
                            <div class="bg-gradient-to-r from-emerald-500 to-teal-500 h-full rounded-full transition-all duration-500" style="width: {{ $pct }}%;"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-400 font-bold text-center py-6">Your recipes haven't been ordered in completed sales yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Order Tickets involving this stall -->
    <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-100 p-6 md:p-8 shadow-sm flex flex-col">
        <h2 class="font-black text-slate-900 text-lg mb-2">My Live Stream Queue</h2>
        <p class="text-xs text-slate-400 font-semibold mb-6">Orders containing your stall's menu items.</p>
        
        <div class="divide-y divide-slate-100 text-xs flex-1 overflow-y-auto max-h-[300px] pr-1 custom-scrollbar">
            @forelse($recentOrders as $order)
                <div class="py-3.5 flex justify-between items-center gap-3">
                    <div>
                        <a href="{{ route('merchant.orders.show', $order->id) }}" class="font-mono font-black text-emerald-600 hover:underline block">
                            {{ $order->order_number }}
                        </a>
                        <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">By {{ $order->user->name }} • {{ $order->created_at->diffForHumans() }}</span>
                    </div>
                    <span class="text-[9px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full border {{
                        $order->status === 'completed' ? 'bg-emerald-50 text-emerald-700 border-emerald-100' :
                        ($order->status === 'ready' ? 'bg-amber-50 text-amber-700 border-amber-100' :
                        ($order->status === 'preparing' ? 'bg-blue-50 text-blue-700 border-blue-100' : 'bg-slate-50 text-slate-500 border-slate-200/60'))
                    }}">
                        {{ $order->status }}
                    </span>
                </div>
            @empty
                <div class="py-12 text-center text-slate-400 font-bold">
                    No active customers have placed tickets for your items.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
