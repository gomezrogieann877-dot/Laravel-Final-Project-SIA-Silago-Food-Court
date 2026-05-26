@extends('layouts.app')

@section('title', 'Order Tracker - Silago Food Court')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-8 flex-wrap gap-4">
        <h1 class="text-3xl font-black text-slate-900 flex items-center gap-2">
            ⏳ Real-Time Order Tracker
        </h1>
        <a href="{{ route('customer.orders') }}" class="text-xs font-black uppercase tracking-wider text-orange-600 bg-orange-50 hover:bg-orange-100 px-5 py-3 rounded-2xl transition border border-orange-100">
            All My Orders
        </a>
    </div>

    <!-- Live progress timeline status Card -->
    <div class="bg-slate-900 text-white rounded-3xl p-6 md:p-8 shadow-xl mb-8 border border-slate-800 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-orange-600/10 rounded-full blur-3xl pointer-events-none"></div>
        
        <div class="flex justify-between items-start flex-wrap gap-4 border-b border-slate-800 pb-5 mb-5 relative z-10">
            <div>
                <span class="text-[9px] font-black uppercase tracking-widest text-slate-400 block">Order Reference No</span>
                <p class="font-mono text-xl font-black tracking-tight text-white mt-1">{{ $order->order_number }}</p>
            </div>
            <div class="text-left sm:text-right">
                <span class="text-[9px] font-black uppercase tracking-widest text-slate-400 block">Receipt Date & Time</span>
                <p class="text-sm font-bold text-slate-200 mt-1">{{ $order->created_at->format('M d, Y h:i A') }}</p>
            </div>
        </div>

        <!-- Horizontal progress timeline visualizer -->
        <div class="relative py-8 z-10">
            <div class="absolute top-1/2 left-6 right-6 h-1 bg-slate-800 -translate-y-1/2 z-0 rounded"></div>
            <div 
                class="absolute top-1/2 left-6 h-1 bg-orange-500 -translate-y-1/2 z-0 rounded transition-all duration-700"
                style="width: {{ 
                    $order->status === 'pending' ? '0%' : 
                    ($order->status === 'preparing' ? '33%' : 
                    ($order->status === 'ready' ? '66%' : '100%')) 
                }};"
            ></div>

            <div class="relative z-10 flex justify-between text-center">
                <!-- Step 1: Pending -->
                <div class="flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-black text-xs bg-orange-600 border-4 border-orange-950 text-white shadow-md">
                        1
                    </div>
                    <span class="text-[10px] uppercase font-black tracking-widest mt-3 text-slate-200">Pending</span>
                </div>

                <!-- Step 2: Preparing -->
                <div class="flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-black text-xs {{ in_array($order->status, ['preparing', 'ready', 'completed']) ? 'bg-orange-600 border-4 border-orange-950 text-white' : 'bg-slate-800 border-4 border-slate-900 text-slate-500' }} shadow-md">
                        2
                    </div>
                    <span class="text-[10px] uppercase font-black tracking-widest mt-3 {{ in_array($order->status, ['preparing', 'ready', 'completed']) ? 'text-slate-200' : 'text-slate-500' }}">Preparing</span>
                </div>

                <!-- Step 3: Ready for claim -->
                <div class="flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-black text-xs {{ in_array($order->status, ['ready', 'completed']) ? 'bg-orange-600 border-4 border-orange-950 text-white' : 'bg-slate-800 border-4 border-slate-900 text-slate-500' }} shadow-md">
                        3
                    </div>
                    <span class="text-[10px] uppercase font-black tracking-widest mt-3 {{ in_array($order->status, ['ready', 'completed']) ? 'text-slate-200' : 'text-slate-500' }}">Ready</span>
                </div>

                <!-- Step 4: Served / Completed -->
                <div class="flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-black text-xs {{ $order->status === 'completed' ? 'bg-emerald-600 border-4 border-emerald-950 text-white' : 'bg-slate-800 border-4 border-slate-900 text-slate-500' }} shadow-md">
                        4
                    </div>
                    <span class="text-[10px] uppercase font-black tracking-widest mt-3 {{ $order->status === 'completed' ? 'text-emerald-400' : 'text-slate-500' }}">Served</span>
                </div>
            </div>
        </div>

        <div class="mt-6 bg-slate-800/60 p-5 rounded-2xl border border-slate-850 text-center text-sm font-semibold text-slate-200">
            @if($order->status === 'pending')
                ⏳ The food court is reviewing your checkout. Food merchants will accept and prepare it shortly.
            @elseif($order->status === 'preparing')
                🔥 Chefs are in the kitchen cooking up your delicious comfort food specialities!
            @elseif($order->status === 'ready')
                🎉 Your meal is ready! Head over to the food stalls to claim your warm dishes.
            @elseif($order->status === 'completed')
                ✅ Yum! Your order is fully complete. Thank you for dining with us!
            @else
                ❌ This order has been cancelled.
            @endif
        </div>
    </div>

    <!-- Details breakdown Card -->
    <div class="bg-white border border-slate-100 rounded-3xl p-6 md:p-8 shadow-sm">
        <h2 class="font-extrabold text-slate-900 text-base mb-5 pb-3 border-b">Detailed Receipt Order Summary</h2>
        <div class="space-y-4 mb-6">
            @foreach($order->items as $item)
                <div class="flex justify-between items-center text-sm pt-3 border-t border-slate-100/60 first:pt-0 first:border-0 flex-wrap sm:flex-nowrap gap-3">
                    <div class="flex items-center gap-3">
                        @if($item->menuItem)
                            <!-- Thumbnail Trigger with Zoom & Eye Icon overlay -->
                            <div class="product-image-trigger w-12 h-12 bg-white rounded-xl border border-slate-200/50 flex-shrink-0 flex items-center justify-center relative group cursor-zoom-in shadow-sm overflow-hidden"
                                 data-name="{{ $item->name }}"
                                 data-image="@if($item->menuItem->image_path && (str_starts_with($item->menuItem->image_path, 'data:') || str_starts_with($item->menuItem->image_path, 'http:') || str_starts_with($item->menuItem->image_path, 'https:'))){{ $item->menuItem->image_path }}@else{{ asset('storage/' . ($item->menuItem->image_path ?: 'menu/default.jpg')) }}@endif"
                                 data-stall="{{ $item->menuItem->stall ? $item->menuItem->stall->name : 'Silago Food Court' }}"
                                 data-category="{{ $item->menuItem->category ? $item->menuItem->category->name : 'Specialty' }}"
                                 data-price="₱{{ number_format($item->price, 2) }}"
                                 data-desc="{{ $item->menuItem->description }}"
                                 onclick="showProductModal(this)"
                            >
                                @if($item->menuItem->image_path && (str_starts_with($item->menuItem->image_path, 'data:') || str_starts_with($item->menuItem->image_path, 'http:') || str_starts_with($item->menuItem->image_path, 'https:')))
                                    <img src="{{ $item->menuItem->image_path }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-300" referrerPolicy="no-referrer" />
                                @else
                                    <img src="{{ asset('storage/' . ($item->menuItem->image_path ?: 'menu/default.jpg')) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-300" referrerPolicy="no-referrer" />
                                @endif
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center text-white">
                                    <ion-icon name="eye" class="text-white text-base"></ion-icon>
                                </div>
                            </div>
                        @else
                            <div class="w-12 h-12 rounded-xl shrink-0 flex items-center justify-center bg-slate-100 text-slate-400 text-base border border-slate-200/20">
                                <ion-icon name="fast-food-outline" class="text-lg"></ion-icon>
                            </div>
                        @endif

                        <div>
                            <span class="font-black text-slate-900 leading-tight block">{{ $item->name }}</span>
                            <span class="text-orange-600 font-extrabold text-[11px] block mt-0.5">x{{ $item->quantity }} • ₱{{ number_format($item->price, 2) }}</span>
                            @if($item->special_instructions)
                                <p class="text-[10px] text-slate-400 font-semibold italic mt-1 bg-slate-50 border border-slate-100 rounded-lg px-2.5 py-1 inline-block">Instruction: "{{ $item->special_instructions }}"</p>
                            @endif
                        </div>
                    </div>
                    <span class="font-black text-slate-900">₱{{ number_format($item->price * $item->quantity, 2) }}</span>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-2 gap-6 text-xs border-t border-slate-100 pt-5 text-slate-500 font-semibold">
            <div>
                <p class="text-[10px] uppercase font-black tracking-widest text-slate-400 mb-1">Service Preference</p>
                <p class="font-bold text-slate-950 uppercase text-xs">{{ $order->order_type }}</p>
                @if($order->table_number)
                    <span class="inline-block mt-1 text-[10px] text-orange-600 font-extrabold bg-orange-50 px-2 py-0.5 rounded-full border border-orange-100">Spot Table: {{ $order->table_number }}</span>
                @endif
            </div>
            <div>
                <p class="text-[10px] uppercase font-black tracking-widest text-slate-400 mb-1">Invoice Status</p>
                <p class="font-bold text-slate-950 uppercase text-xs">Method: {{ $order->payment_method }}</p>
                <span class="inline-block mt-1 text-[10px] font-black uppercase text-emerald-600 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-100">{{ $order->payment_status }}</span>
            </div>
        </div>

        <div class="border-t border-slate-100 mt-6 pt-5 flex justify-between items-center font-black text-slate-950 text-base">
            <span>Total Bill Amount</span>
            <span class="text-orange-600 text-lg">₱{{ number_format($order->total_amount, 2) }}</span>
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
                    <h2 id="modal-title" class="text-2xl font-black text-slate-900 tracking-tight"></h2>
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
