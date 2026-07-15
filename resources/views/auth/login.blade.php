<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Inventaris</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Lucide Icons untuk pemanis visual -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-slate-900 via-blue-900 to-slate-900 flex items-center justify-center min-h-screen p-4">

    <div class="w-full max-w-md">
        <!-- Logo / Brand Section -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 rounded-2xl shadow-xl shadow-blue-900/50 mb-4">
                <i data-lucide="package-search" class="w-8 h-8 text-white"></i>
            </div>
            <h1 class="text-2xl font-black text-white tracking-tight">TOKO-SRC</h1>
            <p class="text-blue-300/60 text-xs uppercase tracking-[0.3em] font-bold mt-1">Inventory Management</p>
        </div>

        <div class="bg-white p-8 md:p-10 rounded-[2.5rem] shadow-2xl border border-white/10 relative overflow-hidden">
            <!-- Decorative element -->
            <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50 rounded-full -mr-16 -mt-16 opacity-50"></div>

            <h2 class="text-2xl font-bold mb-2 text-slate-800 relative">Selamat Datang</h2>
            <p class="text-sm text-slate-400 mb-8 relative">Silakan masuk untuk mengelola stok Anda.</p>

            @if(session('error'))
                <div class="bg-red-50 border border-red-100 text-red-600 p-4 mb-6 rounded-2xl flex items-center gap-3 text-sm animate-pulse">
                    <i data-lucide="alert-circle" class="w-5 h-5"></i>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            @endif

            <form method="POST" action="/login" class="space-y-5 relative">
                @csrf

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Email Provider</label>
                    <div class="relative group">
                        <i data-lucide="mail" class="absolute left-4 top-3.5 w-5 h-5 text-slate-300 group-focus-within:text-blue-500 transition-colors"></i>
                        <input type="email" name="email" placeholder="nama@email.com"
                            class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:ring-4 focus:ring-blue-50 focus:border-blue-500 focus:bg-white transition-all text-slate-700 font-medium placeholder:text-slate-300" required>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Password</label>
                    <div class="relative group">
                        <i data-lucide="lock" class="absolute left-4 top-3.5 w-5 h-5 text-slate-300 group-focus-within:text-blue-500 transition-colors"></i>
                        <input type="password" name="password" placeholder="••••••••"
                            class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:ring-4 focus:ring-blue-50 focus:border-blue-500 focus:bg-white transition-all text-slate-700 font-medium placeholder:text-slate-300" required>
                    </div>
                </div>

                <div class="pt-2">
                    <button class="group w-full bg-blue-600 text-white py-4 rounded-2xl font-bold text-sm uppercase tracking-widest hover:bg-blue-700 shadow-xl shadow-blue-200 active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                        <span>Masuk ke Sistem</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                    </button>
                </div>
            </form>
        </div>

        <p class="text-center mt-8 text-blue-300/40 text-[10px] font-medium uppercase tracking-widest">
            &copy; 2026 Toko-SRC System &bull; Bandung Project
        </p>
    </div>

    <script>
        // Inisialisasi ikon
        lucide.createIcons();
    </script>
</body>
</html>
