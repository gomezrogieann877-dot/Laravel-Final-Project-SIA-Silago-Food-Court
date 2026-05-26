@extends('layouts.app')

@section('title', 'Food Stall Orders - Silago Food Court')

@section('content')
<div class="flex justify-between items-center mb-8 flex-wrap gap-4 border-b border-slate-100 pb-5">
    <div>
         <span class="text-xs font-black uppercase tracking-wider text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-100 mb-1 inline-block">Fulfillment Board</span>
        <h1 class="text-3xl font-black text-slate-900 mt-1">
            🍳 {{ $stall->name }} Ticket Queue
        </h1>
        <p class="text-xs text-slate-400 font-semibold mt-1">Accept and track recipes requested for construction at your culinary station.</p>
    </div>
    
    <div class="flex gap-1.5 text-[10px] font-black uppercase tracking-wider bg-slate-100/80 p-1.5 rounded-2xl border border-slate-200/50">
        <a href="{{ route('merchant.orders.index') }}" class="px-4 py-2 rounded-xl transition-all {{ !$status ? 'bg-white text-slate-900 shadow-sm font-black' : 'text-slate-500 hover:text-slate-900' }}">All</a>
        <a href="{{ route('merchant.orders.index', ['status' => 'pending']) }}" class="px-4 py-2 rounded-xl transition-all {{ $status === 'pending' ? 'bg-white text-slate-900 shadow-sm font-black' : 'text-slate-500 hover:text-slate-900' }}">Pending</a>
        <a href="{{ route('merchant.orders.index', ['status' => 'preparing']) }}" class="px-4 py-2 rounded-xl transition-all {{ $status === 'preparing' ? 'bg-white text-slate-900 shadow-sm font-black' : 'text-slate-500 hover:text-slate-900' }}">Preparing</a>
        <a href="{{ route('merchant.orders.index', ['status' => 'ready']) }}" class="px-4 py-2 rounded-xl transition-all {{ $status === 'ready' ? 'bg-white text-slate-900 shadow-sm font-black' : 'text-slate-500 hover:text-slate-900' }}">Ready</a>
        <a href="{{ route('merchant.orders.index', ['status' => 'completed']) }}" class="px-4 py-2 rounded-xl transition-all {{ $status === 'completed' ? 'bg-white text-slate-900 shadow-sm font-black' : 'text-slate-500 hover:text-slate-900' }}">Completed</a>
    </div>
</div>

