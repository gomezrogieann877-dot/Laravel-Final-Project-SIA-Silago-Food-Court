@extends('layouts.app')

@section('title', 'Ticket Details - Silago Food Court')

@section('content')
<div class="mb-6">
    <a href="{{ route('merchant.orders.index') }}" class="inline-flex items-center gap-1.5 text-xs font-black uppercase text-emerald-600 hover:text-emerald-700 transition">
        <ion-icon name="arrow-back-outline"></ion-icon>
        Back to Order Board
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    <!-- Left Column: Items breaking down -->
    <div class="lg:col-span-8 space-y-6">
        <div class="bg-white rounded-3xl border border-slate-100 p-6 md:p-8 shadow-sm">
            <div class="flex justify-between items-start mb-6 border-b border-dashed border-slate-150 pb-5">
                <div>
                    <span class="text-[9px] font-black uppercase tracking-wider text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-100 mb-2 inline-block">Order Receipt</span>
                    <h2 class="text-2xl font-black text-slate-900">{{ $order->order_number }}</h2>
                    <p class="text-xs text-slate-400 mt-1">Received: {{ $order->created_at->format('M d, Y h:i A') }} ({{ $order->created_at->diffForHumans() }})</p>
                </div>
                
                <span class="text-xs font-black uppercase tracking-wider px-3.5 py-1.5 rounded-full border {{
                    $order->status === 'completed' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' :
                    ($order->status === 'ready' ? 'bg-amber-50 text-amber-800 border-amber-200' :
                    ($order->status === 'preparing' ? 'bg-blue-50 text-blue-800 border-blue-200' : 'bg-slate-50 text-slate-500 border-slate-200/50'))
                }}">
                    {{ $order->status }}
                </span>
            </div>

            <!-- Merchant Items (Your Stall) -->
            <div class="space-y-4 mb-8">
                <h3 class="text-xs font-black text-emerald-800 uppercase tracking-widest bg-emerald-50 border border-emerald-100/50 p-2.5 rounded-xl flex items-center justify-between">
                    <span>🍳 Your Stall Items to prepare</span>
                    <span class="bg-emerald-600 text-white text-[10px] uppercase font-black px-2 py-0.5 rounded-full">ACTIVE</span>
                </h3>
                
                @php $myTotal = 0; @endphp
                @foreach($order->items as $item)
                    @if($item->menuItem && $item->menuItem->food_stall_id === $stallId)
                        @php $myTotal += $item->price * $item->quantity; @endphp
                        <div class="flex items-start justify-between gap-4 p-4 rounded-2xl bg-emerald-50/20 border border-emerald-100/80">
                            <div class="flex items-start gap-3">
                                <div class="product-image-trigger w-12 h-12 bg-white rounded-xl overflow-hidden border border-slate-200/50 flex-shrink-0 flex items-center justify-center relative group cursor-zoom-in shadow-sm"
                                     data-name="{{ $item->name }}"
                                     data-image="@if($item->menuItem->image_path && (str_starts_with($item->menuItem->image_path, 'data:') || str_starts_with($item->menuItem->image_path, 'http:') || str_starts_with($item->menuItem->image_path, 'https:'))){{ $item->menuItem->image_path }}@else{{ asset('storage/' . ($item->menuItem->image_path ?: 'menu/default.jpg')) }}@endif"
                                     data-stall="{{ $stall->name }}"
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
                                <div class="text-xs">
                                    <h4 class="text-sm font-black text-slate-900">{{ $item->name }}</h4>
                                    <p class="text-slate-400 mt-0.5 font-bold">Price per unit: ₱{{ number_format($item->price, 2) }}</p>
                                    @if($item->special_instructions)
                                        <div class="mt-2 bg-white border border-slate-150 py-2 px-3 rounded-xl text-[10.5px] text-slate-600 font-extrabold flex items-center gap-1.5 shadow-sm inline-block">
                                            <span class="text-emerald-500">💡</span> Special Request: <span class="italic text-slate-800">"{{ $item->special_instructions }}"</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="text-right text-xs">
                                <span class="text-emerald-600 font-black text-sm block">x{{ $item->quantity }}</span>
                                <strong class="text-slate-900 font-black text-sm block mt-1">₱{{ number_format($item->price * $item->quantity, 2) }}</strong>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            <!-- Other items (Subtle/secondary) -->
            @php $othersTotal = 0; $hasOthers = false; @endphp
            @foreach($order->items as $item)
                @if(!$item->menuItem || $item->menuItem->food_stall_id !== $stallId)
                    @php $othersTotal += $item->price * $item->quantity; $hasOthers = true; @endphp
                @endif
            @endforeach

            @if($hasOthers)
                <div class="space-y-4">
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest bg-slate-50 border border-slate-100 p-2.5 rounded-xl">
                        🏪 Diner Items ordered from other food stalls
                    </h3>
                    
                    <div class="divide-y divide-slate-100">
                        @foreach($order->items as $item)
                            @if(!$item->menuItem || $item->menuItem->food_stall_id !== $stallId)
                                <div class="py-3 flex justify-between items-center text-xs text-slate-500 opacity-65">
                                    <div class="flex items-center gap-2">
                                        <span class="text-slate-300">🍛</span>
                                        <span>
                                            <strong class="text-slate-700 font-extrabold">{{ $item->name }}</strong>
                                            <span class="ml-1 text-[10px]">by {{ $item->menuItem ? $item->menuItem->stall->name : 'Unknown Stall' }}</span>
                                        </span>
                                    </div>
                                    <div class="text-right">
                                        <span>x{{ $item->quantity }}</span>
                                        <span class="ml-3 font-semibold text-slate-750">₱{{ number_format($item->price * $item->quantity, 2) }}</span>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Right Column: Status & Customer Info -->
    <div class="lg:col-span-4 space-y-6">
        <!-- Execution Panel -->
        <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm">
            <h3 class="text-base font-black text-slate-950 mb-4">Pipeline Execution</h3>
            
            <form action="{{ route('merchant.orders.update-status', $order->id) }}" method="POST" class="space-y-3">
                @csrf
                @method('PATCH')
                
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-wider text-slate-400 mb-1.5">Set Ticket Status</label>
                    <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs font-bold focus:outline-none focus:ring-1 focus:ring-emerald-500 text-slate-900">
                        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending Prep</option>
                        <option value="preparing" {{ $order->status === 'preparing' ? 'selected' : '' }}>Preparing / In Kitchen</option>
                        <option value="ready" {{ $order->status === 'ready' ? 'selected' : '' }}>Ready for Pickup</option>
                        <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed / Served</option>
                        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled / Rejected</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-wider text-slate-400 mb-1.5">Direct Payment Status Override (Optional)</label>
                    <select name="payment_status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs font-bold focus:outline-none focus:ring-1 focus:ring-emerald-500 text-slate-900">
                        <option value="">-- No Change --</option>
                        <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pending Payment</option>
                        <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Failed / Error</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-750 text-white font-extrabold text-xs uppercase tracking-wider py-3 rounded-xl shadow transition mt-2">
                    Publish Status Update
                </button>
            </form>
        </div>

        <!-- Dinner Location & Info -->
        <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm">
            <h3 class="text-base font-black text-slate-950 mb-4">Diner Seat & Logistics</h3>
            
            <div class="space-y-4 text-xs font-semibold text-slate-600">
                <div class="flex items-start gap-3">
                    <span class="text-lg">📍</span>
                    <div>
                        <strong class="text-slate-900 font-extrabold block">Fulfillment Preference</strong>
                        <span class="text-slate-500 uppercase tracking-wide">{{ $order->order_type }}</span>
                        @if($order->table_number)
                            <span class="text-emerald-600 font-bold block mt-1 bg-emerald-50 border border-emerald-100 px-2.5 py-0.5 rounded-full inline-block">Table Number: {{ $order->table_number }}</span>
                        @endif
                    </div>
                </div>

                <div class="flex items-start gap-3 border-t border-slate-100 pt-3">
                    <span class="text-lg">💳</span>
                    <div>
                        <strong class="text-slate-900 font-extrabold block">Billing Information</strong>
                        <span class="text-slate-500 uppercase tracking-wide">{{ $order->payment_method }}</span>
                        @if($order->payment_status === 'paid')
                            <span class="text-emerald-700 font-black block mt-0.5">✓ PAID & CLEARED</span>
                        @else
                            <span class="text-amber-700 font-black block mt-0.5">⚠️ WAITING ON PAYMENT</span>
                        @endif
                    </div>
                </div>

                <div class="flex items-start gap-3 border-t border-slate-100 pt-3">
                    <span class="text-lg">👤</span>
                    <div>
                        <strong class="text-slate-900 font-extrabold block">Subscriber Profile</strong>
                        <span class="text-slate-500 block">Name: {{ $order->user->name }}</span>
                        <span class="text-slate-500 block">Email: {{ $order->user->email }}</span>
                        <span class="text-slate-500 block">Phone: {{ $order->user->phone ?: 'N/A' }}</span>
                    </div>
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
                <span id="modal-stall" class="bg-emerald-600 text-white text-[10px] font-black uppercase tracking-wider px-3 py-1.5 rounded-xl shadow border border-emerald-500"></span>
                <span id="modal-category" class="bg-slate-900/85 text-white text-[10px] font-black uppercase tracking-wider px-3 py-1.5 rounded-xl shadow border border-slate-800"></span>
            </div>
        </div>

        <!-- Details -->
        <div class="p-8">
            <div class="flex justify-between items-start gap-4 border-b border-slate-100 pb-5 mb-5">
                <div>
                    <h2 id="modal-title" class="text-2xl font-black text-slate-900 tracking-tight"></h2>
                    <p class="text-[10px] text-slate-400 mt-1 font-bold uppercase tracking-wider">Freshly Served Specialty</p>
                </div>
                <div class="text-right shrink-0">
                    <span id="modal-price" class="text-2xl font-black text-emerald-600 tracking-tight font-mono"></span>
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
                <button onclick="closeProductModal()" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs uppercase tracking-wider py-4 rounded-2xl shadow-lg transition flex items-center justify-center gap-1.5 shadow-emerald-600/10">
                    <ion-icon name="checkmark-circle-outline" class="text-base"></ion-icon>
                    Done Viewing
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
