<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KasirBoy Syalomita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-indigo-900 via-slate-900 to-indigo-950 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white/10 backdrop-blur-md w-full max-w-md rounded-2xl shadow-2xl border border-white/20 overflow-hidden p-8 space-y-6">
        
        <div class="text-center space-y-2">
            <div class="mx-auto w-16 h-16 bg-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-500/30">
                <i class="fa-solid fa-cash-register text-2xl text-white"></i>
            </div>
            <h2 class="text-2xl font-black text-white tracking-wide mt-4">KASIR BOY</h2>
            <p class="text-xs text-indigo-200 uppercase tracking-widest font-medium">Syalomita Catering System</p>
        </div>

        @if(session('error'))
        <div class="bg-rose-500/20 border border-rose-500/50 text-rose-200 text-sm p-3 rounded-xl flex items-center gap-2">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ session('error') }}</span>
        </div>
        @endif

        <form action="{{ route('login.proses') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-indigo-200 uppercase tracking-wider mb-1">Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-indigo-300">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input type="email" name="email" required autocomplete="off"
                           class="w-full pl-10 pr-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-indigo-300/50 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition text-sm" 
                           placeholder="Masukkan email admin/pembeli">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-indigo-200 uppercase tracking-wider mb-1">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-indigo-300">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" name="password" required
                           class="w-full pl-10 pr-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-indigo-300/50 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition text-sm" 
                           placeholder="••••••••">
                </div>
            </div>

            <button type="submit" 
                    class="w-full bg-indigo-600 hover:bg-indigo-500 active:bg-indigo-700 text-white font-bold py-3.5 rounded-xl transition shadow-lg shadow-indigo-600/30 flex items-center justify-center gap-2 text-sm mt-6">
                <i class="fa-solid fa-right-to-bracket"></i> Masuk ke Sistem
            </button>
        </form>

    </div>

</body>
</html>