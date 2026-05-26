@extends('layouts.app')

@section('title', 'Menu Catalog Control Panel - Silago Food Court')

@section('content')
<div class="flex justify-between items-center mb-8 flex-wrap gap-4 border-b border-slate-100 pb-5">
    <div>
        <h1 class="text-3xl font-black text-slate-900">🍔 Culinary Specialties Catalog</h1>
        <p class="text-xs text-slate-400 font-semibold mt-1">Manage food court pricing charts, ingredient listings, category tags, and real-time availability states.</p>
    </div>
    <a href="{{ route('admin.menu-items.create') }}" class="bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-black text-xs uppercase tracking-wider px-5 py-3.5 rounded-2xl shadow-md shadow-orange-500/10 hover:shadow-orange-500/25 transition flex items-center gap-1 mt-1">
        <ion-icon name="add-circle-outline" class="text-base"></ion-icon>
        Publish New Specialty Dish
    </a>
</div>

<!-- Searching and Filtering bar -->
<div class="bg-slate-50 border border-slate-200/60 p-5 rounded-3xl mb-6">
    <form action="{{ route('admin.menu-items.index') }}" method="GET" class="w-full flex flex-col sm:flex-row items-center gap-4">
        <!-- Stall Merchant Filter Dropdown -->
        <div class="relative w-full sm:flex-1">
            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg flex items-center">
                <ion-icon name="storefront-outline"></ion-icon>
            </span>
            <select 
                name="food_stall_id" 
                id="food_stall_id" 
                onchange="this.form.submit()"
                class="w-full bg-white border border-slate-200 outline-none rounded-2xl pl-11 pr-10 py-3.5 text-xs font-bold focus:ring-1 focus:ring-orange-500 text-slate-900 cursor-pointer shadow-sm appearance-none"
            >
                <option value="">-- View All Stall Merchants --</option>
                @foreach($stalls as $stall)
                    <option value="{{ $stall->id }}" {{ $selectedStall == $stall->id ? 'selected' : '' }}>
                        {{ $stall->name }} (Merchant: {{ $stall->owner }})
                    </option>
                @endforeach
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-450">
                <ion-icon name="chevron-down-outline" class="text-xs"></ion-icon>
            </div>
        </div>

        @if($selectedStall)
            <div class="w-full sm:w-auto flex">
                <a href="{{ route('admin.menu-items.index') }}" class="w-full sm:w-auto text-center bg-slate-200 hover:bg-slate-300 text-slate-700 font-extrabold text-xs uppercase tracking-wider px-5 py-3.5 rounded-2xl transition flex items-center justify-center gap-1.5 h-[46px]">
                    <ion-icon name="close-circle-outline" class="text-sm"></ion-icon>
                    Clear Filter
                </a>
            </div>
        @endif
    </form>
</div>

<div class="bg-white border border-slate-100 text-slate-800 rounded-3xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100 uppercase tracking-widest text-[10px] text-slate-400 font-black">
                    <th class="p-5">Dish Photo</th>
                    <th class="p-5">Specialty & Description</th>
                    <th class="p-5">Stall Merchant</th>
                    <th class="p-5">Category</th>
                    <th class="p-5">UnitPrice</th>
                    <th class="p-5">Availability</th>
                    <th class="p-5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-semibold text-slate-600">
                @forelse($menuItems as $item)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="p-5">
                            <div class="h-12 w-20 bg-slate-100 rounded-xl overflow-hidden border border-slate-200/60 shadow-sm">
                                @if($item->image_path && (str_starts_with($item->image_path, 'data:') || str_starts_with($item->image_path, 'http:') || str_starts_with($item->image_path, 'https:')))
                                    <img src="{{ $item->image_path }}" class="w-full h-full object-cover">
                                @else
                                    <img src="{{ asset('storage/' . ($item->image_path ?: 'menu/default.jpg')) }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                        </td>
                        <td class="p-5">
                            <div class="font-extrabold text-slate-900 text-sm md:text-base mb-1">{{ $item->name }}</div>
                            <span class="text-slate-450 text-[10px] italic max-w-sm truncate block">"{{ $item->description }}"</span>
                        </td>
                        <td class="p-5 text-slate-800 font-bold text-sm">
                            🏪 {{ $item->stall->name }}
                        </td>
                        <td class="p-5">
                            <span class="bg-orange-50 text-orange-700 px-2.5 py-1 rounded-full text-[9px] uppercase tracking-wider font-black border border-orange-100/60">
                                {{ $item->category->name }}
                            </span>
                        </td>
                        <td class="p-5 font-mono font-black text-slate-900 text-sm md:text-base">
                            ₱{{ number_format($item->price, 2) }}
                        </td>
                        <td class="p-5">
                            <span class="px-2.5 py-1 text-[9px] border rounded-full font-black uppercase tracking-wider {{ $item->is_available ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-250' }}">
                                {{ $item->is_available ? 'AVAILABLE' : 'OUT OF STOCK' }}
                            </span>
                        </td>
                        <td class="p-5 text-right flex items-center justify-end gap-2 h-20">
                            <a href="{{ route('admin.menu-items.edit', $item->id) }}" class="text-xs bg-slate-50 hover:bg-slate-100 text-slate-700 hover:text-slate-950 px-4 py-2.5 rounded-xl font-black uppercase tracking-wider transition border border-slate-200/50 shadow-sm">
                                Edit Dish
                            </a>
                            <form action="{{ route('admin.menu-items.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Wiping this dish from catalog cannot be undone. Confirm?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs bg-rose-50 hover:bg-rose-100 text-rose-700 px-4 py-2.5 rounded-xl font-black uppercase tracking-wider transition border border-rose-100 shadow-sm">
                                    Remove
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-16 text-center text-slate-400 font-bold">
                            No menu specialties registered yet. Add items using the publisher button at the top right.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
