@extends('layouts.app')

@section('title', 'Publish Specialty Dish - Silago Food Court')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <a href="{{ route('admin.menu-items.index') }}" class="text-xs font-black uppercase tracking-wider text-slate-400 hover:text-slate-800 transition flex items-center gap-1">
            <ion-icon name="arrow-back-outline"></ion-icon>
            Back to Specialties Catalog
        </a>
        <h1 class="text-3xl font-black text-slate-900 mt-3">🍔 Publish Specialty Dish</h1>
        <p class="text-xs text-slate-400 font-semibold mt-1">Configure pricing blueprints, dish ingredients details, and visuals to publish on active menus.</p>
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
        <form action="{{ route('admin.menu-items.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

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
                        <option value="" disabled selected>-- Select Stall Owner --</option>
                        @foreach($stalls as $stall)
                            <option value="{{ $stall->id }}" {{ old('food_stall_id') == $stall->id ? 'selected' : '' }}>{{ $stall->name }}</option>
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
                        <option value="" disabled selected>-- Select Category --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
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
                    value="{{ old('name') }}" 
                    required 
                    placeholder="e.g. Traditional Pork Adobo"
                    class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-semibold text-slate-900 transition"
                >
            </div>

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
                        value="{{ old('price') }}" 
                        required 
                        placeholder="150.00"
                        class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl pl-8 pr-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-mono font-black text-slate-900 transition"
                    >
                </div>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Ingredients & Recipe Description</label>
                <textarea 
                    name="description" 
                    id="description" 
                    rows="3" 
                    placeholder="Describe main ingredients, food presentation highlights..."
                    class="w-full bg-slate-50 border border-slate-200 outline-none rounded-2xl px-4 py-3 text-sm focus:ring-1 focus:ring-orange-500 font-semibold text-slate-900 transition"
                >{{ old('description') }}</textarea>
            </div>

            <!-- Upload Field with drag/drop note -->
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Recipe Photo & Preview</label>
                
                <div class="relative min-h-[220px]">
                    <!-- File input element, absolute/invisible overlay when placeholder is active -->
                    <input 
                        type="file" 
                        name="image" 
                        id="image" 
                        accept="image/*"
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20"
                        onchange="previewImage(this)"
                    >

                    <!-- Drop area / Placeholder -->
                    <div id="upload-placeholder" class="border-2 border-dashed border-slate-200 hover:border-orange-400 rounded-3xl p-8 text-center transition relative bg-slate-50 flex flex-col items-center justify-center min-h-[220px] pointer-events-none z-10">
                        <div class="text-3xl mb-2 flex items-center justify-center">
                            <ion-icon name="restaurant-outline" class="text-orange-500 animate-bounce"></ion-icon>
                        </div>
                        <p class="text-xs font-black text-slate-900">Choose file or drag and drop here</p>
                        <p class="text-[10px] text-slate-400 mt-1.5 font-semibold">Supports JPEG, PNG, JPG, WEBP, or SVG up to 2MB (Saved directly to DB)</p>
                    </div>

                    <!-- Beautiful live preview card -->
                    <div id="image-preview-card" class="hidden border border-slate-100 rounded-3xl overflow-hidden shadow-sm relative bg-white flex flex-col justify-between min-h-[220px] z-30">
                        <div class="h-44 bg-slate-100 relative overflow-hidden flex items-center justify-center">
                            <img id="preview-img" src="" alt="Recipe preview" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/50 to-transparent"></div>
                            
                            <!-- Remove button inside preview -->
                            <button type="button" onclick="clearImage()" class="absolute top-4 right-4 bg-rose-500 hover:bg-rose-600 text-white p-2.5 rounded-2xl shadow-lg transition-all duration-300 hover:scale-110 flex items-center justify-center border border-rose-400/40 cursor-pointer">
                                <ion-icon name="trash-outline" class="text-base"></ion-icon>
                            </button>
                        </div>
                        <div class="p-4 bg-slate-50/50 border-t border-slate-100 flex justify-between items-center text-xs">
                            <div class="min-w-0 flex-1 pr-4">
                                <p id="preview-filename" class="font-black text-slate-800 truncate">recipe_photo.jpg</p>
                                <p id="preview-filesize" class="text-[10px] text-slate-400 font-bold mt-0.5">1.2 MB</p>
                            </div>
                            <span class="bg-emerald-50 text-emerald-700 text-[10px] font-black uppercase tracking-wider px-3 py-1 rounded-full border border-emerald-200 shrink-0">Ready To Upload</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions row -->
            <div class="pt-5 border-t border-slate-100 flex justify-end gap-3 font-black text-xs uppercase tracking-wider">
                <a href="{{ route('admin.menu-items.index') }}" class="px-5 py-3.5 rounded-2xl border border-slate-200 text-slate-500 hover:text-slate-800 hover:bg-slate-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-3.5 rounded-2xl bg-orange-500 hover:bg-orange-600 text-white shadow-md shadow-orange-500/10 hover:shadow-orange-500/25 transition">
                    Publish Specialty Dish
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(input) {
        const file = input.files[0];
        const placeholder = document.getElementById('upload-placeholder');
        const card = document.getElementById('image-preview-card');
        const previewImg = document.getElementById('preview-img');
        const filename = document.getElementById('preview-filename');
        const filesize = document.getElementById('preview-filesize');
        const fileInputEl = document.getElementById('image');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                filename.textContent = file.name;
                
                // Format file size nicely
                let sizeStr = (file.size / 1024).toFixed(1) + ' KB';
                if (file.size > 1048576) {
                    sizeStr = (file.size / 1048576).toFixed(1) + ' MB';
                }
                filesize.textContent = sizeStr;

                // Toggle visibility: Hide upload placeholder, show review card
                placeholder.classList.add('hidden');
                card.classList.remove('hidden');

                // Shift input interactive state off overlay so click is not triggered unless resetting
                fileInputEl.classList.remove('z-20');
                fileInputEl.classList.add('z-0', 'pointer-events-none');
            }
            reader.readAsDataURL(file);
        }
    }

    function clearImage() {
        const input = document.getElementById('image');
        const placeholder = document.getElementById('upload-placeholder');
        const card = document.getElementById('image-preview-card');
        const previewImg = document.getElementById('preview-img');

        // Reset the input values
        input.value = '';
        previewImg.src = '';
        
        // Toggle view container visibilities back
        card.classList.add('hidden');
        placeholder.classList.remove('hidden');

        // Restore input clickable pointer-events overlay
        input.classList.remove('z-0', 'pointer-events-none');
        input.classList.add('z-20');
    }

    // Enhance drag and drop border layout highlights on the upload container
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('image');
        const placeholder = document.getElementById('upload-placeholder');

        if (fileInput && placeholder) {
            fileInput.addEventListener('dragenter', function() {
                placeholder.classList.remove('border-slate-200', 'bg-slate-50');
                placeholder.classList.add('border-orange-500', 'bg-orange-50/40');
            });

            fileInput.addEventListener('dragleave', function() {
                placeholder.classList.add('border-slate-200', 'bg-slate-50');
                placeholder.classList.remove('border-orange-500', 'bg-orange-50/40');
            });

            fileInput.addEventListener('drop', function() {
                placeholder.classList.add('border-slate-200', 'bg-slate-50');
                placeholder.classList.remove('border-orange-500', 'bg-orange-50/40');
            });
        }
    });
</script>
@endsection
