@extends('layouts.app')

@section('title', 'Edit Culinary Category - Silago Food Court')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <a href="{{ route('admin.categories.index') }}" class="text-xs font-black uppercase tracking-wider text-slate-400 hover:text-slate-800 transition flex items-center gap-1">
            <ion-icon name="arrow-back-outline"></ion-icon>
            Back to Categories
        </a>
        <h1 class="text-3xl font-black text-slate-900 mt-3">🏷️ Edit Culinary Category</h1>
        <p class="text-xs text-slate-400 font-semibold mt-1">Make adjustments to the culinary category and classifications details below.</p>
    </div>

    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-100 text-rose-800 p-5 rounded-2xl mb-8 text-xs font-semibold">
            <p class="font-extrabold mb-1">Could not save category! Resolve validation issues first:</p>
            <ul class="list-disc pl-4 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white border border-slate-100 text-slate-800 rounded-3xl p-6 md:p-8 shadow-sm">
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Category Name -->
            <div>
                <label for="name" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Category Name</label>
                <input 
                    type="text" 
                    name="name" 
                    id="name" 
                    value="{{ old('name', $category->name) }}" 
                    required 
                    placeholder="e.g. Beverages, Sizzling, Desserts"
                    class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-semibold text-slate-900 transition"
                >
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Description (Optional)</label>
                <textarea 
                    name="description" 
                    id="description" 
                    rows="4" 
                    placeholder="Describe the type of recipes included in this classification..."
                    class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-semibold text-slate-900 transition"
                >{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-50">
                <a href="{{ route('admin.categories.index') }}" class="px-5 py-3.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-black uppercase tracking-wider transition">
                    Cancel
                </a>
                <button type="submit" class="bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-black text-xs uppercase tracking-wider px-6 py-3.5 rounded-2xl shadow-md shadow-orange-500/10 hover:shadow-orange-500/25 transition">
                    Update Category
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
