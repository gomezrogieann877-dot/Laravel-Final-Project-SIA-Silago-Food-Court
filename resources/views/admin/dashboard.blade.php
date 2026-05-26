@extends('layouts.app')

@section('title', 'Admin Console - Silago Food Court')

@section('content')
<div class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-990 text-white p-8 rounded-3xl shadow-xl mb-10 border border-slate-700/50 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 relative overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center opacity-10 pointer-events-none" style="background-image: url('https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=405&q=80')"></div>
    <div class="relative z-10">
        <span class="text-orange-400 font-black text-xs uppercase tracking-widest bg-orange-950/50 border border-orange-500/20 px-3.5 py-1.5 rounded-full">System Operator</span>
        <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-white mt-3">Silago Food Court Admin Console</h1>
        <p class="text-sm text-slate-300 mt-2 max-w-xl">Live kitchen fulfillment queue overview, stall registration setup, and financial stats audits.</p>
    </div>
    <div class="relative z-10 flex gap-3 text-xs">
        <span class="inline-flex items-center gap-1.5 bg-orange-500 px-4 py-2.5 rounded-2xl font-black text-white hover:bg-orange-600 transition shadow-lg shadow-orange-500/25">
            <ion-icon name="hardware-chip-outline" class="text-sm"></ion-icon>
            L12 Core Mode
        </span>
    </div>
</div>

<!-- Metric Cards Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <!-- Sales -->
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex items-center gap-5 hover:shadow-md transition">
        <div class="bg-orange-50 text-orange-600 p-4 rounded-2xl text-2xl font-bold flex items-center justify-center border border-orange-100/50">
            ₱
        </div>
        <div>
            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-1">Completed Sales</span>
            <strong class="text-2xl font-black text-slate-900">₱{{ number_format($stats['total_sales'], 2) }}</strong>
        </div>
    </div>

    <!-- Active orders count -->
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex items-center gap-5 hover:shadow-md transition">
        <div class="bg-sky-50 text-sky-600 p-4 rounded-2xl text-2xl font-bold flex items-center justify-center border border-sky-100/50">
            🔥
        </div>
        <div>
            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-1">Active Queue</span>
            <strong class="text-2xl font-black text-slate-900">{{ $stats['active_orders'] }} Tickets</strong>
        </div>
    </div>

    <!-- Stalls count -->
    <a href="{{ route('admin.stalls.index') }}" class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex items-center gap-5 hover:shadow-md hover:border-orange-250 transition">
        <div class="bg-emerald-50 text-emerald-600 p-4 rounded-2xl text-2xl font-bold flex items-center justify-center border border-emerald-100/50">
            🏪
        </div>
        <div>
            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-1">Culinary Stalls</span>
            <strong class="text-2xl font-black text-slate-900">{{ $stats['total_stalls'] }} Active</strong>
        </div>
    </a>

    <!-- Customers profiles count -->
    <a href="{{ route('admin.users.index') }}" class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex items-center gap-5 hover:shadow-md hover:border-indigo-250 transition">
        <div class="bg-purple-50 text-purple-600 p-4 rounded-2xl text-2xl font-bold flex items-center justify-center border border-purple-100/50">
            👥
        </div>
        <div>
            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-1">User Profiles</span>
            <strong class="text-2xl font-black text-slate-900">{{ $stats['total_users'] }} Accounts</strong>
        </div>
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    <!-- Sales Breakdown By Stall -->
    <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-100 p-6 md:p-8 shadow-sm flex flex-col justify-between">
        <div>
            <div class="flex justify-between items-center mb-6">
                <h2 class="font-black text-slate-90/90 text-lg">Merchant Performance Audits</h2>
                <span class="text-[10px] font-black text-orange-600 uppercase tracking-widest bg-orange-50 px-3 py-1 rounded-full border border-orange-100">Live Breakdown</span>
            </div>
            
            <div class="space-y-5">
                @forelse($salesByStall as $stall)
                    @php
                        $pct = $stats['total_sales'] > 0 ? ($stall->total_sales / $stats['total_sales']) * 105 : 0;
                        if($pct > 100) $pct = 100;
                    @endphp
                    <div class="space-y-2">
                        <div class="flex justify-between text-xs font-black">
                            <span class="text-slate-700 flex items-center gap-1">
                                🏪 {{ $stall->name }}
                            </span>
                            <span class="text-slate-950">₱{{ number_format($stall->total_sales, 2) }} ({{ number_format($pct, 0) }}%)</span>
                        </div>
                        <div class="w-full bg-slate-100 h-4 rounded-full overflow-hidden border border-slate-200/50">
                            <div class="bg-gradient-to-r from-orange-500 to-amber-500 h-full rounded-full transition-all duration-500" style="width: {{ $pct }}%;"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-400 font-bold text-center py-6">No sales recorded yet from any vendor stalls.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Activity log -->
    <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-100 p-6 md:p-8 shadow-sm flex flex-col">
        <h2 class="font-black text-slate-900 text-lg mb-4">Checkout Active Stream</h2>
        <p class="text-xs text-slate-400 font-semibold mb-6">Live streaming tracking log of checkout orders placed on the system.</p>
        
        <div class="divide-y divide-slate-100 text-xs flex-1 overflow-y-auto max-h-80 pr-1 custom-scrollbar">
            @forelse($recentOrders as $order)
                <div class="py-3.5 flex justify-between items-center gap-3">
                    <div>
                        <span class="font-mono font-black block text-slate-900">{{ $order->order_number }}</span>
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
                    No order activity logs currently streaming.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
