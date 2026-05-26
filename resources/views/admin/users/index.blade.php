@extends('layouts.app')

@section('title', 'Manage System Users - Admin Room')

@section('content')
<div class="flex justify-between items-center mb-8 flex-wrap gap-4 border-b border-orange-100 pb-5">
    <div>
        <span class="text-xs font-black uppercase tracking-wider text-orange-600 bg-orange-50 px-3 py-1 rounded-full border border-orange-100 mb-1 inline-block">Security & Accounts</span>
        <h1 class="text-3xl font-black text-slate-900 mt-1">👥 User Administration</h1>
        <p class="text-xs text-slate-400 font-semibold mt-1">Audit diner profiles, modify system access roles, assign tables, and manage security credentials.</p>
    </div>
</div>

<!-- Searching and Filtering bar -->
<div class="bg-slate-50 border border-slate-200/60 p-5 rounded-3xl mb-6 flex flex-col md:flex-row items-center justify-between gap-4">
    <form action="{{ route('admin.users.index') }}" method="GET" class="w-full flex flex-col sm:flex-row items-center gap-3">
        <!-- Search query parameter -->
        <div class="relative w-full sm:flex-1">
            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg flex items-center">
                <ion-icon name="search-outline"></ion-icon>
            </span>
            <input 
                type="text" 
                name="search" 
                value="{{ $search }}" 
                placeholder="Search users by name, email, or telephone..." 
                class="w-full bg-white border border-slate-200 outline-none rounded-2xl pl-11 pr-4 py-3 text-xs font-semibold focus:ring-1 focus:ring-orange-500 text-slate-900 shadow-sm"
            >
        </div>

        <!-- Role Select parameter -->
        <div class="w-full sm:w-48">
            <select 
                name="role" 
                class="w-full bg-white border border-slate-200 outline-none rounded-2xl px-4 py-3 text-xs font-extrabold focus:ring-1 focus:ring-orange-500 text-slate-900 cursor-pointer shadow-sm"
            >
                <option value="">-- All Roles --</option>
                <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Administrators</option>
                <option value="merchant" {{ $role === 'merchant' ? 'selected' : '' }}>Merchants</option>
                <option value="customer" {{ $role === 'customer' ? 'selected' : '' }}>Customers (Diners)</option>
            </select>
        </div>

        <div class="w-full sm:w-auto flex gap-2">
            <button type="submit" class="w-full sm:w-auto bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-xs uppercase tracking-wider px-6 py-3.5 rounded-2xl shadow transition">
                Apply Filters
            </button>
            @if($search || $role)
                <a href="{{ route('admin.users.index') }}" class="w-full sm:w-auto text-center bg-slate-200 hover:bg-slate-300 text-slate-700 font-extrabold text-xs uppercase tracking-wider px-5 py-3.5 rounded-2xl transition">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Users Table Grid -->
<div class="bg-white border border-slate-100 text-slate-800 rounded-3xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100 uppercase tracking-widest text-[10px] text-slate-400 font-black">
                    <th class="p-5">User Profile Info</th>
                    <th class="p-5">System Role</th>
                    <th class="p-5">Contextual Bound</th>
                    <th class="p-5">Phone Number</th>
                    <th class="p-5">Registered On</th>
                    <th class="p-5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-semibold text-slate-600 font-medium">
                @forelse($users as $user)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="p-5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center font-black text-sm shadow-inner {{
                                    $user->isAdmin() ? 'bg-orange-50 text-orange-600' :
                                    ($user->isMerchant() ? 'bg-indigo-50 text-indigo-600' : 'bg-emerald-50 text-emerald-600')
                                }}">
                                    {{ substr($user->name, 0, 2) }}
                                </div>
                                <div>
                                    <div class="font-extrabold text-slate-900 text-sm md:text-base leading-none mb-1">
                                        {{ $user->name }}
                                        @if($user->id === auth()->id())
                                            <span class="ml-1 bg-orange-100 text-orange-850 px-1.5 py-0.5 rounded text-[8px] uppercase tracking-wider font-extrabold">You</span>
                                        @endif
                                    </div>
                                    <span class="text-slate-400 text-[11px] font-bold block">{{ $user->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="p-5">
                            <span class="px-3 py-1 text-[9px] font-black tracking-widest uppercase border rounded-full {{
                                $user->isAdmin() ? 'bg-orange-50 text-orange-700 border-orange-200' :
                                ($user->isMerchant() ? 'bg-indigo-50 text-indigo-700 border-indigo-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200')
                            }}">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td class="p-5">
                            @if($user->isMerchant())
                                @if($user->foodStall)
                                    <span class="text-indigo-600 font-semibold flex items-center gap-1">
                                        🏪 {{ $user->foodStall->name }}
                                    </span>
                                @else
                                    <span class="text-slate-400 italic">No Stall Linked</span>
                                @endif
                            @elseif($user->role === 'customer')
                                @if($user->table_number)
                                    <span class="bg-slate-100 text-slate-800 border border-slate-200 px-2 py-0.5 rounded-full text-[10px] font-bold">
                                        🪑 Table {{ $user->table_number }}
                                    </span>
                                @else
                                    <span class="text-slate-400 italic">Table Unassigned</span>
                                @endif
                            @else
                                <span class="text-slate-400 font-semibold">• Full Access</span>
                            @endif
                        </td>
                        <td class="p-5 font-mono text-slate-700">
                            {{ $user->phone ?: '--' }}
                        </td>
                        <td class="p-5 text-slate-400 text-[11px]">
                            {{ $user->created_at->format('M d, Y h:i A') }}
                        </td>
                        <td class="p-5 text-right flex items-center justify-end gap-2 h-20">
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="text-[11px] bg-slate-50 hover:bg-slate-100 text-slate-700 px-3.5 py-2 rounded-xl font-extrabold uppercase tracking-wider border border-slate-250 transition shadow-sm">
                                Modify
                            </a>
                            
                            @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Permanently delete account for {{ $user->name }}? This is irreversible.')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[11px] bg-rose-50 hover:bg-rose-100 text-rose-700 px-3.5 py-2 rounded-xl font-extrabold uppercase tracking-wider transition border border-rose-100 shadow-sm">
                                        Delete
                                    </button>
                                </form>
                            @else
                                <button disabled class="text-[11px] bg-slate-100 text-slate-400 px-3.5 py-2 rounded-xl font-extrabold uppercase tracking-wider cursor-not-allowed border border-slate-200">
                                    Protected
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-16 text-center text-slate-400 font-semibold">
                            No users discovered matching current search credentials.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6 flex justify-center">
    {{ $users->appends(request()->query())->links() }}
</div>
@endsection
