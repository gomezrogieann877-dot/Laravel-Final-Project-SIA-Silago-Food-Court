@extends('layouts.app')

@section('title', 'My Basket - Silago Food Court')

@section('content')
<h1 class="text-3xl font-black text-slate-900 mb-8 flex items-center gap-3">
    <span class="bg-gradient-to-tr from-orange-600 to-amber-500 text-white p-3 rounded-2xl shadow-md flex items-center justify-center">
        <ion-icon name="basket-outline" class="text-xl"></ion-icon>
    </span>
    My Food Order Basket
</h1>

@if($cart->items->isEmpty())
    <div class="text-center py-20 max-w-md mx-auto bg-white rounded-3xl border border-slate-100 p-10 shadow-sm">
        <div class="w-20 h-20 bg-orange-50 text-orange-500 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl">
            🛍️
        </div>
        <h2 class="font-extrabold text-slate-950 text-xl">Basket is empty!</h2>
        <p class="text-sm text-slate-500 mt-2">Browse our culinary stalls to load your cart with tasty local meals.</p>
        <a href="{{ route('customer.stalls') }}" class="mt-8 inline-block bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold uppercase tracking-wider px-8 py-3.5 rounded-2xl shadow-md transition-all">
            Browse Menus
        </a>
    </div>
@else
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Cart Items List -->
        <div class="lg:col-span-7 space-y-4">
            @foreach($cart->items as $item)
                <div class="bg-white rounded-3xl border border-slate-100 p-5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 shadow-sm hover:border-orange-200 hover:shadow-md transition">
                    <div class="flex gap-4 items-start">
                        <div class="product-image-trigger w-20 h-20 rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm relative group cursor-zoom-in shrink-0 bg-slate-50 flex items-center justify-center"
                             data-name="{{ $item->menuItem->name }}"
                             data-image="@if($item->menuItem->image_path && (str_starts_with($item->menuItem->image_path, 'data:') || str_starts_with($item->menuItem->image_path, 'http:') || str_starts_with($item->menuItem->image_path, 'https:'))){{ $item->menuItem->image_path }}@else{{ asset('storage/' . ($item->menuItem->image_path ?: 'menu/default.jpg')) }}@endif"
                             data-stall="{{ $item->menuItem->stall->name }}"
                             data-category="{{ $item->menuItem->category->name }}"
                             data-price="₱{{ number_format($item->menuItem->price, 2) }}"
                             data-desc="{{ $item->menuItem->description }}"
                             onclick="showProductModal(this)"
                        >
                            @if($item->menuItem->image_path && (str_starts_with($item->menuItem->image_path, 'data:') || str_starts_with($item->menuItem->image_path, 'http:') || str_starts_with($item->menuItem->image_path, 'https:')))
                                <img src="{{ $item->menuItem->image_path }}" alt="{{ $item->menuItem->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-300" referrerPolicy="no-referrer" />
                            @else
                                <img src="{{ asset('storage/' . ($item->menuItem->image_path ?: 'menu/default.jpg')) }}" alt="{{ $item->menuItem->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-300" referrerPolicy="no-referrer" />
                            @endif
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center text-white text-base">
                                <ion-icon name="eye" class="text-white text-lg"></ion-icon>
                            </div>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-slate-900 text-sm leading-tight mb-1">{{ $item->menuItem->name }}</h3>
                            <span class="inline-block text-[9px] font-black text-orange-700 bg-orange-50 border border-orange-100/40 px-2.5 py-0.5 rounded-full uppercase tracking-wider mt-1">{{ $item->menuItem->stall->name }}</span>
                            <p class="text-xs font-black text-slate-900 mt-2">₱{{ number_format($item->menuItem->price, 2) }}</p>
                            
                            @if($item->special_instructions)
                                <div class="mt-2.5 text-[10px] bg-amber-50 border border-amber-100 text-amber-700 px-3 py-1 rounded-xl flex items-center gap-1 font-semibold italic">
                                    💡 Instruction: "{{ $item->special_instructions }}"
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center justify-between w-full sm:w-auto border-t sm:border-t-0 pt-4 sm:pt-0 gap-5">
                        <!-- Quantity Form -->
                        <form action="{{ route('customer.cart.update', $item->id) }}" method="POST" class="flex items-center bg-slate-50 border border-slate-200 rounded-2xl p-1 shadow-inner">
                            @csrf
                            @method('PATCH')
                            <button type="button" onclick="updateQty(this, -1)" class="w-8 h-8 rounded-xl bg-white hover:bg-slate-100 flex items-center justify-center text-slate-600 font-bold hover:text-slate-900 shadow-sm">-</button>
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" onchange="this.form.submit()" class="w-10 text-center text-xs font-black bg-transparent border-none focus:ring-0 p-0 pointer-events-none text-slate-950" />
                            <button type="button" onclick="updateQty(this, 1)" class="w-8 h-8 rounded-xl bg-white hover:bg-slate-100 flex items-center justify-center text-slate-600 font-bold hover:text-slate-900 shadow-sm">+</button>
                        </form>

                        <!-- Price & Trash -->
                        <div class="text-right flex items-center gap-4">
                            <p class="font-black text-slate-950 text-base">₱{{ number_format($item->menuItem->price * $item->quantity, 2) }}</p>
                            <form action="{{ route('customer.cart.remove', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-slate-400 hover:text-red-600 hover:bg-red-50 p-2.5 rounded-2xl transition border border-transparent hover:border-red-100">
                                    <ion-icon name="trash-outline" class="text-lg"></ion-icon>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Checkout Preferences -->
        <div class="lg:col-span-5">
            <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm sticky top-24">
                <h2 class="font-black text-slate-900 text-lg border-b pb-4 mb-5">Fulfillment & Payment</h2>
                
                <form action="{{ route('customer.orders.place') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Order Type</label>
                        <div class="grid grid-cols-3 gap-2 bg-slate-50 p-1 rounded-2xl border border-slate-100">
                            <button type="button" onclick="setService('dine-in')" id="btn-dine" class="service-btn py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all bg-orange-600 text-white shadow">
                                Dine-in
                            </button>
                            <button type="button" onclick="setService('takeout')" id="btn-take" class="service-btn py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all text-slate-500 hover:text-slate-900">
                                Takeout
                            </button>
                            <button type="button" onclick="setService('pickup')" id="btn-pick" class="service-btn py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all text-slate-500 hover:text-slate-900">
                                Pickup
                            </button>
                        </div>
                        <input type="hidden" name="order_type" id="order_type_input" value="dine-in" />
                    </div>

                    <div id="table-no-group">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Table / Seat No</label>
                        <input 
                            type="text" 
                            name="table_number" 
                            value="{{ Auth::user()->table_number }}"
                            placeholder="e.g. Table 12, Booth B"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-xs focus:ring-1 focus:ring-orange-500 focus:outline-none font-extrabold text-slate-900 transition"
                        />
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2.5">Payment Method</label>
                        <div class="grid grid-cols-3 gap-2 bg-slate-50 p-1 rounded-2xl border border-slate-100">
                            <button type="button" onclick="setPayment('cash')" id="btn-cash" class="pay-btn py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all bg-orange-600 text-white shadow">
                                Cash
                            </button>
                            <button type="button" onclick="setPayment('e-wallet')" id="btn-ewallet" class="pay-btn py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all text-slate-500 hover:text-slate-900">
                                e-Wallet
                            </button>
                            <button type="button" onclick="setPayment('card')" id="btn-card" class="pay-btn py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all text-slate-500 hover:text-slate-900">
                                Card
                            </button>
                        </div>
                        <input type="hidden" name="payment_method" id="payment_method_input" value="cash" />
                    </div>

                    <div class="border-t border-b border-dashed border-slate-200 py-4 my-5 space-y-2 text-xs">
                        <div class="flex justify-between text-slate-500">
                          <span class="font-semibold">Subtotal Items</span>
                          <span class="font-extrabold text-slate-900">₱{{ number_format($cart->total_amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-base font-black text-slate-905 pt-3 border-t border-slate-100">
                          <span>Total Billing</span>
                          <span class="text-orange-600 text-lg">₱{{ number_format($cart->total_amount, 2) }}</span>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-black text-sm tracking-wider uppercase py-4 rounded-2xl transition shadow-lg shadow-orange-500/10 hover:shadow-orange-500/20 active:translate-y-px"
                    >
                        Checkout Order (₱{{ number_format($cart->total_amount, 2) }})
                    </button>
                </form>
            </div>
        </div>
    </div>
@endif

<script>
    function updateQty(btn, delta) {
        const form = btn.parentElement;
        const input = form.querySelector('input[name="quantity"]');
        let val = parseInt(input.value) + delta;
        if (val >= 1) {
            input.value = val;
            form.submit();
        }
    }

    function setService(type) {
        document.getElementById('order_type_input').value = type;
        document.querySelectorAll('.service-btn').forEach(btn => {
            btn.className = "service-btn py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all text-slate-500 hover:text-slate-900";
        });
        
        if (type === 'dine-in') {
            document.getElementById('btn-dine').className = "service-btn py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all bg-orange-600 text-white shadow";
            document.getElementById('table-no-group').style.display = "block";
        } else if (type === 'takeout') {
            document.getElementById('btn-take').className = "service-btn py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all bg-orange-600 text-white shadow";
            document.getElementById('table-no-group').style.display = "none";
        } else {
            document.getElementById('btn-pick').className = "service-btn py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all bg-orange-600 text-white shadow";
            document.getElementById('table-no-group').style.display = "none";
        }
    }

    function setPayment(method) {
        document.getElementById('payment_method_input').value = method;
        document.querySelectorAll('.pay-btn').forEach(btn => {
            btn.className = "pay-btn py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all text-slate-500 hover:text-slate-900";
        });
        
        if (method === 'cash') {
            document.getElementById('btn-cash').className = "pay-btn py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all bg-orange-600 text-white shadow";
        } else if (method === 'e-wallet') {
            document.getElementById('btn-ewallet').className = "pay-btn py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all bg-orange-600 text-white shadow";
        } else {
            document.getElementById('btn-card').className = "pay-btn py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all bg-orange-600 text-white shadow";
        }
    }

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
                    <p class="text-[10px] text-slate-400 mt-1 font-bold uppercase tracking-wider">Freshly Served Specialty</p>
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
