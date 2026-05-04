<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Kasir - AgoyPOS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Import Google Fonts (Outfit & Inter) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, h5, h6, .font-outfit { font-family: 'Outfit', sans-serif; }
        /* Premium smooth scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; border: 2px solid #f4f7fe; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        /* Subtle patterns */
        .bg-pattern {
            background-image: radial-gradient(#e2e8f0 1px, transparent 1px);
            background-size: 20px 20px;
        }
    </style>
</head>
<body class="bg-[#f4f7fe] flex h-screen text-slate-800 overflow-hidden selection:bg-indigo-500 selection:text-white">
    
    <!-- Ultra Premium Page Loading Overlay -->
    <div id="page-loader" class="fixed inset-0 z-[9999] flex flex-col items-center justify-center bg-[#0a0f1d]/95 backdrop-blur-xl transition-all duration-700 ease-in-out">
        <div class="relative flex justify-center items-center mb-6">
            <!-- Glowing background pulse -->
            <div class="absolute w-32 h-32 bg-indigo-600/30 rounded-full blur-[32px] animate-pulse"></div>
            <!-- Dynamic Spinner -->
            <div class="relative w-20 h-20">
                <svg class="animate-spin w-full h-full text-indigo-500 drop-shadow-[0_0_15px_rgba(99,102,241,0.8)]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-20" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                    <path class="opacity-100" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-2.5 h-2.5 bg-white rounded-full animate-ping drop-shadow-[0_0_8px_rgba(255,255,255,1)]"></div>
                </div>
            </div>
        </div>
        <h2 class="text-sm font-bold text-white tracking-[0.4em] uppercase font-outfit drop-shadow-[0_0_10px_rgba(255,255,255,0.4)]">AgoyPOS</h2>
        <p class="mt-2 text-[10px] text-indigo-400 font-medium tracking-[0.2em] uppercase animate-pulse">Memuat Sistem...</p>
    </div>

    <!-- Premium Dark Sidebar -->
    <aside class="w-[280px] bg-[#0b1121] flex flex-col justify-between text-slate-300 transition-all duration-300 z-20 relative border-r border-slate-800/80 shadow-[4px_0_24px_rgba(0,0,0,0.15)]">
        <!-- decorative top glow -->
        <div class="absolute top-0 left-0 right-0 h-40 bg-gradient-to-b from-indigo-600/10 to-transparent pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col h-full">
            <!-- Logo Section -->
            <div class="p-8 flex items-center">
                <div class="bg-gradient-to-tr from-indigo-600 to-blue-500 w-12 h-12 rounded-[14px] flex items-center justify-center shadow-[0_0_24px_rgba(79,70,229,0.4)] mr-4 relative overflow-hidden group">
                    <div class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-500 ease-out"></div>
                    <svg class="w-6 h-6 text-white relative z-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <div>
                    <h1 class="text-[26px] font-black text-white tracking-tight leading-none font-outfit drop-shadow-sm">Agoy<span class="text-indigo-400">POS</span></h1>
                    <p class="text-[10px] text-slate-400 font-bold tracking-[0.2em] uppercase mt-1.5">Management</p>
                </div>
            </div>
            
            <!-- Navigation -->
            <div class="flex-1 overflow-y-auto px-5 py-2 space-y-1.5 custom-scrollbar">
                <p class="px-3 text-[10px] font-bold text-slate-500 tracking-[0.15em] uppercase mb-4 mt-2">Menu Utama</p>

                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-[0_4px_20px_rgba(79,70,229,0.3)]' : 'text-slate-400 hover:bg-[#131b2f] hover:text-white' }} flex items-center px-4 py-3.5 text-sm rounded-xl transition-all duration-300 group relative">
                    <svg class="w-5 h-5 mr-3.5 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span class="font-outfit font-semibold tracking-wide">Dashboard</span>
                </a>

                @if(Auth::user()->role === 'admin')
                <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-[0_4px_20px_rgba(79,70,229,0.3)]' : 'text-slate-400 hover:bg-[#131b2f] hover:text-white' }} flex items-center px-4 py-3.5 text-sm rounded-xl transition-all duration-300 group relative">
                    <svg class="w-5 h-5 mr-3.5 {{ request()->routeIs('products.*') ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    <span class="font-outfit font-semibold tracking-wide">Stok Produk</span>
                </a>
                @endif

                <a href="{{ route('kasir.index') }}" class="{{ request()->routeIs('kasir.*') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-[0_4px_20px_rgba(79,70,229,0.3)]' : 'text-slate-400 hover:bg-[#131b2f] hover:text-white' }} flex items-center px-4 py-3.5 text-sm rounded-xl transition-all duration-300 group relative">
                    <svg class="w-5 h-5 mr-3.5 {{ request()->routeIs('kasir.*') ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <span class="font-outfit font-semibold tracking-wide">Kasir POS</span>
                </a>

                <a href="{{ route('transaksi.index') }}" class="{{ request()->routeIs('transaksi.*') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-[0_4px_20px_rgba(79,70,229,0.3)]' : 'text-slate-400 hover:bg-[#131b2f] hover:text-white' }} flex items-center px-4 py-3.5 text-sm rounded-xl transition-all duration-300 group relative">
                    <svg class="w-5 h-5 mr-3.5 {{ request()->routeIs('transaksi.*') ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span class="font-outfit font-semibold tracking-wide">Data Penjualan</span>
                </a>

                @if(Auth::user()->role === 'admin')
                <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-[0_4px_20px_rgba(79,70,229,0.3)]' : 'text-slate-400 hover:bg-[#131b2f] hover:text-white' }} flex items-center px-4 py-3.5 text-sm rounded-xl transition-all duration-300 group relative">
                    <svg class="w-5 h-5 mr-3.5 {{ request()->routeIs('users.*') ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <span class="font-outfit font-semibold tracking-wide">Kelola Petugas</span>
                </a>
                @endif
            </div>

            <!-- Logout Section -->
            <div class="p-5 mt-auto">
                <div class="bg-[#131b2f] rounded-2xl p-1 border border-slate-800/80 relative overflow-hidden group">
                    <form method="POST" action="{{ route('logout') }}" class="relative z-10">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center px-4 py-3 text-sm font-bold text-slate-300 hover:text-white bg-transparent hover:bg-rose-500 rounded-xl transition-all duration-300 group-hover:shadow-[0_0_20px_rgba(244,63,94,0.3)]">
                            <svg class="w-5 h-5 mr-2.5 group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            <span class="font-outfit tracking-wide">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col overflow-hidden relative bg-pattern">
        <!-- Premium Header -->
        <header class="bg-white/80 backdrop-blur-xl border-b border-slate-200/70 p-5 lg:px-8 flex justify-between items-center z-10 sticky top-0 shadow-[0_4px_30px_rgba(0,0,0,0.02)]">
            <div>
                <h2 class="text-[22px] font-bold text-slate-800 tracking-tight font-outfit">@yield('title')</h2>
                <p class="text-xs text-slate-500 mt-0.5 font-medium tracking-wide">@yield('subtitle')</p>
            </div>
            
            <div class="flex items-center space-x-6">
                <!-- User Profile -->
                <div class="flex items-center pl-6 border-l border-slate-200">
                    <div class="text-right mr-3.5 hidden md:block">
                        <p class="text-sm font-bold text-slate-800 leading-tight">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] font-black text-indigo-600 uppercase tracking-widest mt-0.5">{{ Auth::user()->role }}</p>
                    </div>
                    <div class="relative">
                        <div class="w-11 h-11 rounded-full bg-gradient-to-br from-indigo-600 to-blue-500 flex items-center justify-center text-white font-bold text-lg shadow-lg shadow-indigo-200 border-2 border-white ring-4 ring-indigo-50 font-outfit">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-emerald-500 border-2 border-white rounded-full shadow-sm"></div>
                    </div>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-auto p-6 lg:p-8">
            <div class="max-w-[1400px] mx-auto">
                @yield('content')
            </div>
        </div>
    </main>

    <!-- Add script yield -->
    @yield('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const loader = document.getElementById('page-loader');
            
            // Hide loader smoothly
            window.addEventListener('load', () => {
                loader.style.opacity = '0';
                loader.style.visibility = 'hidden';
                setTimeout(() => {
                    loader.style.display = 'none';
                    document.body.classList.remove('overflow-hidden');
                }, 700);
            });

            // Show loader elegantly on link click
            document.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');
                    const target = this.getAttribute('target');
                    if (href && href !== '#' && !href.startsWith('javascript') && target !== '_blank' && !this.hasAttribute('download')) {
                        document.body.classList.add('overflow-hidden');
                        loader.style.display = 'flex';
                        loader.style.visibility = 'visible';
                        setTimeout(() => {
                            loader.style.opacity = '1';
                        }, 10);
                    }
                });
            });

            // Show loader on form submit
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', () => {
                    document.body.classList.add('overflow-hidden');
                    loader.style.display = 'flex';
                    loader.style.visibility = 'visible';
                    setTimeout(() => {
                        loader.style.opacity = '1';
                    }, 10);
                });
            });
        });
    </script>
</body>
</html>
