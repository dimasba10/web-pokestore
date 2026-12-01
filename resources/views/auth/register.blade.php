<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Lelang — POKESTORE</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-heading { font-family: 'Space Grotesk', sans-serif; }
    </style>
</head>
<body class="bg-[#090a0f] text-slate-100 min-h-screen flex flex-col justify-between px-4 py-8">

    <div class="max-w-md w-full mx-auto my-auto">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-heading font-bold text-2xl text-white">
                <span class="w-3 h-3 rounded-full bg-amber-400"></span>
                <span>POKE<span class="text-amber-400">STORE</span>.</span>
            </a>
            <p class="text-xs text-slate-400 mt-2">Buat akun kolektor untuk mengikuti Live Auction</p>
        </div>

        <div class="bg-[#11131c] border border-white/10 rounded-3xl p-6 sm:p-8 shadow-2xl">
            <h1 class="font-heading text-xl font-bold text-white mb-1">Buat Akun Baru</h1>
            <p class="text-xs text-slate-400 mb-6">Isi data di bawah untuk langsung menawar koleksi langka.</p>

            @if ($errors->any())
                <div class="mb-5 bg-red-500/10 border border-red-500/20 text-red-300 text-xs p-4 rounded-2xl">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-300 mb-1.5">Nama Lengkap / Nama Kolektor</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                           placeholder="Contoh: Kolektor Dimas"
                           class="w-full bg-[#090a0f] border border-white/10 rounded-xl px-4 py-3 text-xs text-slate-100 placeholder-slate-500 focus:outline-none focus:border-amber-400">
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-300 mb-1.5">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           placeholder="nama@email.com"
                           class="w-full bg-[#090a0f] border border-white/10 rounded-xl px-4 py-3 text-xs text-slate-100 placeholder-slate-500 focus:outline-none focus:border-amber-400">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-300 mb-1.5">Password (min. 6 karakter)</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required
                               placeholder="••••••••"
                               class="w-full bg-[#090a0f] border border-white/10 rounded-xl pl-4 pr-11 py-3 text-xs text-slate-100 placeholder-slate-500 focus:outline-none focus:border-amber-400">
                        <button type="button"
                                onclick="togglePasswordVisibility('password', this)"
                                aria-label="Tampilkan atau sembunyikan password"
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-amber-400 transition">
                            <svg class="w-4 h-4 eye-open" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg class="w-4 h-4 eye-closed hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-300 mb-1.5">Konfirmasi Password</label>
                    <div class="relative">
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                               placeholder="Ulangi password"
                               class="w-full bg-[#090a0f] border border-white/10 rounded-xl pl-4 pr-11 py-3 text-xs text-slate-100 placeholder-slate-500 focus:outline-none focus:border-amber-400">
                        <button type="button"
                                onclick="togglePasswordVisibility('password_confirmation', this)"
                                aria-label="Tampilkan atau sembunyikan konfirmasi password"
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-amber-400 transition">
                            <svg class="w-4 h-4 eye-open" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg class="w-4 h-4 eye-closed hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full mt-2 bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold text-xs py-3.5 rounded-xl transition shadow-lg shadow-amber-400/15">
                    Daftar & Masuk ke Lelang
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-white/5 text-center text-xs text-slate-400">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-amber-400 hover:text-amber-300 font-semibold">Login di sini</a>
            </div>
        </div>
    </div>

    <div class="text-center mt-8">
        <a href="{{ route('auction.index') }}" class="text-xs text-slate-400 hover:text-white transition">← Kembali ke Live Auction</a>
    </div>

    <script>
        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';

            const eyeOpen = btn.querySelector('.eye-open');
            const eyeClosed = btn.querySelector('.eye-closed');
            if (eyeOpen && eyeClosed) {
                eyeOpen.classList.toggle('hidden', isHidden);
                eyeClosed.classList.toggle('hidden', !isHidden);
            }
        }
    </script>

</body>
</html>