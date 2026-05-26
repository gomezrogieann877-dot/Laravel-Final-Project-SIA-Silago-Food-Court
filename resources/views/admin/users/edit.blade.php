@extends('layouts.app')

@section('title', 'Modify User - Admin Room')

@section('content')
<div class="max-w-2xl mx-auto pb-10">
    <div class="mb-8">
        <a href="{{ route('admin.users.index') }}" class="text-xs font-black uppercase tracking-wider text-orange-600 hover:text-orange-700 transition flex items-center gap-1.5">
            <ion-icon name="arrow-back-outline"></ion-icon>
            Back to User Directory
        </a>
        <h1 class="text-3xl font-black text-slate-900 mt-3">👥 Edit User Account</h1>
        <p class="text-xs text-slate-400 font-semibold mt-1">Adjust administrative permissions, change diner profiles, assign tables, or reset account tokens.</p>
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
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- User Name -->
            <div>
                <label for="name" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">User Full Name</label>
                <input 
                    type="text" 
                    name="name" 
                    id="name" 
                    value="{{ old('name', $user->name) }}" 
                    required 
                    class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-semibold text-slate-900 transition"
                >
            </div>

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Email Authentication Login</label>
                <input 
                    type="email" 
                    name="email" 
                    id="email" 
                    value="{{ old('email', $user->email) }}" 
                    required 
                    class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-semibold text-slate-900 transition"
                >
            </div>

            <!-- Password Reset -->
            <div>
                <label for="password" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Force Account Password Reset</label>
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    placeholder="••••••••"
                    class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-semibold text-slate-900 transition"
                >
                <p class="text-[9px] text-slate-400 mt-1.5 font-semibold">Leave blank to maintain current passphrase credentials.</p>
            </div>

            <!-- Contact phone -->
            <div>
                <label for="phone" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Contact Phone Number</label>
                <input 
                    type="text" 
                    name="phone" 
                    id="phone" 
                    value="{{ old('phone', $user->phone) }}" 
                    class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-semibold text-slate-900 transition"
                >
            </div>

            <!-- User Security Role Options -->
            <div>
                <label for="role" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">System Security Role</label>
                <select 
                    name="role" 
                    id="role" 
                    required 
                    onchange="toggleRoleFields()"
                    class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-bold text-slate-900 transition cursor-pointer"
                >
                    <option value="customer" {{ old('role', $user->role) === 'customer' ? 'selected' : '' }}>Customer (Diner Profile)</option>
                    <option value="merchant" {{ old('role', $user->role) === 'merchant' ? 'selected' : '' }}>Stall Merchant Owner</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>System Administrator</option>
                </select>
            </div>

            <!-- CONDITIONAL: Table number (Only shown for customer) -->
            <div id="table_number_group" class="transition-all duration-350">
                <label for="table_number" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5 font-bold">Diner Active Table Number</label>
                <input 
                    type="text" 
                    name="table_number" 
                    id="table_number" 
                    value="{{ old('table_number', $user->table_number) }}" 
                    placeholder="e.g. Table 15"
                    class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-bold text-slate-900"
                >
            </div>

            <!-- CONDITIONAL: Food stall (Only shown for merchant) -->
            <div id="food_stall_group" class="transition-all duration-350">
                <label for="food_stall_id" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Assigned Food Stall Connection</label>
                <select 
                    name="food_stall_id" 
                    id="food_stall_id" 
                    class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-bold text-slate-900 transition cursor-pointer"
                >
                    <option value="" disabled selected>-- Select Food Stall --</option>
                    @foreach($stalls as $stall)
                        <option value="{{ $stall->id }}" {{ old('food_stall_id', $user->food_stall_id) == $stall->id ? 'selected' : '' }}>
                            {{ $stall->name }} (Managed by: {{ $stall->owner }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Actions row -->
            <div class="pt-5 border-t border-slate-100 flex justify-end gap-3 font-black text-xs uppercase tracking-wider">
                <a href="{{ route('admin.users.index') }}" class="px-5 py-3.5 rounded-2xl border border-slate-200 text-slate-500 hover:text-slate-800 hover:bg-slate-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-3.5 rounded-2xl bg-orange-600 hover:bg-orange-700 text-white shadow transition">
                    Apply Profile Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleRoleFields() {
        const role = document.getElementById('role').value;
        const tableGroup = document.getElementById('table_number_group');
        const stallGroup = document.getElementById('food_stall_group');
        const tableInput = document.getElementById('table_number');
        const stallInput = document.getElementById('food_stall_id');

        if (role === 'customer') {
            tableGroup.style.display = 'block';
            stallGroup.style.display = 'none';
            stallInput.removeAttribute('required');
        } else if (role === 'merchant') {
            tableGroup.style.display = 'none';
            stallGroup.style.display = 'block';
            stallInput.setAttribute('required', 'required');
        } else {
            tableGroup.style.display = 'none';
            stallGroup.style.display = 'none';
            stallInput.removeAttribute('required');
        }
    }

    // Trigger on page load to configure fields correctly based on validation or current DB values
    document.addEventListener('DOMContentLoaded', function() {
        toggleRoleFields();
    });
</script>
@endsection
