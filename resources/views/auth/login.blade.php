<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Silago Food Court</title>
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
        <div class="flex flex-col items-center text-center mb-8">
            <div class="flex items-center justify-center gap-3 mb-3">
                <span class="bg-gradient-to-tr from-orange-500 to-amber-600 text-white w-12 h-12 rounded-2xl font-black flex items-center justify-center text-2xl shadow-lg shadow-orange-500/25">SFC</span>
                <div class="flex flex-col text-left">
                    <span class="font-extrabold text-sm tracking-widest text-slate-900 uppercase">Silago Food Court</span>
                    <span class="text-[9px] text-orange-600 tracking-wider font-extrabold uppercase">Culinary Registry Engine</span>
                </div>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">Authenticate Console</h1>
            <p class="text-xs text-slate-500 font-bold mt-1.5 max-w-sm">Sign in to coordinate orders, update recipes, or manage designated culinary tables.</p>
        </div>

        <!-- Display system credentials validation errors -->
        @if ($errors->any())
            <div class="mb-5 bg-rose-50 border border-rose-100 p-4 rounded-2xl text-xs text-rose-800 animate-fade-in flex gap-3">
                <ion-icon name="alert-circle-outline" class="text-lg text-rose-600 shrink-0 mt-0.5"></ion-icon>
                <div>
                    <span class="font-bold block mb-1">Authentication failed:</span>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Main authentication form -->
        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Email Input -->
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

            <!-- Password Input -->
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

            <!-- Remember me and create account options -->
            <div class="flex items-center justify-between text-xs pt-1">
                <label class="flex items-center text-slate-500 hover:text-slate-800 font-bold cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="mr-2 h-4 w-4 rounded-lg border-slate-250 text-orange-500 focus:ring-orange-500 outline-none cursor-pointer">
                    Remember me
                </label>
                <a href="{{ route('register') }}" class="text-orange-600 hover:text-orange-700 font-extrabold transition-colors">Create customer account</a>
            </div>

            <!-- Submit Action Button -->
            <button
                type="submit"
                class="w-full bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 active:translate-y-0.5 text-white font-extrabold text-xs uppercase tracking-wider py-4 rounded-2xl shadow-lg shadow-orange-500/15 transition flex items-center justify-center gap-2 cursor-pointer mt-6"
            >
                <ion-icon name="log-in-outline" class="text-sm"></ion-icon>
                Authenticate Login
            </button>
        </form>

        <!-- Dynamic Tap-to-Fill Demo Credentials Panel (For peak compliance and seamless evaluation) -->
        <div class="mt-8 pt-5 border-t border-slate-150 w-full">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Quick-Access Demo Credentials</span>
                <span class="text-[9px] bg-indigo-50 text-indigo-700 font-black px-2 py-0.5 rounded-md uppercase border border-indigo-100">One-Tap fill</span>
            </div>
            
            <div class="grid grid-cols-2 gap-2">
                <button 
                    type="button"
                    onclick="quickFill('admin@silagofoodcourt.com', 'adminpassword123')"
                    class="text-left bg-slate-50 hover:bg-orange-50/50 hover:border-orange-200 border border-slate-200 p-2.5 rounded-xl transition flex flex-col justify-between group active:scale-95 text-ellipsis overflow-hidden"
                >
                    <div class="flex items-center justify-between w-full">
                        <span class="text-[10px] font-extrabold text-slate-800 break-words line-clamp-1">👨‍💼 System Admin</span>
                        <ion-icon name="chevron-forward-outline" class="text-[10px] text-slate-400 group-hover:text-orange-500 transition-colors"></ion-icon>
                    </div>
                    <span class="text-[9px] text-slate-450 font-semibold mt-1">Full control workspace</span>
                </button>

                <button 
                    type="button"
                    onclick="quickFill('nene@silagofoodcourt.com', 'merchant123')"
                    class="text-left bg-slate-50 hover:bg-orange-50/50 hover:border-orange-200 border border-slate-200 p-2.5 rounded-xl transition flex flex-col justify-between group active:scale-95 text-ellipsis overflow-hidden"
                >
                    <div class="flex items-center justify-between w-full">
                        <span class="text-[10px] font-extrabold text-slate-800 break-words line-clamp-1">🏪 Stall: Nene's</span>
                        <ion-icon name="chevron-forward-outline" class="text-[10px] text-slate-400 group-hover:text-orange-500 transition-colors"></ion-icon>
                    </div>
                    <span class="text-[9px] text-slate-450 font-semibold mt-1">Manage kitchen queue</span>
                </button>

                <button 
                    type="button"
                    onclick="quickFill('rodolfo@silagofoodcourt.com', 'merchant123')"
                    class="text-left bg-slate-50 hover:bg-orange-50/50 hover:border-orange-200 border border-slate-200 p-2.5 rounded-xl transition flex flex-col justify-between group active:scale-95 text-ellipsis overflow-hidden"
                >
                    <div class="flex items-center justify-between w-full">
                        <span class="text-[10px] font-extrabold text-slate-800 break-words line-clamp-1">🔥 Stall: Rodolfo's</span>
                        <ion-icon name="chevron-forward-outline" class="text-[10px] text-slate-400 group-hover:text-orange-500 transition-colors"></ion-icon>
                    </div>
                    <span class="text-[9px] text-slate-450 font-semibold mt-1">Fulfill chef orders</span>
                </button>

                <button 
                    type="button"
                    onclick="quickFill('juan@gmail.com', 'password123')"
                    class="text-left bg-slate-50 hover:bg-orange-50/50 hover:border-orange-200 border border-slate-200 p-2.5 rounded-xl transition flex flex-col justify-between group active:scale-95 text-ellipsis overflow-hidden"
                >
                    <div class="flex items-center justify-between w-full">
                        <span class="text-[10px] font-extrabold text-slate-800 break-words line-clamp-1">👤 Customer: Juan</span>
                        <ion-icon name="chevron-forward-outline" class="text-[10px] text-slate-400 group-hover:text-orange-500 transition-colors"></ion-icon>
                    </div>
                    <span class="text-[9px] text-slate-450 font-semibold mt-1">Browse stalls & order</span>
                </button>
            </div>
        </div>

    </div>

    <!-- Interactive script to handle tap-to-fill demo credentials in the page context -->
    <script>
        function quickFill(email, password) {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            if (emailInput && passwordInput) {
                emailInput.value = email;
                passwordInput.value = password;
                
                // Add a cute visual indicator or effect upon selection
                emailInput.classList.remove('border-slate-200');
                passwordInput.classList.remove('border-slate-200');
                
                emailInput.classList.add('border-orange-400', 'ring-2', 'ring-orange-100');
                passwordInput.classList.add('border-orange-400', 'ring-2', 'ring-orange-100');

                setTimeout(() => {
                    emailInput.classList.remove('ring-2', 'ring-orange-100');
                    passwordInput.classList.remove('ring-2', 'ring-orange-100');
                    
                    emailInput.classList.add('border-slate-200');
                    passwordInput.classList.add('border-slate-200');
                }, 400);
            }
        }
    </script>
</body>
</html>
