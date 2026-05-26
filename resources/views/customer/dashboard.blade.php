@extends('layouts.app')

@section('title', 'Customer Dashboard | Silago Food Court')

@section('content')
<div class="space-y-8">
    <!-- Header Welcome deck -->
    <div class="relative bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 rounded-3xl overflow-hidden shadow-xl p-8 sm:p-10 text-white border border-slate-700/50">
        <!-- Background graphics -->
        <div class="absolute inset-0 bg-cover bg-center opacity-10 pointer-events-none" style="background-image: url('https://thelibrary.mgmresorts.com/transform/YHSMMAM581F21w9Q/mgm-grand-restaurants-food-court-architecture-exterior-01.jpg')"></div>
        <div class="absolute -right-16 -bottom-16 w-64 h-64 bg-orange-600/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="bg-orange-500/20 text-orange-400 text-[10px] uppercase font-black tracking-widest px-3 py-1 rounded-full border border-orange-500/30">
                        Customer Portal
                    </span>
                    @if($user->table_number)
                        <span class="bg-emerald-500/20 text-emerald-400 text-[10px] uppercase font-black tracking-widest px-3 py-1 rounded-full border border-emerald-500/30">
                            Table #{{ $user->table_number }}
                        </span>
                    @endif
                </div>
                <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white mb-2 leading-none">
                    Mabuhay, <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-amber-300">{{ $user->name }}</span>!
                </h1>
                <p class="text-slate-300 text-xs sm:text-sm max-w-xl font-medium">
                    Welcome back to Silago Food Court. Ready to indulge in some authentic culinary delights? Discover available stalls, keep track of order statuses, or reorder your ultimate favorites.
                </p>
            </div>
            
            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="{{ route('customer.stalls') }}" class="px-5 py-3.5 bg-orange-600 hover:bg-orange-500 text-white text-xs font-black uppercase tracking-wider rounded-2xl shadow-lg shadow-orange-600/20 transition flex items-center justify-center gap-2">
                    <ion-icon name="restaurant" class="text-lg"></ion-icon>
                    Browse Menu Catalog
                </a>
                <a href="{{ route('customer.cart.index') }}" class="px-5 py-3.5 bg-white/10 hover:bg-white/15 text-white text-xs font-bold uppercase tracking-wider rounded-2xl border border-white/10 transition flex items-center justify-center gap-2">
                    <ion-icon name="cart" class="text-lg text-orange-400"></ion-icon>
                    Review My Basket
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Dashboard Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Stat Card 1 -->
        <div class="bg-white p-6 rounded-3xl border border-orange-100/50 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0">
                <ion-icon name="journal-outline" class="text-2xl"></ion-icon>
            </div>
            <div>
                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Total Bookings</span>
                <p class="text-2xl font-black text-slate-900 mt-0.5 leading-none">{{ $totalOrdersCount }}</p>
            </div>
        </div>

        <!-- Stat Card 2 -->
        <div class="bg-white p-6 rounded-3xl border border-orange-100/50 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 relative">
                <ion-icon name="time-outline" class="text-2xl"></ion-icon>
                @if($activeOrders->count() > 0)
                    <span class="absolute top-1 right-1 w-2.5 h-2.5 bg-rose-500 rounded-full animate-ping"></span>
                    <span class="absolute top-1 right-1 w-2.5 h-2.5 bg-rose-500 rounded-full"></span>
                @endif
            </div>
            <div>
                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Ongoing Kitchens</span>
                <p class="text-2xl font-black text-slate-900 mt-0.5 leading-none">{{ $activeOrders->count() }}</p>
            </div>
        </div>

        <!-- Stat Card 3 -->
        <div class="bg-white p-6 rounded-3xl border border-orange-100/50 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <ion-icon name="checkmark-circle-outline" class="text-2xl"></ion-icon>
            </div>
            <div>
                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Completed Orders</span>
                <p class="text-2xl font-black text-slate-900 mt-0.5 leading-none">{{ $completedOrdersCount }}</p>
            </div>
        </div>

        <!-- Stat Card 4 -->
        <div class="bg-white p-6 rounded-3xl border border-orange-100/50 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <span class="text-base font-black">₱</span>
            </div>
            <div>
                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Total Spent</span>
                <p class="text-2xl font-black text-slate-900 mt-0.5 leading-none font-mono">₱{{ number_format($totalSpent, 2) }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Main Left Segment -->
        <div class="lg:col-span-8 space-y-8">
            
            <!-- Realtime Ongoing Orders section -->
            <div class="bg-white rounded-[2rem] border border-orange-100/40 p-6 sm:p-8 shadow-sm">
                <div class="flex items-center justify-between border-b pb-4 mb-6">
                    <div>
                        <h2 class="text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-orange-600"></span>
                            Live Order Trackers
                        </h2>
                        <p class="text-[10px] text-slate-400 font-bold uppercase mt-1">Real-time update stream from our food court stalls</p>
                    </div>
                    <span class="text-xs font-black text-orange-600 bg-orange-50 px-3 py-1 rounded-full uppercase tracking-wider">
                        Active Kitchens
                    </span>
                </div>

                @forelse($activeOrders as $order)
                    <div class="bg-slate-50/50 border border-slate-100 rounded-3xl p-5 mb-5 last:mb-0 transition hover:bg-slate-50">
                        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-4">
                            <div>
                                <div class="flex items-center gap-2.5">
                                    <strong class="text-slate-900 text-sm font-black">{{ $order->order_number }}</strong>
                                    <span class="px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase inline-block bg-orange-100 text-orange-800 border border-orange-200">
                                        {{ $order->order_type }}
                                    </span>
                                </div>
                                <p class="text-[10px] text-slate-400 font-semibold mt-1">Ordered at {{ $order->created_at->format('h:i A') }} • Table preference: {{ $order->table_number ?: 'None specified' }}</p>
                            </div>
                            <div class="flex items-center justify-between sm:justify-end gap-4">
                                <span class="text-sm font-black text-slate-900 font-mono">₱{{ number_format($order->total_amount, 2) }}</span>
                                <a href="{{ route('customer.orders.show', $order->id) }}" class="px-4 py-2 bg-slate-900 text-white text-[10px] font-black uppercase tracking-wider rounded-xl hover:bg-orange-600 transition flex items-center gap-1">
                                    Track Live <ion-icon name="arrow-forward"></ion-icon>
                                </a>
                            </div>
                        </div>

                        <!-- Beautiful Process Step tracker visual -->
                        <div class="mt-5 relative">
                            <!-- Process Line -->
                            <div class="absolute top-4 left-0 right-0 h-0.5 bg-slate-200 z-0"></div>
                            
                            @php
                                $statusSteps = ['pending', 'preparing', 'ready', 'completed'];
                                $currentStatusIndex = array_search($order->status, $statusSteps);
                            @endphp

                            <div class="relative z-10 flex justify-between">
                                <!-- Step 1: Pending -->
                                <div class="flex flex-col items-center">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs @if($currentStatusIndex >= 0) bg-orange-600 text-white shadow-lg shadow-orange-500/20 @else bg-slate-200 text-slate-400 @endif font-black">
                                        @if($currentStatusIndex > 0)
                                            <ion-icon name="checkmark-outline" class="text-base font-bold"></ion-icon>
                                        @else
                                            1
                                        @endif
                                    </div>
                                    <span class="text-[9px] uppercase tracking-wider font-extrabold mt-2 @if($currentStatusIndex >= 0) text-orange-600 @else text-slate-400 @endif">Pending</span>
                                </div>

                                <!-- Step 2: Preparing -->
                                <div class="flex flex-col items-center">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs @if($currentStatusIndex >= 1) bg-orange-600 text-white shadow-lg shadow-orange-500/20 @else bg-slate-200 text-slate-400 @endif font-black">
                                        @if($currentStatusIndex > 1)
                                            <ion-icon name="checkmark-outline" class="text-base font-bold"></ion-icon>
                                        @else
                                            2
                                        @endif
                                    </div>
                                    <span class="text-[9px] uppercase tracking-wider font-extrabold mt-2 @if($currentStatusIndex >= 1) text-orange-600 @else text-slate-400 @endif">Preparing</span>
                                </div>

                                <!-- Step 3: Ready -->
                                <div class="flex flex-col items-center">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs @if($currentStatusIndex >= 2) bg-emerald-600 text-white shadow-lg shadow-emerald-500/20 @else bg-slate-200 text-slate-400 @endif font-black">
                                        @if($currentStatusIndex > 2)
                                            <ion-icon name="checkmark-outline" class="text-base font-bold"></ion-icon>
                                        @else
                                            3
                                        @endif
                                    </div>
                                    <span class="text-[9px] uppercase tracking-wider font-extrabold mt-2 @if($currentStatusIndex >= 2) text-emerald-600 @else text-slate-400 @endif">Ready</span>
                                </div>

                                <!-- Step 4: Finished -->
                                <div class="flex flex-col items-center">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs @if($currentStatusIndex >= 3) bg-slate-900 text-white @else bg-slate-200 text-slate-400 @endif font-black">
                                        4
                                    </div>
                                    <span class="text-[9px] uppercase tracking-wider font-extrabold mt-2 @if($currentStatusIndex >= 3) text-slate-800 @else text-slate-400 @endif">Claimed</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center">
                        <div class="w-16 h-16 bg-slate-50 border border-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400">
                            <ion-icon name="restaurant" class="text-2xl"></ion-icon>
                        </div>
                        <h3 class="text-sm font-black text-slate-800">No ongoing active orders</h3>
                        <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto font-medium">Head over to dynamic food stalls and construct your delectable meal baskets to trace them here!</p>
                        <a href="{{ route('customer.stalls') }}" class="inline-block mt-4 text-xs font-black uppercase tracking-wider bg-orange-600 text-white px-5 py-2.5 rounded-xl hover:bg-orange-500 transition shadow-md shadow-orange-600/10">
                            Select Food Stall
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- Fast-Add Reorder Favorites Panel -->
            <div class="bg-white rounded-[2rem] border border-orange-100/40 p-6 sm:p-8 shadow-sm">
                <div>
                    <h2 class="text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                        <ion-icon name="heart" class="text-rose-500"></ion-icon>
                        My Favorite Delicacies
                    </h2>
                    <p class="text-[10px] text-slate-400 font-bold uppercase mt-1 mb-6">Culinary specialties you order most frequently. Order again with one click!</p>
                </div>

                @if($favoriteItems->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        @foreach($favoriteItems as $item)
                            <div class="border border-slate-100 rounded-2xl p-4 flex gap-4 bg-slate-50/20 hover:bg-amber-50/10 transition group">
                                <!-- Interactive Lightbox Trigger Image -->
                                <div class="product-image-trigger w-16 h-16 rounded-xl border border-slate-200/60 shadow-sm shrink-0 overflow-hidden relative group cursor-zoom-in flex items-center justify-center bg-white"
                                     data-name="{{ $item->name }}"
                                     data-image="@if($item->image_path && (str_starts_with($item->image_path, 'data:') || str_starts_with($item->image_path, 'http:') || str_starts_with($item->image_path, 'https:'))){{ $item->image_path }}@else{{ asset('storage/' . ($item->image_path ?: 'menu/default.jpg')) }}@endif"
                                     data-stall="{{ $item->stall_name }}"
                                     data-category="{{ $item->category_name ?: 'Specialty' }}"
                                     data-price="₱{{ number_format($item->price, 2) }}"
                                     data-desc="One of your top rated tastes at local food courts."
                                     onclick="showProductModal(this)"
                                >
                                    @if($item->image_path && (str_starts_with($item->image_path, 'data:') || str_starts_with($item->image_path, 'http:') || str_starts_with($item->image_path, 'https:')))
                                        <img src="{{ $item->image_path }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-300" referrerPolicy="no-referrer" />
                                    @else
                                        <img src="{{ asset('storage/' . ($item->image_path ?: 'menu/default.jpg')) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-300" referrerPolicy="no-referrer" />
                                    @endif
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center text-white">
                                        <ion-icon name="eye" class="text-white text-base"></ion-icon>
                                    </div>
                                </div>

                                <div class="flex flex-col justify-between flex-grow">
                                    <div>
                                        <h4 class="font-extrabold text-sm text-slate-900 group-hover:text-orange-600 transition truncate max-w-[140px]">{{ $item->name }}</h4>
                                        <div class="flex items-center gap-1.5 mt-0.5">
                                            <span class="text-[9px] text-slate-400 font-extrabold block">{{ $item->stall_name }}</span>
                                            <span class="text-[9px] font-black text-rose-500">Ordered {{ $item->order_count }}x</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between gap-2 mt-2">
                                        <span class="font-black text-xs text-slate-800 font-mono">₱{{ number_format($item->price, 2) }}</span>
                                        
                                        <!-- One-click active add form -->
                                        <form action="{{ route('customer.cart.add', $item->menu_item_id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1" />
                                            <button type="submit" class="p-1 px-2.5 text-[10px] bg-orange-50 border border-orange-100 hover:bg-orange-600 hover:text-white rounded-lg font-black uppercase text-orange-700 tracking-wider flex items-center gap-1 transition">
                                                Reorder
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-10 text-center bg-slate-50/50 rounded-2xl border border-dashed border-slate-200">
                        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center mx-auto mb-3 text-slate-300 border shadow-sm">
                            <ion-icon name="heart-dislike" class="text-xl"></ion-icon>
                        </div>
                        <h4 class="text-xs font-black text-slate-700">No favorite dishes tracked yet</h4>
                        <p class="text-[10px] text-slate-400 mt-1 max-w-xs mx-auto">Once you complete orders, your highly purchased dishes will populate here for lightning re-orders!</p>
                    </div>
                @endif
            </div>

        </div>

        <!-- Right Sidebar Segment (Profile + Featured Stalls) -->
        <div class="lg:col-span-4 space-y-8">
            
            <!-- Quick Profile Settings Form -->
            <div class="bg-white rounded-[2rem] border border-orange-100/40 p-6 sm:p-7 shadow-sm">
                <div class="flex items-center gap-3 border-b pb-4 mb-5">
                    <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center">
                        <ion-icon name="person-circle" class="text-2xl"></ion-icon>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-slate-900 leading-tight">My Table preference</h3>
                        <p class="text-[9px] text-slate-400 font-bold uppercase mt-0.5">Contact profiles & setup</p>
                    </div>
                </div>

                <form action="{{ route('customer.profile.update') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-[10px] uppercase font-black tracking-widest text-slate-400 mb-1.5">My Full Name</label>
                        <div class="relative">
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                   class="w-full text-xs font-extrabold bg-slate-50 border border-slate-200/85 focus:border-orange-500 rounded-xl px-4 py-3 outline-none text-slate-800 group focus:ring-2 focus:ring-orange-500/15" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] uppercase font-black tracking-widest text-slate-400 mb-1.5">Phone Contact Number</label>
                        <div class="relative">
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                                   class="w-full text-xs font-extrabold bg-slate-50 border border-slate-200/85 focus:border-orange-500 rounded-xl px-4 py-3 outline-none text-slate-800 focus:ring-2 focus:ring-orange-500/15" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] uppercase font-black tracking-widest text-slate-400 mb-1.5">Preferred Table Number</label>
                        <div class="relative">
                            <input type="text" name="table_number" value="{{ old('table_number', $user->table_number) }}" placeholder="e.g. 5, A2, etc."
                                   class="w-full text-xs font-extrabold bg-slate-50 border border-slate-200/85 focus:border-orange-500 rounded-xl px-4 py-3 outline-none text-slate-800 focus:ring-2 focus:ring-orange-500/15" />
                        </div>
                        <p class="text-[9px] text-slate-400 font-medium mt-1">This table is automatically selected during Dine-in orders to save time.</p>
                    </div>

                    <button type="submit" class="w-full py-3.5 bg-slate-900 hover:bg-orange-600 hover:shadow-lg transition text-white text-[10px] font-black uppercase tracking-widest rounded-xl mt-2 flex items-center justify-center gap-1">
                        <ion-icon name="save" class="text-base"></ion-icon>
                        Apply Profile Updates
                    </button>
                </form>
            </div>

            <!-- Proactive Stall Recommendations -->
            <div class="bg-white rounded-[2rem] border border-orange-100/40 p-6 sm:p-7 shadow-sm">
                <div class="flex items-center justify-between border-b pb-4 mb-5">
                    <div>
                        <h3 class="text-sm font-black text-slate-900 leading-tight flex items-center gap-2">
                            <ion-icon name="star text-amber-500"></ion-icon>
                            Featured Stalls
                        </h3>
                        <p class="text-[9px] text-slate-400 font-bold uppercase mt-0.5">Top culinary locations</p>
                    </div>
                    <a href="{{ route('customer.stalls') }}" class="text-[10px] font-black uppercase text-orange-600 hover:underline">All</a>
                </div>

                <div class="space-y-4">
                    @foreach($featuredStalls as $stall)
                        <div class="flex items-center gap-3.5 p-2 bg-slate-50/30 hover:bg-slate-50 rounded-2xl border border-slate-100 transition">
                            <!-- Stall Thumbnail -->
                            <div class="w-12 h-12 rounded-xl bg-orange-100 overflow-hidden shrink-0 border relative">
                                @if($stall->logo_path)
                                    <img src="{{ asset('storage/' . $stall->logo_path) }}" alt="{{ $stall->name }}" class="w-full h-full object-cover" />
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-orange-600 bg-orange-50">
                                        <ion-icon name="storefront" class="text-xl"></ion-icon>
                                    </div>
                                @endif
                            </div>

                            <div class="flex-grow min-w-0">
                                <h4 class="text-xs font-black text-slate-900 truncate">{{ $stall->name }}</h4>
                                <p class="text-[9px] text-slate-400 font-semibold truncate">{{ $stall->description ?: 'Premium Gastronomic Stall Specialty' }}</p>
                            </div>

                            <a href="{{ route('customer.menu', $stall->id) }}" class="p-2 bg-white hover:bg-orange-600 hover:text-white text-slate-700 transition rounded-xl border flex items-center justify-center shrink-0">
                                <ion-icon name="arrow-forward-outline" class="text-sm"></ion-icon>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function showProductModal(trigger) {
        const name = trigger.getAttribute('data-name');
        const image = trigger.getAttribute('data-image');
        const stall = trigger.getAttribute('data-stall');
        const category = trigger.getAttribute('data-category');
        const price = trigger.getAttribute('data-price');
        const desc = trigger.getAttribute('data-desc');

        document.getElementById('modal-title').textContent = name;
        document.getElementById('modal-image').src = image;
        document.getElementById('modal-image').alt = name;
        document.getElementById('modal-stall').textContent = stall;
        document.getElementById('modal-category').textContent = category;
        document.getElementById('modal-price').textContent = price;
        document.getElementById('modal-desc').textContent = desc || 'No description provided for this culinary specialty.';

        const modal = document.getElementById('product-lightbox-modal');
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            modal.classList.add('opacity-100');
            modal.querySelector('.transform').classList.remove('scale-95');
            modal.querySelector('.transform').classList.add('scale-100');
        }, 10);
    }

    function closeProductModal() {
        const modal = document.getElementById('product-lightbox-modal');
        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0');
        modal.querySelector('.transform').classList.remove('scale-100');
        modal.querySelector('.transform').classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeProductModal();
        }
    });
