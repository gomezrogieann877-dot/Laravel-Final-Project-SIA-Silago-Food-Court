<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Silago Food Court</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Font Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Ionicons CDN for icons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Subtle smooth fade transitions */
        .animate-fade-in {
            animation: fadeIn 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="min-h-screen relative flex items-center justify-center bg-slate-950 overflow-y-auto px-4 py-8 sm:p-6 select-none">

    <!-- FULL SCREEN BACKROUND IMAGE -->
    <div class="fixed inset-0 z-0">
        <img src="https://thelibrary.mgmresorts.com/transform/YHSMMAM581F21w9Q/mgm-grand-restaurants-food-court-architecture-exterior-01.jpg" alt="Silago Food Court" class="h-full w-full object-cover scale-105 filter blur-[2px]" referrerPolicy="no-referrer">
        <!-- Professional premium gradient overlay blending to slate-950 -->
        <div class="absolute inset-0 bg-gradient-to-tr from-slate-950 via-slate-900/85 to-slate-950/90 mix-blend-multiply"></div>
        <div class="absolute inset-0 bg-slate-950/40 backdrop-blur-[3px]"></div>
    </div>

    <!-- MAIN INTERACTIVE WRAPPER -->
    <div class="relative z-10 w-full max-w-lg bg-white/95 border border-slate-200/40 rounded-[32px] shadow-[0_25px_60px_-15px_rgba(0,0,0,0.5)] p-6 sm:p-10 animate-fade-in my-auto">
        
        <!-- Brand Header Section -->
        <div class="flex flex-col items-center text-center mb-6">
            <div class="flex items-center justify-center gap-3 mb-3">
                <span class="bg-gradient-to-tr from-orange-500 to-amber-600 text-white w-12 h-12 rounded-2xl font-black flex items-center justify-center text-2xl shadow-lg shadow-orange-500/25">SFC</span>
                <div class="flex flex-col text-left">
                    <span class="font-extrabold text-sm tracking-widest text-slate-900 uppercase">Silago Food Court</span>
                    <span class="text-[9px] text-orange-600 tracking-wider font-extrabold uppercase">Culinary Registry Engine</span>
                </div>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">Customer Signup</h1>
            <p class="text-xs text-slate-500 font-bold mt-1.5 max-w-sm">Register for an online food court account to order directly from your mobile device.</p>
        </div>

        <!-- Display system credentials validation errors -->
        @if ($errors->any())
            <div class="mb-5 bg-rose-50 border border-rose-100 p-4 rounded-2xl text-xs text-rose-800 animate-fade-in flex gap-3">
                <ion-icon name="alert-circle-outline" class="text-lg text-rose-600 shrink-0 mt-0.5"></ion-icon>
                <div>
                    <span class="font-bold block mb-1">Registration failed:</span>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Main registration form -->
        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Full Name Input -->
            <div>
                <label for="name" class="block text-[10px] font-black uppercase text-slate-450 tracking-wider mb-1.5">Full Name</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-base flex items-center">
                        <ion-icon name="person-outline"></ion-icon>
                    </span>
                    <input 
                        type="text" 
                        name="name" 
                        id="name"
                        value="{{ old('name') }}" 
                        required 
                        placeholder="e.g., Juan Dela Cruz"
                        class="w-full bg-slate-50 border border-slate-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none rounded-2xl pl-11 pr-4 py-3.5 text-xs font-bold text-slate-900 transition-all shadow-sm placeholder:text-slate-405"
                    />
                </div>
            </div>

            <!-- Email Address Input -->
            <div>
                <label for="email" class="block text-[10px] font-black uppercase text-slate-450 tracking-wider mb-1.5">Email Address</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-base flex items-center">
                        <ion-icon name="mail-outline"></ion-icon>
                    </span>
                    <input 
                        type="email" 
                        name="email" 
                        id="email"
                        value="{{ old('email') }}" 
                        required 
                        placeholder="yourname@gmail.com"
                        class="w-full bg-slate-50 border border-slate-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none rounded-2xl pl-11 pr-4 py-3.5 text-xs font-bold text-slate-900 transition-all shadow-sm placeholder:text-slate-405"
                    />
                </div>
            </div>

            <!-- Phone Number & Table double layout -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Phone Number -->
                <div>
                    <label for="phone" class="block text-[10px] font-black uppercase text-slate-450 tracking-wider mb-1.5">Phone Number</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-base flex items-center">
                            <ion-icon name="call-outline"></ion-icon>
                        </span>
                        <input 
                            type="text" 
                            name="phone" 
                            id="phone"
                            value="{{ old('phone') }}" 
                            required 
                            placeholder="09187654321"
                            class="w-full bg-slate-50 border border-slate-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none rounded-2xl pl-11 pr-4 py-3.5 text-xs font-bold text-slate-900 transition-all shadow-sm placeholder:text-slate-405"
                        />
                    </div>
                </div>

                <!-- Table Number -->
                <div>
                    <label for="table_number" class="block text-[10px] font-black uppercase text-slate-450 tracking-wider mb-1.5">Dine-in Table #</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-base flex items-center">
                            <ion-icon name="grid-outline"></ion-icon>
                        </span>
                        <input 
                            type="text" 
                            name="table_number" 
                            id="table_number"
                            value="{{ old('table_number') }}" 
                            placeholder="e.g., Table 4"
                            class="w-full bg-slate-50 border border-slate-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none rounded-2xl pl-11 pr-4 py-3.5 text-xs font-bold text-slate-900 transition-all shadow-sm placeholder:text-slate-405"
                        />
                    </div>
                </div>
            </div>

            <!-- Double Column for Password and Configuration -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Account Password Input -->
                <div>
                    <label for="password" class="block text-[10px] font-black uppercase text-slate-450 tracking-wider mb-1.5">Account Password</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-base flex items-center">
                            <ion-icon name="lock-closed-outline"></ion-icon>
                        </span>
                        <input 
                            type="password" 
                            name="password" 
                            id="password"
                            required 
                            placeholder="••••••••"
                            class="w-full bg-slate-50 border border-slate-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none rounded-2xl pl-11 pr-4 py-3.5 text-xs font-bold text-slate-900 transition-all shadow-sm placeholder:text-slate-405"
                        />
                    </div>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-[10px] font-black uppercase text-slate-450 tracking-wider mb-1.5">Confirm Password</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-base flex items-center">
                            <ion-icon name="checkbox-outline"></ion-icon>
                        </span>
                        <input 
                            type="password" 
                            name="password_confirmation" 
                            id="password_confirmation"
                            required 
                            placeholder="••••••••"
                            class="w-full bg-slate-50 border border-slate-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none rounded-2xl pl-11 pr-4 py-3.5 text-xs font-bold text-slate-900 transition-all shadow-sm placeholder:text-slate-405"
                        />
                    </div>
                </div>
            </div>

            <!-- Already have an account text links -->
            <div class="flex items-center justify-between text-xs pt-1">
                <span class="text-slate-400 font-bold">Registration gives default customer status.</span>
                <a href="{{ route('login') }}" class="text-orange-600 hover:text-orange-700 font-extrabold transition-colors">Already have an account? Log in</a>
            </div>

            <!-- Submit Registration button -->
            <button
                type="submit"
                class="w-full bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 active:translate-y-0.5 text-white font-extrabold text-xs uppercase tracking-wider py-4 rounded-2xl shadow-lg shadow-orange-500/15 transition flex items-center justify-center gap-2 cursor-pointer mt-5"
            >
                <ion-icon name="person-add-outline" class="text-sm"></ion-icon>
                Create Customer Account
            </button>
        </form>

    </div>
</body>
</html>
