@extends('layouts.app')

@section('title', 'My Stall Menu - Silago Food Court')

@section('content')
<div class="flex justify-between items-center mb-8 flex-wrap gap-4 border-b border-slate-100 pb-5">
    <div>
        <span class="text-xs font-black uppercase tracking-wider text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-100 mb-1 inline-block">Menu Specialties</span>
        <h1 class="text-3xl font-black text-slate-900 mt-1">🍽️ {{ $stall->name }} Specialties</h1>
        <p class="text-xs text-slate-400 font-semibold mt-1">Configure your dish details, recipe listings, pricing lists, and mark ingredients out of stock instantly.</p>
    </div>
    <a href="{{ route('merchant.menu-items.create') }}" class="bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-black text-xs uppercase tracking-wider px-5 py-3.5 rounded-2xl shadow-md transition flex items-center gap-1.5 mt-1 active:translate-y-px">
        <ion-icon name="add-circle-outline" class="text-base"></ion-icon>
        Publish New Specialty Dish
    </a>
</div>

<div class="bg-white border border-slate-100 text-slate-800 rounded-3xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100 uppercase tracking-widest text-[10px] text-slate-400 font-black">
                    <th class="p-5">Dish Photo</th>
                    <th class="p-5">Specialty & Description</th>
                    <th class="p-5">Category</th>
                    <th class="p-5">Unit Price</th>
                    <th class="p-5">Availability Status</th>
                    <th class="p-5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-semibold text-slate-600 font-medium">
                @forelse($menuItems as $item)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="p-5 flex items-center justify-center h-20">
                            <div class="h-10 w-16 bg-slate-100 rounded-lg overflow-hidden border border-slate-200/65 shadow-sm">
                                <img src="{{ $item->image_path }}" class="w-full h-full object-cover" alt="{{ $item->name }}" referrerPolicy="no-referrer">
                            </div>
                        </td>
                        <td class="p-5">
                            <div class="font-extrabold text-slate-900 text-sm md:text-base mb-1">{{ $item->name }}</div>
                            <span class="text-slate-400 text-[10px] italic max-w-sm truncate block">"{{ $item->description }}"</span>
                        </td>
                        <td class="p-5">
                            <span class="bg-emerald-50 text-emerald-800 px-2.5 py-1 rounded-full text-[9px] uppercase tracking-wider font-black border border-emerald-100">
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
                            <a href="{{ route('merchant.menu-items.edit', $item->id) }}" class="text-[11px] bg-slate-50 hover:bg-slate-100 text-slate-700 px-3.5 py-2 rounded-xl font-extrabold uppercase tracking-wider border border-slate-250 transition shadow-sm">
                                Edit Recipe
                            </a>
                            <form action="{{ route('merchant.menu-items.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Wiping this dish from catalog cannot be undone. Confirm?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[11px] bg-rose-50 hover:bg-rose-100 text-rose-700 px-3.5 py-2 rounded-xl font-extrabold uppercase tracking-wider transition border border-rose-100 shadow-sm">
                                    Remove
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-16 text-center text-slate-400 font-bold">
                            No menu specialties registered for your food stall. Add recipes using the publisher button at the top right.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
