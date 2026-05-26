@extends('layouts.app')

@section('title', 'Food Stalls Control Panel - Silago Food Court')

@section('content')
<div class="flex justify-between items-center mb-8 flex-wrap gap-4 border-b border-slate-100 pb-5">
    <div>
        <h1 class="text-3xl font-black text-slate-900">🏪 Registered Culinary Stalls</h1>
        <p class="text-xs text-slate-400 font-semibold mt-1">Manage food court vendors/owners, tagline branding banners, and merchant active profiles.</p>
    </div>
    <a href="{{ route('admin.stalls.create') }}" class="bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-black text-xs uppercase tracking-wider px-5 py-3.5 rounded-2xl shadow-md shadow-orange-500/10 hover:shadow-orange-500/25 transition flex items-center gap-1">
        <ion-icon name="add-circle-outline" class="text-base"></ion-icon>
        Register New Food Stall
    </a>
</div>

<div class="bg-white border border-slate-100 text-slate-800 rounded-3xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100 uppercase tracking-widest text-[10px] text-slate-400 font-black">
                    <th class="p-5">Visual Banner</th>
                    <th class="p-5">Stall Name & Tagline</th>
                    <th class="p-5">Stall Master / Owner</th>
                    <th class="p-5">Merchant Status</th>
                    <th class="p-5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-semibold text-slate-600">
                @forelse($stalls as $stall)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="p-5">
                            <div class="h-12 w-20 bg-slate-100 rounded-xl overflow-hidden border border-slate-200/60 shadow-sm">
                                @if($stall->image_path && (str_starts_with($stall->image_path, 'data:') || str_starts_with($stall->image_path, 'http:') || str_starts_with($stall->image_path, 'https:')))
                                    <img src="{{ $stall->image_path }}" class="w-full h-full object-cover">
                                @else
                                    <img src="{{ asset('storage/' . ($stall->image_path ?: 'stalls/default.jpg')) }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                        </td>
                        <td class="p-5">
                            <div class="font-extrabold text-slate-900 text-sm md:text-base mb-1">{{ $stall->name }}</div>
                            <span class="text-slate-400 text-[10px] italic">"{{ $stall->tagline }}"</span>
                        </td>
                        <td class="p-5 text-slate-800 font-bold text-sm">
                            👨‍🍳 Chef {{ $stall->owner }}
                        </td>
                        <td class="p-5">
                            <span class="px-3 py-1 text-[9px] border rounded-full font-black uppercase tracking-wider {{ $stall->status === 'active' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-50 text-slate-400 border-slate-200' }}">
                                {{ $stall->status }}
                            </span>
                        </td>
                        <td class="p-5 text-right flex items-center justify-end gap-2 h-20">
                            <a href="{{ route('admin.stalls.edit', $stall->id) }}" class="text-xs bg-slate-50 hover:bg-slate-100 text-slate-700 hover:text-slate-950 px-4 py-2.5 rounded-xl font-black uppercase tracking-wider transition border border-slate-200/50 shadow-sm">
                                Edit Details
                            </a>
                            <form action="{{ route('admin.stalls.destroy', $stall->id) }}" method="POST" onsubmit="return confirm('Registering deletion will permanently wipe this merchant stall. Confirm?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs bg-rose-50 hover:bg-rose-100 text-rose-700 px-4 py-2.5 rounded-xl font-black uppercase tracking-wider transition border border-rose-100 shadow-sm">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-16 text-center text-slate-405 font-bold">
                            No registered food stalls found. Populate the database stalls using seed files or the registration button.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