</script>

<!-- Fully Functional Product Image Lightbox Modal -->
<div id="product-lightbox-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm hidden transition-all duration-300 ease-out opacity-0">
    <div class="bg-white rounded-[2rem] overflow-hidden max-w-lg w-full shadow-2xl border border-slate-100 p-0 transform scale-95 transition-all duration-300 ease-out flex flex-col relative">
        <!-- Close Button -->
        <div class="absolute top-5 right-5 z-20">
            <button onclick="closeProductModal()" class="bg-white/90 backdrop-blur w-10 h-10 rounded-full shadow-md text-slate-700 hover:text-slate-950 transition hover:bg-slate-50 flex items-center justify-center">
                <ion-icon name="close-outline" class="text-xl font-bold"></ion-icon>
            </button>
        </div>

        <!-- Image Container -->
        <div class="h-64 sm:h-72 bg-slate-100 relative overflow-hidden">
            <img id="modal-image" src="" alt="Product view" class="w-full h-full object-cover" />
            <div class="absolute bottom-4 left-4 flex gap-2">
                <span id="modal-stall" class="bg-orange-600 text-white text-[10px] font-black uppercase tracking-wider px-3 py-1.5 rounded-xl shadow border border-orange-500"></span>
                <span id="modal-category" class="bg-slate-900/85 text-white text-[10px] font-black uppercase tracking-wider px-3 py-1.5 rounded-xl shadow border border-slate-800"></span>
            </div>
        </div>

        <!-- Details -->
        <div class="p-8">
            <div class="flex justify-between items-start gap-4 border-b border-slate-100 pb-5 mb-5">
                <div>
                    <h2 id="modal-title" class="text-2xl font-black text-slate-900 tracking-tight font-sans"></h2>
                    <p class="text-[10px] text-slate-400 mt-1 font-bold uppercase tracking-wider">Silago Food Court Specialty</p>
                </div>
                <div class="text-right shrink-0">
                    <span id="modal-price" class="text-2xl font-black text-orange-600 tracking-tight font-mono"></span>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Recipe & Description</h3>
                    <p id="modal-desc" class="text-xs text-slate-600 mt-1.5 leading-relaxed font-semibold"></p>
                </div>
            </div>

            <!-- Modal Action Footer -->
            <div class="mt-8 pt-6 border-t border-slate-100">
                <button onclick="closeProductModal()" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-extrabold text-xs uppercase tracking-wider py-4 rounded-2xl shadow-lg transition flex items-center justify-center gap-1.5 shadow-orange-600/10">
                    <ion-icon name="checkmark-circle-outline" class="text-base"></ion-icon>
                    Done Viewing
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
