@extends('layouts.app')

@section('title', 'My Orders - Silago Food Court')

@section('content')
<h1 class="text-3xl font-black text-slate-900 mb-8 flex items-center gap-3">
    <span class="bg-gradient-to-tr from-orange-600 to-amber-500 text-white p-3 rounded-2xl shadow-md flex items-center justify-center">
        <ion-icon name="receipt-outline" class="text-xl"></ion-icon>
    </span>
    Order History & Receipts
</h1>

@if($orders->isEmpty())
    <div class="text-center py-20 max-w-md mx-auto bg-white rounded-3xl border border-slate-100 p-10 shadow-sm">
        <div class="w-20 h-20 bg-orange-50 text-orange-500 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl">
            📄
        </div>
        <h2 class="font-extrabold text-slate-950 text-xl">No orders recorded!</h2>
        <p class="text-sm text-slate-500 mt-2">You haven't placed any food court orders yet.</p>
        <a href="{{ route('customer.stalls') }}" class="mt-8 inline-block bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold uppercase tracking-wider px-8 py-3.5 rounded-2xl shadow-md transition-all">
            Order Food Now
        </a>
    </div>
@else
    <div class="space-y-6">
        @foreach($orders as $order)
            <div class="bg-white rounded-3xl border border-slate-100 p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 shadow-sm hover:border-orange-200 hover:shadow-md transition">
                <div class="space-y-2 max-w-xl">
                    <div class="flex items-center gap-3">
                        <span class="font-mono font-black text-slate-900 text-base">{{ $order->order_number }}</span>
                        <span class="text-[10px] px-3 py-1 rounded-full font-black uppercase tracking-wider border {{ 
                            $order->status === 'completed' ? 'bg-emerald-50 text-emerald-800 border-emerald-200/60' : 
                            ($order->status === 'ready' ? 'bg-amber-50 text-amber-800 border-amber-200/65' : 
                            ($order->status === 'preparing' ? 'bg-blue-50 text-blue-800 border-blue-200/60' : 'bg-slate-50 text-slate-600 border-slate-200/60')) 
                        }}">
                            {{ $order->status }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 font-semibold">
                        Ordered: <span class="text-slate-800 font-bold">{{ $order->created_at->format('M d, Y h:i A') }}</span> | Preference: <span class="uppercase text-orange-600 font-extrabold">{{ $order->order_type }}</span> {{ $order->table_number ? "({$order->table_number})" : "" }}
                    </p>
                    <div class="mt-4 pt-3 border-t border-slate-100/80">
                        <span class="text-[9px] uppercase font-black tracking-widest text-slate-400 block mb-2">Dishes Ordered</span>
                        <div class="flex flex-wrap gap-2.5">
                            @foreach($order->items as $item)
                                @if($item->menuItem)
                                    <div class="product-image-trigger flex items-center gap-2.5 bg-slate-50 border border-slate-100/70 hover:border-orange-200 hover:bg-orange-50/20 px-3 py-1.5 rounded-2xl group cursor-zoom-in transition"
                                         data-name="{{ $item->name }}"
                                         data-image="@if($item->menuItem->image_path && (str_starts_with($item->menuItem->image_path, 'data:') || str_starts_with($item->menuItem->image_path, 'http:') || str_starts_with($item->menuItem->image_path, 'https:'))){{ $item->menuItem->image_path }}@else{{ asset('storage/' . ($item->menuItem->image_path ?: 'menu/default.jpg')) }}@endif"
                                         data-stall="{{ $item->menuItem->stall ? $item->menuItem->stall->name : 'Silago Food Court' }}"
                                         data-category="{{ $item->menuItem->category ? $item->menuItem->category->name : 'Specialty' }}"
                                         data-price="₱{{ number_format($item->price, 2) }}"
                                         data-desc="{{ $item->menuItem->description }}"
                                         onclick="showProductModal(this)"
                                    >
                                        <div class="w-8 h-8 rounded-lg overflow-hidden shrink-0 border border-slate-200/50 relative bg-white flex items-center justify-center">
                                            @if($item->menuItem->image_path && (str_starts_with($item->menuItem->image_path, 'data:') || str_starts_with($item->menuItem->image_path, 'http:') || str_starts_with($item->menuItem->image_path, 'https:')))
                                                <img src="{{ $item->menuItem->image_path }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition" referrerPolicy="no-referrer" />
                                            @else
                                                <img src="{{ asset('storage/' . ($item->menuItem->image_path ?: 'menu/default.jpg')) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition" referrerPolicy="no-referrer" />
                                            @endif
                                        </div>
                                        <div class="text-left">
                                            <p class="text-[11px] font-extrabold text-slate-800 leading-tight group-hover:text-orange-700 transition">{{ $item->name }}</p>
                                            <span class="text-[9px] font-black text-orange-600 block mt-0.5">x{{ $item->quantity }} • ₱{{ number_format($item->price, 2) }}</span>
                                        </div>
                                    </div>
                                @else
                                    <div class="flex items-center gap-2 bg-slate-50 border border-slate-100 px-3 py-1.5 rounded-2xl">
                                        <div class="w-8 h-8 rounded-lg shrink-0 flex items-center justify-center bg-slate-100 text-slate-400 text-sm">
                                            🍔
                                        </div>
                                        <div class="text-left">
                                            <p class="text-[11px] font-extrabold text-slate-500 leading-none">{{ $item->name }}</p>
                                            <span class="text-[9px] font-black text-slate-400">x{{ $item->quantity }} • ₱{{ number_format($item->price, 2) }}</span>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-6 self-stretch justify-between md:self-auto border-t md:border-0 pt-4 md:pt-0">
                    <div class="text-left md:text-right">
                        <span class="text-[9px] uppercase font-black tracking-widest text-slate-400 block mb-0.5">Total Billing</span>
                        <strong class="text-lg font-black text-orange-600">₱{{ number_format($order->total_amount, 2) }}</strong>
                        <span class="text-[9px] text-emerald-600 font-extrabold block mt-1 uppercase tracking-wide">Paid via {{ $order->payment_method }}</span>
                    </div>
                    <a href="{{ route('customer.orders.show', $order->id) }}" class="bg-orange-50 hover:bg-orange-100 text-orange-700 text-xs font-black uppercase tracking-wider px-5 py-3.5 rounded-2xl transition border border-orange-200 flex items-center gap-1.5 shadow-sm">
                        Track Status
                        <ion-icon name="analytics-outline" class="text-sm"></ion-icon>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endif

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
