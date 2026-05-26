@extends('layouts.app')

@section('title', 'Kitchen Tickets Queue - Silago Food Court')

@section('content')
<div class="flex justify-between items-center mb-8 flex-wrap gap-4 border-b border-slate-100 pb-5">
    <div>
        <h1 class="text-3xl font-black text-slate-900">
            🍔 Kitchen Tickets Fulfillment Queue
        </h1>
        <p class="text-xs text-slate-400 font-semibold mt-1">Live fulfillment statuses and pipeline actions for diner cooking orders.</p>
    </div>
    
    <div class="flex gap-1.5 text-[10px] font-black uppercase tracking-wider bg-slate-100/80 p-1.5 rounded-2xl border border-slate-200/50">
        <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 rounded-xl transition-all {{ !$status ? 'bg-white text-slate-900 shadow-sm font-black' : 'text-slate-500 hover:text-slate-900' }}">All</a>
        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="px-4 py-2 rounded-xl transition-all {{ $status === 'pending' ? 'bg-white text-slate-900 shadow-sm font-black' : 'text-slate-500 hover:text-slate-900' }}">Pending</a>
        <a href="{{ route('admin.orders.index', ['status' => 'preparing']) }}" class="px-4 py-2 rounded-xl transition-all {{ $status === 'preparing' ? 'bg-white text-slate-900 shadow-sm font-black' : 'text-slate-500 hover:text-slate-900' }}">Preparing</a>
        <a href="{{ route('admin.orders.index', ['status' => 'ready']) }}" class="px-4 py-2 rounded-xl transition-all {{ $status === 'ready' ? 'bg-white text-slate-900 shadow-sm font-black' : 'text-slate-500 hover:text-slate-900' }}">Ready</a>
        <a href="{{ route('admin.orders.index', ['status' => 'completed']) }}" class="px-4 py-2 rounded-xl transition-all {{ $status === 'completed' ? 'bg-white text-slate-900 shadow-sm font-black' : 'text-slate-500 hover:text-slate-900' }}">Completed</a>
    </div>
</div>

<div class="space-y-6">
    @forelse($orders as $order)
        <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm hover:border-orange-200 transition duration-300">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 border-b border-dashed border-slate-200 pb-5 mb-5">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="font-mono font-black text-lg text-slate-900">{{ $order->order_number }}</span>
                        <span class="text-[9px] px-3 py-1 rounded-full font-black uppercase tracking-wider border {{
                            $order->status === 'completed' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' :
                            ($order->status === 'ready' ? 'bg-amber-50 text-amber-800 border-amber-200' :
                            ($order->status === 'preparing' ? 'bg-blue-50 text-blue-800 border-blue-200' : 'bg-slate-50 text-slate-500 border-slate-200/50'))
                        }}">
                            {{ $order->status }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 font-semibold mt-1">
                        Diner: <strong class="text-slate-900 font-extrabold">{{ $order->user->name }} ({{ $order->user->phone ?: 'N/A' }})</strong> | Ordered: {{ $order->created_at->format('M d, Y h:i A') }}
                    </p>
                </div>

                <!-- Order status advancement form actions -->
                <div class="flex items-center gap-2">
                    <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        
                        @if($order->status === 'pending')
                            <input type="hidden" name="status" value="preparing" />
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-black uppercase tracking-wider px-5 py-3 rounded-2xl shadow-md transition flex items-center gap-1.5 active:translate-y-px">
                                <ion-icon name="restaurant-outline" class="text-sm"></ion-icon>
                                Prepare Order
                            </button>
                        @elseif($order->status === 'preparing')
                            <input type="hidden" name="status" value="ready" />
                            <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white text-xs font-black uppercase tracking-wider px-5 py-3 rounded-2xl shadow-md transition flex items-center gap-1.5 active:translate-y-px">
                                <ion-icon name="notifications-outline" class="text-sm"></ion-icon>
                                Mark Ready
                            </button>
                        @elseif($order->status === 'ready')
                            <input type="hidden" name="status" value="completed" />
                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black uppercase tracking-wider px-5 py-3 rounded-2xl shadow-md transition flex items-center gap-1.5 active:translate-y-px">
                                <ion-icon name="checkmark-circle-outline" class="text-sm"></ion-icon>
                                Deliver / Complete
                            </button>
                        @endif
                    </form>

                    @if(in_array($order->status, ['pending', 'preparing', 'ready']))
                        <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" onsubmit="return confirm('Wipe order ticket?')" class="inline">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="cancelled" />
                            <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-black uppercase tracking-wider px-4 py-3 rounded-2xl transition">
                                Cancel
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Items listing -->
            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 space-y-3 text-xs mb-5">
                <span class="text-[9px] font-black uppercase tracking-widest text-slate-400 block mb-1">Items To Construct</span>
                @foreach($order->items as $item)
                    <div class="flex justify-between items-center pt-2 border-t border-slate-200/50 first:pt-0 first:border-t-0 flex-wrap sm:flex-nowrap gap-3">
                        <div class="flex items-center gap-3">
                            @if($item->menuItem)
                                <!-- Product Image interactive trigger layout -->
                                <div class="product-image-trigger w-12 h-12 rounded-xl border border-slate-200/60 shadow-sm shrink-0 overflow-hidden relative group cursor-zoom-in flex items-center justify-center bg-white animate-fade-in"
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
                                <div class="w-12 h-12 rounded-xl border border-slate-200/60 shadow-sm shrink-0 flex items-center justify-center bg-slate-100/50 text-slate-400">
                                    <ion-icon name="fast-food-outline" class="text-lg"></ion-icon>
                                </div>
                            @endif

                            <div>
                                <strong class="text-slate-900 text-sm font-extrabold">{{ $item->name }}</strong>
                                <span class="text-orange-600 font-black ml-2 text-xs">x{{ $item->quantity }}</span>
                                @if($item->special_instructions)
                                    <span class="block mt-1 font-semibold italic text-slate-400 bg-white border border-slate-200 p-2 rounded-xl text-[10px] inline-block">💡 "{{ $item->special_instructions }}"</span>
                                @endif
                            </div>
                        </div>
                        <span class="font-extrabold text-slate-900 text-sm">₱{{ number_format($item->price * $item->quantity, 2) }}</span>
                    </div>
                @endforeach
            </div>

            <!-- Bottom metadata parameters -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center text-xs text-slate-500 font-semibold gap-3">
                <div class="flex gap-4 flex-wrap">
                    <p>Service Preference: <span class="text-slate-900 uppercase font-extrabold">{{ $order->order_type }}</span> {{ $order->table_number ? "({$order->table_number})" : "" }}</p>
                    <p>Payment: <span class="text-slate-950 uppercase font-extrabold">{{ $order->payment_method }}</span> ({{ $order->payment_status }})</p>
                </div>
                <div>
                    Amount: <strong class="text-lg font-black text-orange-600">₱{{ number_format($order->total_amount, 2) }}</strong>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-20 bg-white rounded-3xl border border-slate-100">
            <div class="w-16 h-16 bg-slate-50 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                🍔
            </div>
            <h2 class="font-bold text-slate-900 text-base">All caught up!</h2>
            <p class="text-sm text-slate-500 mt-1">No active food court cooking tickets found in this queue state.</p>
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
