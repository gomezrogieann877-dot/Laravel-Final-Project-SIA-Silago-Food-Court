@extends('layouts.app')

@section('title', 'Edit Specialty Dish - Silago Food Court')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <a href="{{ route('admin.menu-items.index') }}" class="text-xs font-black uppercase tracking-wider text-slate-400 hover:text-slate-800 transition flex items-center gap-1">
            <ion-icon name="arrow-back-outline"></ion-icon>
            Back to Specialties Catalog
        </a>
        <h1 class="text-3xl font-black text-slate-900 mt-3">🍔 Edit Specialty Dish</h1>
        <p class="text-xs text-slate-400 font-semibold mt-1">Refine ingredients specifications, modify menu pricing structure, or manage active serving parameters.</p>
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
        <form action="{{ route('admin.menu-items.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Stall list -->
                <div>
                    <label for="food_stall_id" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Merchant Food Stall</label>
                    <select 
                        name="food_stall_id" 
                        id="food_stall_id" 
                        required 
                        class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-semibold text-slate-900 transition cursor-pointer"
                    >
                        @foreach($stalls as $stall)
                            <option value="{{ $stall->id }}" {{ old('food_stall_id', $item->food_stall_id) == $stall->id ? 'selected' : '' }}>{{ $stall->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Category list -->
                <div>
                    <label for="category_id" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Dish Category Group</label>
                    <select 
                        name="category_id" 
                        id="category_id" 
                        required 
                        class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-semibold text-slate-900 transition cursor-pointer"
                    >
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $item->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Dish name -->
            <div>
                <label for="name" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Specialty Dish Title</label>
                <input 
                    type="text" 
                    name="name" 
                    id="name" 
                    value="{{ old('name', $item->name) }}" 
                    required 
                    class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-semibold text-slate-900 transition"
                >
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Price -->
                <div>
                    <label for="price" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Price (₱ PHP)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-black text-slate-400">₱</span>
                        <input 
                            type="number" 
                            name="price" 
                            id="price" 
                            step="0.01"
                            min="0"
                            value="{{ old('price', $item->price) }}" 
                            required 
                            class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl pl-8 pr-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-mono font-black text-slate-900 transition"
                        >
                    </div>
                </div>

                <!-- Availability -->
                <div>
                    <label for="is_available" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Serving Status</label>
                    <select 
                        name="is_available" 
                        id="is_available" 
                        required 
                        class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-semibold text-slate-900 transition cursor-pointer"
                    >
                        <option value="1" {{ old('is_available', $item->is_available) == 1 ? 'selected' : '' }}>Available for Orders</option>
                        <option value="0" {{ old('is_available', $item->is_available) == 0 ? 'selected' : '' }}>Temporarily Out of Stock</option>
                    </select>
                </div>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Ingredients & Recipe Description</label>
                <textarea 
                    name="description" 
                    id="description" 
                    rows="3" 
                    class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-semibold text-slate-900 transition"
                >{{ old('description', $item->description) }}</textarea>
            </div>

            <!-- Current image preview & replace input -->
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Current Dish Photo</label>
                <div class="flex items-center gap-5 mb-4">
                    <div class="h-20 w-32 bg-slate-50 border border-slate-200/80 rounded-2xl overflow-hidden shadow-inner flex items-center justify-center shrink-0">
                        @if($item->image_path && (str_starts_with($item->image_path, 'data:') || str_starts_with($item->image_path, 'http:') || str_starts_with($item->image_path, 'https:')))
                            <img src="{{ $item->image_path }}" class="w-full h-full object-cover">
                        @else
                            <img src="{{ asset('storage/' . ($item->image_path ?: 'menu/default.jpg')) }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="text-xs text-slate-400 font-semibold leading-relaxed">
                        Replace culinary reference illustration by uploading a new image.
                    </div>
                </div>

                <div class="border-2 border-dashed border-slate-200 hover:border-orange-400 rounded-3xl p-8 text-center cursor-pointer transition relative bg-slate-50">
                    <input 
                        type="file" 
                        name="image" 
                        id="image" 
                        accept="image/*"
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                    >
                    <div class="text-3xl mb-2 flex items-center justify-center">
                        <ion-icon name="restaurant-outline" class="text-orange-500"></ion-icon>
                    </div>
                    <p class="text-xs font-black text-slate-900">Replace Recipe Illustration</p>
                    <p class="text-[10px] text-slate-400 mt-1.5 font-semibold">Supports JPEG, PNG, JPG, WEBP, or SVG up to 2MB (Updates database directly)</p>
                </div>
            </div>

            <!-- Actions row -->
            <div class="pt-5 border-t border-slate-100 flex justify-end gap-3 font-black text-xs uppercase tracking-wider">
                <a href="{{ route('admin.menu-items.index') }}" class="px-5 py-3.5 rounded-2xl border border-slate-200 text-slate-500 hover:text-slate-800 hover:bg-slate-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-3.5 rounded-2xl bg-orange-500 hover:bg-orange-600 text-white shadow-md shadow-orange-500/10 hover:shadow-orange-500/25 transition">
                    Update Recipe Details
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
