@extends('layouts.app')

@section('title', 'Culinary Categories Control Panel - Silago Food Court')

@section('content')
<div class="flex justify-between items-center mb-8 flex-wrap gap-4 border-b border-slate-100 pb-5">
    <div>
        <h1 class="text-3xl font-black text-slate-900">🏷️ Culinary Categories</h1>
        <p class="text-xs text-slate-400 font-semibold mt-1">Configure food categories, classification tags, and organize individual menus to keep the platform curated.</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-black text-xs uppercase tracking-wider px-5 py-3.5 rounded-2xl shadow-md shadow-orange-500/10 hover:shadow-orange-500/25 transition flex items-center gap-1 mt-1">
        <ion-icon name="add-circle-outline" class="text-base"></ion-icon>
        Create New Category
    </a>
</div>

<div class="bg-white border border-slate-100 text-slate-800 rounded-3xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100 uppercase tracking-widest text-[10px] text-slate-400 font-black">
                    <th class="p-5">Category Name</th>
                    <th class="p-5">Slug / Identifier</th>
                    <th class="p-5">Description</th>
                    <th class="p-5">Linked Dishes Count</th>
                    <th class="p-5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-semibold text-slate-600">
                @forelse($categories as $category)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="p-5">
                            <div class="font-extrabold text-slate-900 text-sm md:text-base mb-1 flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-orange-500"></span>
                                {{ $category->name }}
                            </div>
                        </td>
                        <td class="p-5">
                            <span class="font-mono bg-slate-100 text-slate-600 px-2 py-1 rounded text-[11px] font-bold">
                                {{ $category->slug }}
                            </span>
                        </td>
                        <td class="p-5 max-w-sm">
                            <span class="text-slate-450 text-xs font-medium">{{ $category->description ?: 'No description provided.' }}</span>
                        </td>
                        <td class="p-5">
                            <span class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full text-xs font-black border border-indigo-100">
                                {{ $category->menu_items_count }} dishes
                            </span>
                        </td>
                        <td class="p-5 text-right flex items-center justify-end gap-2 h-16">
                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="bg-slate-50 hover:bg-orange-50 border border-slate-100 hover:border-orange-200 text-slate-700 hover:text-orange-600 w-8 h-8 rounded-lg flex items-center justify-center transition shadow-sm" title="Edit Category">
                                <ion-icon name="create-outline" class="text-base"></ion-icon>
                            </a>
                            
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete the category &quot;{{ $category->name }}&quot;? This cannot be undone!')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-slate-50 hover:bg-rose-50 border border-slate-100 hover:border-rose-200 text-slate-500 hover:text-rose-600 w-8 h-8 rounded-lg flex items-center justify-center transition shadow-sm" title="Delete Category">
                                    <ion-icon name="trash-outline" class="text-base"></ion-icon>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-10 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <ion-icon name="journal-outline" class="text-slate-300 text-5xl mb-3"></ion-icon>
                                <p class="text-slate-500 font-extrabold text-sm">No culinary categories found</p>
                                <p class="text-slate-400 text-xs mt-1">Get started by creating a new category classification to organize dishes.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
