@extends('layouts.app')

@section('title', 'Edit Food Stall - Silago Food Court')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <a href="{{ route('admin.stalls.index') }}" class="text-xs font-black uppercase tracking-wider text-slate-400 hover:text-slate-800 transition flex items-center gap-1">
            <ion-icon name="arrow-back-outline"></ion-icon>
            Back to Food Stalls
        </a>
        <h1 class="text-3xl font-black text-slate-900 mt-3">🏪 Edit Stall Specifications</h1>
        <p class="text-xs text-slate-400 font-semibold mt-1">Surgical modifications of merchant licensing and business presence parameters.</p>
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
        <form action="{{ route('admin.stalls.update', $stall->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Stall name -->
            <div>
                <label for="name" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Stall Name</label>
                <input 
                    type="text" 
                    name="name" 
                    id="name" 
                    value="{{ old('name', $stall->name) }}" 
                    required 
                    class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-semibold text-slate-900 transition"
                >
            </div>

            <!-- Owner Name -->
            <div>
                <label for="owner" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Stall Owner / Master Chef</label>
                <input 
                    type="text" 
                    name="owner" 
                    id="owner" 
                    value="{{ old('owner', $stall->owner) }}" 
                    required 
                    class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-semibold text-slate-900 transition"
                >
            </div>

            <!-- Tagline -->
            <div>
                <label for="tagline" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Branding Tagline</label>
                <input 
                    type="text" 
                    name="tagline" 
                    id="tagline" 
                    value="{{ old('tagline', $stall->tagline) }}" 
                    class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-semibold text-slate-900 transition"
                >
            </div>

            <!-- Status selector -->
            <div>
                <label for="status" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Operation Status</label>
                <select 
                    name="status" 
                    id="status" 
                    required 
                    class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-semibold text-slate-900 transition cursor-pointer"
                >
                    <option value="active" {{ $stall->status === 'active' ? 'selected' : '' }}>Active (Opened for Orders)</option>
                    <option value="inactive" {{ $stall->status === 'inactive' ? 'selected' : '' }}>Inactive (Temporarily Closed)</option>
                </select>
            </div>

            <!-- Current image preview & replace input -->
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Current Banner Image</label>
                <div class="flex items-center gap-5 mb-4">
                    <div class="h-20 w-32 bg-slate-50 border border-slate-200/80 rounded-2xl overflow-hidden shadow-inner flex items-center justify-center shrink-0">
                        @if($stall->image_path && (str_starts_with($stall->image_path, 'data:') || str_starts_with($stall->image_path, 'http:') || str_starts_with($stall->image_path, 'https:')))
                            <img src="{{ $stall->image_path }}" class="w-full h-full object-cover">
                        @else
                            <img src="{{ asset('storage/' . ($stall->image_path ?: 'stalls/default.jpg')) }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="text-xs text-slate-400 font-semibold leading-relaxed">
                        Change the merchant visual presence by dragging a new banner image or choosing a file.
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
                        <ion-icon name="image-outline" class="text-orange-500"></ion-icon>
                    </div>
                    <p class="text-xs font-black text-slate-900">Replace Brand Upload Graphic</p>
                    <p class="text-[10px] text-slate-400 mt-1.5 font-semibold">Supports JPEG, PNG, JPG, WEBP, or SVG up to 2MB (Updates database directly)</p>
                </div>
            </div>

            <!-- Actions row -->
            <div class="pt-5 border-t border-slate-100 flex justify-end gap-3 font-black text-xs uppercase tracking-wider">
                <a href="{{ route('admin.stalls.index') }}" class="px-5 py-3.5 rounded-2xl border border-slate-200 text-slate-500 hover:text-slate-800 hover:bg-slate-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-3.5 rounded-2xl bg-orange-500 hover:bg-orange-600 text-white shadow-md shadow-orange-500/10 hover:shadow-orange-500/25 transition">
                    Update Stall Specifications
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
