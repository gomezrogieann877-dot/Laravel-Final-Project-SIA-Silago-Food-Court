@extends('layouts.app')

@section('title', 'Manage Merchant Owners - Admin Room')

@section('content')
<div class="flex justify-between items-center mb-8 flex-wrap gap-4 border-b border-orange-100 pb-5">
    <div>
        <span class="text-xs font-black uppercase tracking-wider text-orange-600 bg-orange-50 px-3 py-1 rounded-full border border-orange-100 mb-1 inline-block">Staff & Stall Assignments</span>
        <h1 class="text-3xl font-black text-slate-900 mt-1">🏪 Stall Merchants</h1>
        <p class="text-xs text-slate-400 font-semibold mt-1">Manage vendor accounts that oversee orders and specialties at each culinary station.</p>
    </div>
    <a href="{{ route('admin.merchants.create') }}" class="bg-gradient-to-r from-orange-600 to-amber-600 hover:from-orange-700 hover:to-amber-700 text-white font-black text-xs uppercase tracking-wider px-5 py-3.5 rounded-2xl shadow-md transition flex items-center gap-1.5 mt-1 active:translate-y-px">
        <ion-icon name="person-add-outline" class="text-base"></ion-icon>
        Add Stall Merchant
    </a>
</div>

<div class="bg-white border border-slate-100 text-slate-800 rounded-3xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100 uppercase tracking-widest text-[10px] text-slate-400 font-black">
                    <th class="p-5">Merchant Info</th>
                    <th class="p-5">Assigned Food Stall</th>
                    <th class="p-5">Contact Details</th>
                    <th class="p-5">Created At</th>
                    <th class="p-5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-semibold text-slate-600 font-medium">
                @forelse($merchants as $merchant)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="p-5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-orange-50 rounded-full flex items-center justify-center font-black text-orange-600 shadow-inner">
                                    {{ substr($merchant->name, 0, 2) }}
                                </div>
                                <div>
                                    <div class="font-extrabold text-slate-900 text-sm md:text-base leading-none mb-1">{{ $merchant->name }}</div>
                                    <span class="text-slate-400 text-[11px] font-bold block">{{ $merchant->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="p-5">
                            @if($merchant->foodStall)
                                <div class="flex items-center gap-2">
                                    <span class="text-base">🍳</span>
                                    <div>
                                        <strong class="text-slate-900 font-extrabold">{{ $merchant->foodStall->name }}</strong>
                                        <span class="block text-[10px] text-slate-400">Owner: {{ $merchant->foodStall->owner }}</span>
                                    </div>
                                </div>
                            @else
                                <span class="bg-rose-50 text-rose-700 border border-rose-100 px-2.5 py-1 rounded-full text-[9px] uppercase tracking-wider font-extrabold animate-pulse">
                                    ⚠️ Unassigned
                                </span>
                            @endif
                        </td>
                        <td class="p-5">
                            <span class="text-slate-700 font-mono">{{ $merchant->phone ?: 'NoneProvided' }}</span>
                        </td>
                        <td class="p-5 text-slate-400 font-medium text-[11px]">
                            {{ $merchant->created_at->format('M d, Y h:i A') }}
                        </td>
                        <td class="p-5 text-right flex items-center justify-end gap-2 h-20">
                            <a href="{{ route('admin.merchants.edit', $merchant->id) }}" class="text-[11px] bg-slate-50 hover:bg-slate-100 text-slate-700 px-3.5 py-2 rounded-xl font-extrabold uppercase tracking-wider border border-slate-250 transition shadow-sm">
                                Edit Credentials
                            </a>
                            <form action="{{ route('admin.merchants.destroy', $merchant->id) }}" method="POST" onsubmit="return confirm('Deleting this merchant cannot be undone. Confirm?')" class="inline">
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
                        <td colspan="5" class="p-16 text-center text-slate-400 font-semibold">
                            No dedicated merchant owners registered yet. Add one using the button at the top right.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
