<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — POKESTORE</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-display { font-family: 'Anton', sans-serif; letter-spacing: 0.01em; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body class="bg-[#07070b] text-[#f4f3f8] min-h-screen flex flex-col justify-between antialiased selection:bg-[#a855f7] selection:text-white">

    <header class="border-b border-white/10">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="font-display text-xl tracking-wide text-white uppercase">
                POKE<span class="text-[#a855f7]">STORE</span>
            </a>
            <a href="{{ route('home') }}"
               class="text-[11px] font-mono uppercase tracking-wider px-3.5 py-2 bg-[#11111a] hover:border-[#a855f7] text-white border border-white/15 transition">
                ← Etalase
            </a>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-5 py-12">
        <div class="w-full max-w-md bg-[#0d0d14] border border-white/10 p-6 sm:p-8 space-y-6">
            <div>
                <h1 class="font-display text-3xl uppercase text-white">
                    LOGIN <span class="text-[#a855f7]">ACCOUNT</span>
                </h1>
                <p class="text-xs font-mono text-zinc-400 mt-1">Masuk ke akun POKESTORE kamu.</p>
            </div>

            @if(session('success'))
                <div class="bg-[#a855f7]/15 border border-[#a855f7]/50 text-[#e9d5ff] text-xs font-mono px-3.5 py-2.5">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-500/10 border border-red-500/40 text-red-300 text-xs font-mono px-3.5 py-2.5">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-[11px] font-mono uppercase text-zinc-400 mb-1.5">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full bg-[#07070b] border border-white/15 px-3.5 py-2.5 text-sm text-white placeholder:text-zinc-600 focus:outline-none focus:border-[#a855f7]">
                </div>

                <div>
                    <label for="password" class="block text-[11px] font-mono uppercase text-zinc-400 mb-1.5">Password</label>
                    <div class="relative flex items-center">
                        <input id="password" type="password" name="password" required
                               class="w-full bg-[#07070b] border border-white/15 px-3.5 py-2.5 pr-20 text-sm text-white placeholder:text-zinc-600 focus:outline-none focus:border-[#a855f7]">
                        <button type="button" id="togglePasswordBtn" onclick="togglePasswordVisibility()"
                                class="absolute right-2 px-2.5 py-1 text-[10px] font-mono uppercase font-bold text-[#c084fc] hover:text-white bg-[#141422] border border-white/10 transition cursor-pointer">
                            Show
                        </button>
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-[#a855f7] hover:bg-[#9333ea] text-white font-mono text-xs font-bold uppercase py-3 transition cursor-pointer">
                    Masuk
                </button>
            </form>

            @if (Route::has('register'))
                <div class="pt-4 border-t border-white/10 text-center font-mono text-xs text-zinc-400">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-[#c084fc] hover:underline font-bold">Daftar</a>
                </div>
            @endif
        </div>
    </main>

    <footer class="border-t border-white/10 py-5 text-center font-mono text-[11px] text-zinc-500">
        POKESTORE • DARK &amp; PURPLE EDITION
    </footer>

    <script>
        function togglePasswordVisibility() {
            const input = document.getElementById('password');
            const btn = document.getElementById('togglePasswordBtn');
            if (!input || !btn) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.textContent = isHidden ? 'Hide' : 'Show';
        }
    </script>
</body>
</html>