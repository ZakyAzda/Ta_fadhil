<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRC Lubuk Jaya - @yield('title')</title>

    <!-- Scripts & Fonts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .sidebar-active {
            background: rgba(255, 255, 255, 0.1);
            border-right: 4px solid #60a5fa; /* Blue accent */
            font-weight: 800;
            color: white !important;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
    </style>
</head>

<body class="bg-[#F8FAFC] text-slate-800 antialiased h-full overflow-hidden">

<div class="flex h-full overflow-hidden">

    <!-- Mobile Sidebar Overlay -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 hidden lg:hidden transition-opacity duration-300" onclick="toggleSidebar()"></div>

    <!-- Sidebar Navigation (STICKY) -->
    <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 w-72 bg-[#1E1B4B] text-white p-6 z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out shadow-2xl lg:shadow-none flex flex-col h-full">

        <!-- Brand Identity -->
        <div class="flex items-center gap-3 mb-10 px-2 shrink-0">
            <div class="bg-white p-2 rounded-xl shadow-lg">
                <i data-lucide="shopping-cart" class="text-[#1E1B4B] w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-lg font-black tracking-tight leading-none uppercase">Lubuk Jaya</h1>
                <p class="text-[9px] text-indigo-300 uppercase tracking-[0.2em] mt-1 font-bold">Smart Retail Console</p>
            </div>
        </div>

        <!-- Navigation Menu (SCROLLABLE SIDEBAR) -->
        <nav class="flex-1 overflow-y-auto pr-2 space-y-1 custom-scrollbar">
            <p class="text-indigo-400/50 text-[10px] uppercase font-bold tracking-[0.2em] mb-4 ml-2">Utama</p>

            <a href="/dashboard" class="flex items-center gap-3 p-3 rounded-xl transition-all duration-200 hover:bg-white/5 group {{ request()->is('dashboard') ? 'sidebar-active' : '' }}">
                <i data-lucide="layout-dashboard" class="w-5 h-5 opacity-70 group-hover:opacity-100"></i>
                <span class="text-sm">Dashboard Overview</span>
            </a>

            <a href="/categories" class="flex items-center gap-3 p-3 rounded-xl transition-all duration-200 hover:bg-white/5 group {{ request()->is('categories*') ? 'sidebar-active' : '' }}">
                <i data-lucide="layers" class="w-5 h-5 opacity-70 group-hover:opacity-100"></i>
                <span class="text-sm">Kategori Barang</span>
            </a>

            <a href="/products" class="flex items-center gap-3 p-3 rounded-xl transition-all duration-200 hover:bg-white/5 group {{ request()->is('products*') ? 'sidebar-active' : '' }}">
                <i data-lucide="box" class="w-5 h-5 opacity-70 group-hover:opacity-100"></i>
                <span class="text-sm">Data Stok Barang</span>
            </a>

            <a href="/stocks" class="flex items-center gap-3 p-3 rounded-xl transition-all duration-200 hover:bg-white/5 group {{ request()->is('stocks*') ? 'sidebar-active' : '' }}">
                <i data-lucide="database" class="w-5 h-5 opacity-70 group-hover:opacity-100"></i>
                <span class="text-sm">Manajemen Stok</span>
            </a>

            <p class="text-indigo-400/50 text-[10px] uppercase font-bold tracking-[0.2em] mt-8 mb-4 ml-2">Operasional</p>

            <a href="/transactions" class="flex items-center gap-3 p-3 rounded-xl transition-all duration-200 hover:bg-white/5 group {{ request()->is('transactions*') ? 'sidebar-active' : '' }}">
                <i data-lucide="shopping-bag" class="w-5 h-5 opacity-70 group-hover:opacity-100"></i>
                <span class="text-sm">Kasir (POS)</span>
            </a>

            <p class="text-indigo-400/50 text-[10px] uppercase font-bold tracking-[0.2em] mt-8 mb-4 ml-2">Analisis & Laporan</p>

            <div class="space-y-1 ml-2 border-l border-indigo-800/50">
                <a href="/laporan/harian" class="flex items-center gap-3 p-3 text-sm rounded-r-xl hover:bg-white/5 transition-colors {{ request()->is('laporan/harian') ? 'text-white font-bold bg-white/5' : 'text-indigo-200/70' }}">
                    <div class="w-1.5 h-1.5 rounded-full {{ request()->is('laporan/harian') ? 'bg-blue-400' : 'bg-indigo-600' }}"></div> Penjualan Harian
                </a>
                <a href="/laporan/bulanan" class="flex items-center gap-3 p-3 text-sm rounded-r-xl hover:bg-white/5 transition-colors {{ request()->is('laporan/bulanan') ? 'text-white font-bold bg-white/5' : 'text-indigo-200/70' }}">
                    <div class="w-1.5 h-1.5 rounded-full {{ request()->is('laporan/bulanan') ? 'bg-blue-400' : 'bg-indigo-600' }}"></div> Penjualan Bulanan
                </a>
                <a href="/laporan/keuangan" class="flex items-center gap-3 p-3 text-sm rounded-r-xl hover:bg-white/5 transition-colors {{ request()->is('laporan/keuangan') ? 'text-white font-bold bg-white/5' : 'text-indigo-200/70' }}">
                    <div class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse shadow-[0_0_8px_rgba(52,211,153,0.5)]"></div> Arus Kas Keuangan
                </a>
            </div>
        </nav>

        <!-- Sidebar Footer -->
        <div class="mt-auto pt-6 px-2 shrink-0">
            <div class="p-4 rounded-2xl bg-white/5 border border-white/10 text-center">
                <p class="text-[10px] text-indigo-400 font-bold uppercase tracking-widest">Server Status</p>
                <div class="flex items-center justify-center gap-2 mt-1">
                    <div class="w-1.5 h-1.5 rounded-full bg-emerald-400"></div>
                    <p class="text-xs text-white font-medium italic">Online v2.0</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col min-w-0 h-full overflow-hidden">

        <!-- Navbar Header (STICKY & BLUR) -->
        <header class="bg-white/70 backdrop-blur-xl border-b border-slate-200 shrink-0 z-30 px-6 py-4">
            <div class="max-w-7xl mx-auto flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-xl hover:bg-slate-100 transition-colors">
                        <i data-lucide="menu" class="w-6 h-6 text-slate-600"></i>
                    </button>
                    <div>
                        <h2 class="text-sm font-black text-slate-800 uppercase tracking-tight italic">
                            @yield('title') <span class="text-blue-600">.</span>
                        </h2>
                    </div>
                </div>

                <div class="flex items-center gap-5">
                    <div class="text-right hidden sm:block border-r border-slate-100 pr-5">
                        <p class="text-[10px] font-black text-slate-400 uppercase leading-none mb-1">Authenticated As</p>
                        <span class="text-xs text-slate-700 font-bold uppercase italic">Admin Toko</span>
                    </div>

                    <form method="POST" action="/logout">
                        @csrf
                        <button class="bg-rose-50 text-rose-600 p-2.5 rounded-xl hover:bg-rose-600 hover:text-white transition-all duration-300">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- Scrollable Content Page -->
        <div class="flex-1 overflow-y-auto custom-scrollbar">
            <div class="max-w-7xl mx-auto p-6 md:p-10">
                @if(session('success'))
                    <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-100 text-emerald-700 p-4 rounded-[24px] mb-8 animate-in fade-in slide-in-from-top-4 duration-500 shadow-sm">
                        <div class="bg-emerald-500 text-white p-1 rounded-lg">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <p class="text-xs font-black uppercase italic">{{ session('success') }}</p>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>

    </main>
</div>

<script>
    // Initialize Lucide Icons
    lucide.createIcons();

    // Mobile Sidebar Toggle Logic
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const isHidden = sidebar.classList.contains('-translate-x-full');

        if (isHidden) {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
            setTimeout(() => overlay.classList.add('opacity-100'), 10);
        } else {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.remove('opacity-100');
            setTimeout(() => overlay.classList.add('hidden'), 300);
        }
    }
</script>

@yield('scripts')

</body>
</html>
