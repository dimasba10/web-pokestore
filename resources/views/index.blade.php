<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POKESTORE — Collector’s Sanctum</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-heading { font-family: 'Space Grotesk', sans-serif; }
        .noise-bg {
            background-image: radial-gradient(rgba(234, 179, 8, 0.03) 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="bg-[#090a0f] text-slate-100 min-h-screen noise-bg selection:bg-amber-400 selection:text-slate-950">

    <!-- Navbar -->
    <header class="sticky top-0 z-50 bg-[#090a0f]/80 backdrop-blur-xl border-b border-white/5">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <span class="w-3 h-3 rounded-full bg-amber-400 animate-pulse"></span>
                <span class="font-heading font-bold tracking-tight text-xl text-white">POKE<span class="text-amber-400">STORE</span>.</span>
            </div>

            <div class="flex items-center space-x-3">
                <a href="{{ route('auction.index') }}" class="text-xs font-semibold px-4 py-2.5 rounded-full bg-amber-400/10 text-amber-300 border border-amber-500/20 hover:bg-amber-400 hover:text-slate-950 transition">
                    🔥 Live Auction
                </a>

                @auth
                    <span class="text-xs text-slate-300 font-semibold hidden sm:inline">Halo, {{ Auth::user()->name }}</span>
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin') }}" class="text-xs font-semibold px-4 py-2.5 rounded-full bg-white/5 hover:bg-amber-400 hover:text-slate-950 border border-white/10 transition">
                            Panel Penjual
                        </a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-xs font-semibold px-3 py-2 rounded-xl bg-red-500/10 text-red-400 border border-red-500/20 hover:bg-red-500 hover:text-white transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-semibold px-4 py-2.5 rounded-full bg-amber-400 text-slate-950 hover:bg-amber-300 transition">
                        🔑 Login / Register
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative pt-20 pb-16 px-6 overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-amber-500/10 blur-[120px] rounded-full pointer-events-none"></div>
        <div class="max-w-4xl mx-auto text-center relative z-10">
            <h1 class="font-heading text-4xl sm:text-6xl font-bold tracking-tight text-white mb-6 leading-[1.1]">
                Kurasi Item Langka <br class="hidden sm:inline"/>Dunia <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-300 via-yellow-400 to-amber-600">Pokémon</span>.
            </h1>
            <p class="text-slate-400 text-base sm:text-lg max-w-xl mx-auto font-normal leading-relaxed mb-10">
                Setiap kartu dan action figure dipilih dengan standar kualitas kolektor tertinggi. Transaksi aman langsung via WhatsApp.
            </p>

            <!-- Search & Filter Bar -->
            <div class="max-w-2xl mx-auto bg-white/[0.03] border border-white/10 p-2 rounded-2xl backdrop-blur-md flex flex-col sm:flex-row gap-2 shadow-2xl">
                <div class="flex-1 flex items-center px-4 gap-3">
                    <input type="text" id="searchInput" placeholder="Cari berdasarkan nama atau kode (e.g. PKM-001)..." class="w-full bg-transparent text-sm text-slate-200 placeholder-slate-500 focus:outline-none py-2">
                </div>
                <div class="sm:border-l sm:border-white/10 sm:pl-2">
                    <select id="categoryFilter" class="w-full sm:w-auto bg-[#12141c] text-slate-300 text-xs font-semibold px-4 py-3 rounded-xl border border-white/10 focus:outline-none focus:border-amber-400">
                        <option value="all">Semua Kategori</option>
                        <option value="Kartu TCG">Kartu TCG</option>
                        <option value="Action Figure">Action Figure</option>
                        <option value="Merchandise">Merchandise</option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Etalase -->
    <main class="max-w-7xl mx-auto px-6 pb-24">
        @if(session('error'))
            <div class="mb-6 bg-red-500/10 border border-red-500/20 text-red-300 text-xs p-4 rounded-2xl">
                {{ session('error') }}
            </div>
        @endif

        <div class="flex justify-between items-center mb-8 border-b border-white/5 pb-4">
            <h2 class="font-heading text-xs uppercase tracking-widest text-slate-400 font-bold">Etalase Tersedia</h2>
            <span id="productCount" class="text-xs font-mono text-amber-400">Menampilkan {{ $products->count() }} item</span>
        </div>

        <div id="productGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($products as $product)
                <div class="product-card group relative bg-[#11131c] border border-white/5 hover:border-amber-500/30 rounded-3xl p-5 flex flex-col justify-between transition-all duration-500 {{ $product->stock <= 0 ? 'opacity-75' : '' }}"
                     data-name="{{ strtolower($product->name) }}"
                     data-code="{{ strtolower($product->code) }}"
                     data-category="{{ $product->category }}">
                    <div>
                        <div class="relative bg-[#0d0f17] h-64 rounded-2xl mb-5 overflow-hidden border border-white/5 flex items-center justify-center">
                            @if($product->image_url)
                                <img src="{{ asset('storage/' . $product->image_url) }}" alt="{{ $product->name }}" class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                            @else
                                <div class="text-slate-600 flex flex-col items-center space-y-2">
                                    <span class="text-2xl font-light">∅</span>
                                    <span class="text-[10px] tracking-widest uppercase font-mono">No Image Asset</span>
                                </div>
                            @endif
                            <div class="absolute top-3 left-3">
                                <span class="bg-[#090a0f]/80 backdrop-blur-md border border-white/10 text-amber-300 text-[10px] font-semibold tracking-wide px-3 py-1 rounded-full">{{ $product->category }}</span>
                            </div>
                            <div class="absolute top-3 right-3">
                                <span class="bg-[#090a0f]/80 backdrop-blur-md border border-white/10 text-slate-300 text-[10px] font-mono font-bold px-2.5 py-1 rounded-lg">{{ $product->code }}</span>
                            </div>
                        </div>

                        <div class="space-y-2 mb-6">
                            <div class="flex justify-between items-center text-xs text-slate-400">
                                <span class="uppercase tracking-wider text-[10px] font-semibold">Kondisi: <strong class="text-slate-200">{{ $product->condition }}</strong></span>
                                <span class="font-mono text-[11px] {{ $product->stock > 0 ? 'text-slate-400' : 'text-red-400 font-bold' }}">
                                    {{ $product->stock > 0 ? 'Stok: ' . $product->stock : 'Stok Habis' }}
                                </span>
                            </div>
                            <h3 class="font-heading text-lg font-bold text-white group-hover:text-amber-400 transition-colors line-clamp-1">{{ $product->name }}</h3>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-white/5 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] uppercase tracking-widest text-slate-500 font-bold block">Harga IDR</span>
                            <span class="font-heading text-lg font-bold text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        </div>

                        @if($product->stock > 0)
                            @php
                                $waMessage = urlencode("Halo, saya ingin membeli produk *{$product->name}* [Kode: {$product->code}] sebanyak 1 pcs dengan harga Rp " . number_format($product->price, 0, ',', '.') . ".");
                            @endphp
                            <a href="https://wa.me/6282242320768?text={{ $waMessage }}" target="_blank" class="inline-flex items-center gap-1.5 bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs px-4 py-3 rounded-xl transition-all shadow-lg shadow-emerald-500/10">
                                <span>Beli via WA</span>
                            </a>
                        @else
                            <span class="inline-flex items-center bg-slate-800 text-slate-400 border border-white/10 font-bold text-xs px-4 py-3 rounded-xl cursor-not-allowed">
                                Sold Out
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center bg-[#11131c] border border-white/5 rounded-3xl">
                    <p class="text-3xl mb-3">📦</p>
                    <h3 class="font-heading text-base font-bold text-slate-300">Etalase Kosong</h3>
                    <p class="text-xs text-slate-500 mt-1">Produk akan segera tampil setelah ditambahkan oleh admin.</p>
                </div>
            @endforelse
        </div>
    </main>

    <script>
        const searchInput = document.getElementById('searchInput');
        const categoryFilter = document.getElementById('categoryFilter');
        const productCards = document.querySelectorAll('.product-card');
        const productCount = document.getElementById('productCount');

        function filterProducts() {
            const searchTerm = searchInput.value.toLowerCase();
            const selectedCategory = categoryFilter.value;
            let visibleCount = 0;

            productCards.forEach(card => {
                const name = card.getAttribute('data-name');
                const code = card.getAttribute('data-code');
                const category = card.getAttribute('data-category');
                const matchSearch = name.includes(searchTerm) || code.includes(searchTerm);
                const matchCategory = selectedCategory === 'all' || category === selectedCategory;

                if (matchSearch && matchCategory) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            productCount.textContent = `Menampilkan ${visibleCount} item`;
        }

        searchInput.addEventListener('input', filterProducts);
        categoryFilter.addEventListener('change', filterProducts);
    </script>
</body>
</html>