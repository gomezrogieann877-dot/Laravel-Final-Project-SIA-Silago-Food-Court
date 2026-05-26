<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Silago Food Court')</title>
    <!-- Tailwind CSS Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <style>
        body { 
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #fcfbf9;
        }
    </style>
</head>
<body class="text-slate-800 flex flex-col min-h-screen pb-20 md:pb-0">

    <header class="sticky top-0 bg-white/95 backdrop-blur-md border-b border-orange-100 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <!-- Brand Brand -->
                <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : (Auth::user()->isMerchant() ? route('merchant.dashboard') : route('customer.dashboard')) }}" class="flex items-center space-x-3 group">
                    <span class="bg-gradient-to-tr from-orange-600 to-amber-500 text-white p-2.5 rounded-2xl font-black shadow-md shadow-orange-500/20 group-hover:scale-105 transition duration-300">SFC</span>
                    <div class="flex flex-col">
                        <span class="font-extrabold text-lg tracking-tight text-slate-900 leading-none">Silago Food Court</span>
                        <span class="text-[10px] text-gray-400 font-bold tracking-widest uppercase">Culinary Pavilion</span>
                    </div>
                </a>

                <!-- Navigation bar links -->
                <nav class="hidden md:flex space-x-6 items-center">
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-slate-600 hover:text-orange-600 font-semibold text-sm transition {{ Request::routeIs('admin.dashboard') ? 'text-orange-600' : '' }}">Dashboard</a>
                        <a href="{{ route('admin.orders.index') }}" class="text-slate-600 hover:text-orange-600 font-semibold text-sm transition {{ Request::routeIs('admin.orders.*') ? 'text-orange-600' : '' }}">Orders</a>
                        <a href="{{ route('admin.stalls.index') }}" class="text-slate-600 hover:text-orange-600 font-semibold text-sm transition {{ Request::routeIs('admin.stalls.*') ? 'text-orange-600' : '' }}">Stalls</a>
                        <a href="{{ route('admin.menu-items.index') }}" class="text-slate-600 hover:text-orange-600 font-semibold text-sm transition {{ Request::routeIs('admin.menu-items.*') ? 'text-orange-600' : '' }}">Dishes</a>
                        <a href="{{ route('admin.categories.index') }}" class="text-slate-600 hover:text-orange-600 font-semibold text-sm transition {{ Request::routeIs('admin.categories.*') ? 'text-orange-600' : '' }}">Categories</a>
                        <a href="{{ route('admin.merchants.index') }}" class="text-slate-600 hover:text-orange-600 font-semibold text-sm transition {{ Request::routeIs('admin.merchants.*') ? 'text-orange-600' : '' }}">Merchants</a>
                        <a href="{{ route('admin.users.index') }}" class="text-slate-600 hover:text-orange-600 font-semibold text-sm transition {{ Request::routeIs('admin.users.*') ? 'text-orange-600' : '' }}">Users</a>
                    @elseif(Auth::user()->isMerchant())
                        <a href="{{ route('merchant.dashboard') }}" class="text-slate-600 hover:text-orange-600 font-semibold text-sm transition {{ Request::routeIs('merchant.dashboard') ? 'text-orange-600' : '' }}">Dashboard</a>
                        <a href="{{ route('merchant.orders.index') }}" class="text-slate-600 hover:text-orange-600 font-semibold text-sm transition {{ Request::routeIs('merchant.orders.*') ? 'text-orange-600' : '' }}">Fulfill Orders</a>
                        <a href="{{ route('merchant.menu-items.index') }}" class="text-slate-600 hover:text-orange-600 font-semibold text-sm transition {{ Request::routeIs('merchant.menu-items.*') ? 'text-orange-600' : '' }}">My Stall Menu</a>
                        <a href="{{ route('merchant.categories.index') }}" class="text-slate-600 hover:text-orange-600 font-semibold text-sm transition {{ Request::routeIs('merchant.categories.*') ? 'text-orange-600' : '' }}">Categories</a>
                    @else
                        <a href="{{ route('customer.dashboard') }}" class="text-slate-600 hover:text-orange-600 font-semibold text-sm transition {{ Request::routeIs('customer.dashboard') ? 'text-orange-600' : '' }}">Dashboard</a>
                        <a href="{{ route('customer.stalls') }}" class="text-slate-600 hover:text-orange-600 font-semibold text-sm transition {{ Request::routeIs('customer.stalls') || Request::routeIs('customer.menu') ? 'text-orange-600' : '' }}">Browse Stalls</a>
                        <a href="{{ route('customer.orders') }}" class="text-slate-600 hover:text-orange-600 font-semibold text-sm transition {{ Request::routeIs('customer.orders') || Request::routeIs('customer.orders.show') ? 'text-orange-600' : '' }}">My Orders</a>
                        
                        <!-- Basket Counter badge link -->
                        <a href="{{ route('customer.cart.index') }}" class="relative p-2.5 text-slate-600 hover:text-orange-600 transition hover:scale-105 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center">
                            <ion-icon name="cart-outline" class="text-xl"></ion-icon>
                            @if(Auth::user()->cart && Auth::user()->cart->items->count() > 0)
                                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] rounded-full w-5 h-5 flex items-center justify-center font-black animate-pulse shadow-sm">
                                    {{ Auth::user()->cart->items->sum('quantity') }}
                                </span>
                            @endif
                        </a>
                    @endif
                </nav>

                <div class="flex items-center space-x-4">


                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-extrabold text-slate-900 leading-none">{{ Auth::user()->name }}</p>
                        <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-[9px] uppercase font-black {{ Auth::user()->isAdmin() ? 'bg-orange-50 text-orange-700 border border-orange-100' : 'bg-slate-100 text-slate-600' }}">
                            {{ Auth::user()->role }}
                        </span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="flex items-center text-slate-500 hover:text-red-600 font-bold text-xs bg-slate-50 hover:bg-rose-50 border border-slate-100 px-3.5 py-2.5 rounded-xl transition">
                            <ion-icon name="log-out-outline" class="mr-1.5 text-base"></ion-icon>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Bottom Navigation (Visible on mobile only) -->
    <div class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-slate-100 z-50 px-4 py-2.5 flex justify-around items-center shadow-[0_-2px_12px_rgba(0,0,0,0.06)]">
        @if(Auth::user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center text-[10px] uppercase tracking-wider font-extrabold gap-0.5 transition-colors {{ Request::routeIs('admin.dashboard') ? 'text-orange-600' : 'text-slate-400' }}">
                <ion-icon name="grid" class="text-lg"></ion-icon>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="flex flex-col items-center text-[10px] uppercase tracking-wider font-extrabold gap-0.5 transition-colors {{ Request::routeIs('admin.orders.*') ? 'text-orange-600' : 'text-slate-400' }}">
                <ion-icon name="receipt" class="text-lg"></ion-icon>
                <span>Orders</span>
            </a>
            <a href="{{ route('admin.stalls.index') }}" class="flex flex-col items-center text-[10px] uppercase tracking-wider font-extrabold gap-0.5 transition-colors {{ Request::routeIs('admin.stalls.*') ? 'text-orange-600' : 'text-slate-400' }}">
                <ion-icon name="storefront" class="text-lg"></ion-icon>
                <span>Stalls</span>
            </a>
            <a href="{{ route('admin.merchants.index') }}" class="flex flex-col items-center text-[10px] uppercase tracking-wider font-extrabold gap-0.5 transition-colors {{ Request::routeIs('admin.merchants.*') ? 'text-orange-600' : 'text-slate-400' }}">
                <ion-icon name="people" class="text-lg"></ion-icon>
                <span>Merchants</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="flex flex-col items-center text-[10px] uppercase tracking-wider font-extrabold gap-0.5 transition-colors {{ Request::routeIs('admin.users.*') ? 'text-orange-600' : 'text-slate-400' }}">
                <ion-icon name="id-card" class="text-lg"></ion-icon>
                <span>Users</span>
            </a>
        @elseif(Auth::user()->isMerchant())
            <a href="{{ route('merchant.dashboard') }}" class="flex flex-col items-center text-[10px] uppercase tracking-wider font-extrabold gap-0.5 transition-colors {{ Request::routeIs('merchant.dashboard') ? 'text-orange-600' : 'text-slate-400' }}">
                <ion-icon name="grid" class="text-lg"></ion-icon>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('merchant.orders.index') }}" class="flex flex-col items-center text-[10px] uppercase tracking-wider font-extrabold gap-0.5 transition-colors {{ Request::routeIs('merchant.orders.*') ? 'text-orange-600' : 'text-slate-400' }}">
                <ion-icon name="receipt" class="text-lg"></ion-icon>
                <span>Orders</span>
            </a>
            <a href="{{ route('merchant.menu-items.index') }}" class="flex flex-col items-center text-[10px] uppercase tracking-wider font-extrabold gap-0.5 transition-colors {{ Request::routeIs('merchant.menu-items.*') ? 'text-orange-600' : 'text-slate-400' }}">
                <ion-icon name="fast-food" class="text-lg"></ion-icon>
                <span>Dishes</span>
            </a>
        @else
            <a href="{{ route('customer.dashboard') }}" class="flex flex-col items-center text-[10px] uppercase tracking-wider font-extrabold gap-0.5 transition-colors {{ Request::routeIs('customer.dashboard') ? 'text-orange-600' : 'text-slate-400' }}">
                <ion-icon name="grid" class="text-lg"></ion-icon>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('customer.stalls') }}" class="flex flex-col items-center text-[10px] uppercase tracking-wider font-extrabold gap-0.5 transition-colors {{ Request::routeIs('customer.stalls') || Request::routeIs('customer.menu') ? 'text-orange-600' : 'text-slate-400' }}">
                <ion-icon name="restaurant" class="text-lg"></ion-icon>
                <span>Stalls</span>
            </a>
            <a href="{{ route('customer.cart.index') }}" class="flex flex-col items-center text-[10px] uppercase tracking-wider font-extrabold gap-0.5 relative transition-colors {{ Request::routeIs('customer.cart.index') ? 'text-orange-600' : 'text-slate-400' }}">
                <ion-icon name="cart" class="text-lg"></ion-icon>
                @if(Auth::user()->cart && Auth::user()->cart->items->count() > 0)
                    <span class="absolute -top-1 -right-2 bg-red-500 text-white text-[9px] rounded-full w-4 h-4 flex items-center justify-center font-black">
                        {{ Auth::user()->cart->items->sum('quantity') }}
                    </span>
                @endif
                <span>Cart</span>
            </a>
            <a href="{{ route('customer.orders') }}" class="flex flex-col items-center text-[10px] uppercase tracking-wider font-extrabold gap-0.5 transition-colors {{ Request::routeIs('customer.orders') || Request::routeIs('customer.orders.show') ? 'text-orange-600' : 'text-slate-400' }}">
                <ion-icon name="receipt" class="text-lg"></ion-icon>
                <span>My Orders</span>
            </a>
        @endif
    </div>

    <!-- Alert notifications container -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-100 text-emerald-800 p-4 rounded-2xl shadow-sm flex items-center justify-between animate-fade-in-down">
                <div class="flex items-center">
                    <ion-icon name="checkmark-circle" class="text-emerald-500 text-2xl mr-3"></ion-icon>
                    <span class="text-sm font-extrabold">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-rose-50 border border-rose-100 text-rose-800 p-4 rounded-2xl shadow-sm flex items-center justify-between animate-fade-in-down">
                <div class="flex items-center">
                    <ion-icon name="alert-circle" class="text-rose-500 text-2xl mr-3"></ion-icon>
                    <span class="text-sm font-extrabold">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-100 py-8 mt-12 mb-10 md:mb-0">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">&copy; {{ date('Y') }} Silago Food Court Online Ordering Pavilion. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
