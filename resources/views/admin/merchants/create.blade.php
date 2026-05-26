@extends('layouts.app')

@section('title', 'Add Stall Merchant - Admin Room')

@section('content')
<div class="max-w-2xl mx-auto pb-10">
    <div class="mb-8">
        <a href="{{ route('admin.merchants.index') }}" class="text-xs font-black uppercase tracking-wider text-orange-600 hover:text-orange-700 transition flex items-center gap-1.5">
            <ion-icon name="arrow-back-outline"></ion-icon>
            Back to Stall Merchants
        </a>
        <h1 class="text-3xl font-black text-slate-900 mt-3">🏪 Add Stall Merchant</h1>
        <p class="text-xs text-slate-400 font-semibold mt-1">Register a new vendor account with custom email and credentials, assigned to a food stall.</p>
    </div>

    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-100 text-rose-800 p-5 rounded-2xl mb-8 text-xs font-semibold">
            <p class="font-extrabold mb-1">Could not save details! Resolve validation issues first:</p>
            <ul class="list-disc pl-4 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white border border-slate-100 text-slate-800 rounded-3xl p-6 md:p-8 shadow-sm">
        <form action="{{ route('admin.merchants.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Merchant Name -->
            <div>
                <label for="name" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Merchant Owner Full Name</label>
                <input 
                    type="text" 
                    name="name" 
                    id="name" 
                    value="{{ old('name') }}" 
                    required 
                    placeholder="e.g. Maria Clara"
                    class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-semibold text-slate-900 transition"
                >
            </div>

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Corporate Email Address (Used for Login)</label>
                <input 
                    type="email" 
                    name="email" 
                    id="email" 
                    value="{{ old('email') }}" 
                    required 
                    placeholder="e.g. maria@silagofoodcourt.com"
                    class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-semibold text-slate-900 transition"
                >
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Default Login Password</label>
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    required 
                    placeholder="••••••••"
                    class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-semibold text-slate-900 transition"
                >
                <p class="text-[9px] text-slate-400 mt-1.5 font-semibold">Minimum of 6 characters required. Merchant owners can configure their details later.</p>
            </div>

            <!-- Contact Phone Number -->
            <div>
                <label for="phone" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Contact Phone Number (Optional)</label>
                <input 
                    type="text" 
                    name="phone" 
                    id="phone" 
                    value="{{ old('phone') }}" 
                    placeholder="e.g. +63 917 123 4567"
                    class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-semibold text-slate-900 transition"
                >
            </div>

            <!-- Food Stall Destination Association -->
            <div>
                <label for="food_stall_id" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Assign To Food Stall Station</label>
                <select 
                    name="food_stall_id" 
                    id="food_stall_id" 
                    required 
                    class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-semibold text-slate-900 transition cursor-pointer"
                >
                    <option value="" disabled selected>-- Choose Station Stall --</option>
                    @foreach($stalls as $stall)
                        <option value="{{ $stall->id }}" {{ old('food_stall_id') == $stall->id ? 'selected' : '' }}>
                            {{ $stall->name }} (Managed by: {{ $stall->owner }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Actions row -->
            <div class="pt-5 border-t border-slate-100 flex justify-end gap-3 font-black text-xs uppercase tracking-wider">
                <a href="{{ route('admin.merchants.index') }}" class="px-5 py-3.5 rounded-2xl border border-slate-200 text-slate-500 hover:text-slate-800 hover:bg-slate-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-3.5 rounded-2xl bg-orange-600 hover:bg-orange-700 text-white shadow transition">
                    Register Stall Merchant
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
