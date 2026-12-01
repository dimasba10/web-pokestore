<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POKESTORE — Pokémon TCG &amp; Collectibles</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-display { font-family: 'Anton', sans-serif; letter-spacing: 0.01em; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body class="bg-[#07070b] text-[#f4f3f8] min-h-screen flex flex-col justify-between antialiased selection:bg-[#a855f7] selection:text-white">

    <!-- Navbar -->
    <header class="sticky top-0 z-50 bg-[#07070b]/90 backdrop-blur-md border-b border-white/10">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="font-display text-xl tracking-wide text-white uppercase">
                POKE<span class="text-[#a855f7]">STORE</span>
            </a>

            <div class="flex items-center gap-2">
                <a href="{{ route('auction.index') }}"
                   class="text-[11px] font-mono uppercase tracking-wider px-3.5 py-2 bg-[#11111a] hover:bg-[#a855f7] text-white border border-white/15 transition">
                    Live Auction
                </a>

                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin') }}"
                           class="text-[11px] font-mono uppercase tracking-wider font-bold px-3.5 py-2 bg-[#a855f7] hover:bg-[#9333ea] text-white transition">
                            Admin Panel
                        </a>
                    @else
                        @php
                            $navCartCount = \App\Models\CartItem::where('user_id', Auth::id())->sum('quantity');
                        @endphp
                        <a href="{{ route('cart.index') }}"
                           class="text-[11px] font-mono uppercase tracking-wider font-bold px-3.5 py-2 bg-[#a855f7] hover:bg-[#9333ea] text-white transition">
                            Cart ({{ $navCartCount }})
                        </a>
                        <a href="{{ route('orders.index') }}"
                           class="text-[11px] font-mono uppercase tracking-wider font-semibold px-3.5 py-2 bg-[#11111a] hover:bg-white hover:text-[#07070b] text-white border border-white/15 transition">
                            Pesanan Saya
                        </a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                                class="text-[11px] font-mono uppercase tracking-wider px-3 py-2 text-zinc-400 hover:text-red-400 transition cursor-pointer">
                            Exit
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="text-[11px] font-mono uppercase tracking-wider font-bold px-4 py-2 bg-[#a855f7] hover:bg-[#9333ea] text-white transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                       class="text-[11px] font-mono uppercase tracking-wider font-semibold px-3.5 py-2 bg-[#11111a] hover:bg-white hover:text-[#07070b] text-white border border-white/15 transition">
                        Register
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main -->
    <main class="max-w-7xl mx-auto w-full px-5 sm:px-8 py-8 space-y-6">

        @if(session('success'))
            <div class="bg-[#a855f7]/15 border border-[#a855f7]/50 text-[#e9d5ff] text-xs font-mono px-4 py-3">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-500/10 border border-red-500/40 text-red-300 text-xs font-mono px-4 py-3">
                {{ session('error') }}
            </div>
        @endif

        <!-- Header & Filter Kategori -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-white/10 pb-4">
            <h1 class="font-display text-3xl sm:text-4xl uppercase text-white">
                KATALOG <span class="text-[#a855f7]">PRODUK</span>
            </h1>

            <div class="flex flex-wrap items-center gap-2">
                @php
                    $categories = ['Semua', 'Kartu TCG', 'Action Figure', 'Merchandise'];
                    $activeCategory = request('category', 'Semua');
                @endphp
                @foreach($categories as $cat)
                    @php
                        $url = $cat === 'Semua' ? route('home') : route('home', ['category' => $cat]);
                        $isActive = $activeCategory === $cat;
                    @endphp
                    <a href="{{ $url }}"
                       class="text-[11px] font-mono uppercase tracking-wider px-3.5 py-1.5 border transition {{ $isActive ? 'bg-[#a855f7] text-white border-[#a855f7] font-bold' : 'bg-[#0d0d14] text-zinc-300 border-white/15 hover:border-[#a855f7]' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Grid Produk -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($products as $product)
                <article class="group bg-[#0d0d14] border border-white/10 hover:border-[#a855f7] flex flex-col justify-between transition">
                    <div>
                        <div class="aspect-[4/3] bg-[#12121d] overflow-hidden relative border-b border-white/10">
                            @if($product->image_url)
                                <img src="{{ asset('storage/' . $product->image_url) }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-xs font-mono text-zinc-600">
                                    NO_IMAGE
                                </div>
                            @endif

                            @if(!empty($product->condition))
                                <span class="absolute top-3 left-3 text-[10px] font-mono uppercase tracking-wider bg-[#07070b]/90 text-[#e9d5ff] border border-[#a855f7]/40 px-2.5 py-1">
                                    {{ $product->condition }}
                                </span>
                            @endif

                            @if($product->stock <= 0)
                                <span class="absolute top-3 right-3 text-[10px] font-mono uppercase tracking-wider font-bold bg-[#a855f7] text-white px-2.5 py-1">
                                    HABIS
                                </span>
                            @endif
                        </div>

                        <div class="p-4 space-y-1.5">
                            <div class="flex items-center justify-between text-[11px] font-mono uppercase">
                                <span class="text-[#c084fc] font-bold">{{ $product->code }}</span>
                                <span class="text-zinc-400">{{ $product->category }}</span>
                            </div>
                            <h2 class="font-display text-2xl uppercase text-white leading-tight">
                                {{ $product->name }}
                            </h2>
                        </div>
                    </div>

                    <div class="px-4 pb-4 pt-3 border-t border-white/10 space-y-3">
                        <div class="flex items-baseline justify-between font-mono">
                            <span class="text-base font-bold text-white">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                            <span class="text-xs text-zinc-400">
                                Stok: <strong class="text-[#c084fc]">{{ $product->stock }}</strong>
                            </span>
                        </div>

                        @if($product->stock > 0)
                            @auth
                                @if(Auth::user()->role !== 'admin')
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="w-full bg-[#a855f7] hover:bg-[#9333ea] text-white font-mono text-xs font-bold uppercase tracking-wider py-2.5 transition cursor-pointer">
                                            + Masukkan Keranjang
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('admin') }}"
                                       class="w-full block text-center bg-[#12121d] hover:bg-white hover:text-[#07070b] text-[#c084fc] border border-white/15 font-mono text-xs font-bold uppercase tracking-wider py-2.5 transition">
                                        Kelola di Admin
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('login') }}"
                                   class="w-full block text-center bg-[#a855f7] hover:bg-[#9333ea] text-white font-mono text-xs font-bold uppercase tracking-wider py-2.5 transition">
                                    Login untuk Beli
                                </a>
                            @endauth
                        @else
                            <button type="button" disabled
                                    class="w-full bg-[#12121d] text-zinc-600 font-mono text-xs uppercase tracking-wider py-2.5 border border-white/5 cursor-not-allowed">
                                Stok Kosong
                            </button>
                        @endif
                    </div>
                </article>
            @empty
                <div class="col-span-full py-16 text-center bg-[#0d0d14] border border-white/10 font-mono text-xs text-zinc-400">
                    Belum ada produk.
                </div>
            @endforelse
        </div>

    </main>

    <!-- Footer -->
    <footer class="border-t border-white/10 py-5 px-5 sm:px-8 text-[11px] font-mono uppercase tracking-wider text-zinc-500">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <span>POKESTORE</span>
            <span class="text-[#c084fc]">QRIS • LIVE AUCTION</span>
        </div>
    </footer>

</body>
</html>