<div class="space-y-6">
    @forelse($orders as $order)
        <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm hover:border-emerald-200 transition duration-300">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 border-b border-dashed border-slate-200 pb-5 mb-5">
                <div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('merchant.orders.show', $order->id) }}" class="font-mono font-black text-lg text-emerald-700 hover:underline">
                            {{ $order->order_number }}
                        </a>
                        <span class="text-[9px] px-3 py-1 rounded-full font-black uppercase tracking-wider border {{
                            $order->status === 'completed' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' :
                            ($order->status === 'ready' ? 'bg-amber-50 text-amber-800 border-amber-200' :
                            ($order->status === 'preparing' ? 'bg-blue-50 text-blue-800 border-blue-200' : 'bg-slate-50 text-slate-500 border-slate-200/50'))
                        }}">
                            {{ $order->status }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 font-semibold mt-1">
                        Diner Profile: <strong class="text-slate-900 font-extrabold">{{ $order->user->name }} ({{ $order->user->phone ?: 'N/A' }})</strong> | Placed: {{ $order->created_at->format('M d, Y h:i A') }}
                    </p>
                </div>

                <!-- Action button to advance the status -->
                <div class="flex items-center gap-2">
                    <form action="{{ route('merchant.orders.update-status', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        
                        @if($order->status === 'pending')
                            <input type="hidden" name="status" value="preparing" />
                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black uppercase tracking-wider px-5 py-3 rounded-2xl shadow-md transition flex items-center gap-1.5 active:translate-y-px">
                                <ion-icon name="restaurant-outline" class="text-sm"></ion-icon>
                                Begin Preparing
                            </button>
                        @elseif($order->status === 'preparing')
                            <input type="hidden" name="status" value="ready" />
                            <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white text-xs font-black uppercase tracking-wider px-5 py-3 rounded-2xl shadow-md transition flex items-center gap-1.5 active:translate-y-px">
                                <ion-icon name="notifications-outline" class="text-sm"></ion-icon>
                                Signal Ready
                            </button>
                        @elseif($order->status === 'ready')
                            <input type="hidden" name="status" value="completed" />
                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black uppercase tracking-wider px-5 py-3 rounded-2xl shadow-md transition flex items-center gap-1.5 active:translate-y-px">
                                <ion-icon name="checkmark-circle-outline" class="text-sm"></ion-icon>
                                Fulfill / Complete
                            </button>
                        @endif
                    </form>

                    @if(in_array($order->status, ['pending', 'preparing', 'ready']))
                        <form action="{{ route('merchant.orders.update-status', $order->id) }}" method="POST" onsubmit="return confirm('Cancel preparing this ticket?')" class="inline">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="cancelled" />
                            <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-black uppercase tracking-wider px-4 py-3 rounded-xl transition">
                                Reject
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Isolated items listing belonging to this specific stall -->
            <div class="bg-emerald-50/40 p-4 rounded-2xl border border-emerald-100/50 space-y-3.5 text-xs mb-5">
                <div class="flex items-center justify-between border-b border-emerald-100 pb-2 mb-2 relational-header">
                    <span class="text-[9px] font-black uppercase tracking-widest text-emerald-800 block">Recipes to cook for your Stall</span>
                    <span class="text-[9px] font-black text-emerald-700 bg-emerald-100/60 px-2 py-0.5 rounded-full uppercase font-mono">Authentic</span>
                </div>
                
                @php $myItemsCount = 0; @endphp
                @foreach($order->items as $item)
                    @if($item->menuItem && $item->menuItem->food_stall_id === $stall->id)
                        @php $myItemsCount++; @endphp
                        <div class="flex justify-between items-center pt-2 border-t border-slate-100 first:pt-0 first:border-0 flex-wrap sm:flex-nowrap gap-3">
                            <div class="flex items-center gap-3">
                                <!-- Interactive Lightbox Trigger Image -->
                                <div class="product-image-trigger w-12 h-12 rounded-xl border border-slate-200/60 shadow-sm shrink-0 overflow-hidden relative group cursor-zoom-in flex items-center justify-center bg-white"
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

                                <div>
                                    <strong class="text-slate-900 text-sm font-black">{{ $item->name }}</strong>
                                    <span class="text-emerald-600 font-extrabold ml-2 text-xs">x{{ $item->quantity }}</span>
                                    @if($item->special_instructions)
                                        <span class="block mt-1 bg-white border border-slate-100 p-2 rounded-xl text-[10px] inline-block font-semibold italic text-slate-500">💡 Instruction: "{{ $item->special_instructions }}"</span>
                                    @endif
                                </div>
                            </div>
                            <span class="font-extrabold text-slate-800 text-sm">₱{{ number_format($item->price * $item->quantity, 2) }}</span>
                        </div>
                    @endif
                @endforeach
            </div>

            <!-- Bottom metadata parameters -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center text-xs text-slate-500 font-semibold gap-3">
                <div class="flex gap-4 flex-wrap">
                    <p>Preference: <span class="text-slate-900 uppercase font-black">{{ $order->order_type }}</span> {{ $order->table_number ? "({$order->table_number})" : "" }}</p>
                    <p>Payment: <span class="text-slate-905 uppercase font-black">{{ $order->payment_method }}</span> ({{ $order->payment_status }})</p>
                </div>
                <div class="text-right">
                    <span class="text-slate-400 block text-[9px] uppercase tracking-wider mb-0.5">Your Stall Total</span>
                    <strong class="text-base font-black text-emerald-600">₱{{ number_format($order->items->where('menuItem.food_stall_id', $stall->id)->sum(fn($i) => $i->price * $i->quantity), 2) }}</strong>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-20 bg-white rounded-3xl border border-slate-100">
            <div class="w-16 h-16 bg-slate-50 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                🥘
            </div>
            <h2 class="font-bold text-slate-900 text-base">All clear!</h2>
            <p class="text-sm text-slate-500 mt-1">There are no cooking tickets queued for your food stall under this tab.</p>
        </div>
    @endforelse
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
