<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PokeStore - Live Auction Room</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-heading { font-family: 'Space Grotesk', sans-serif; }
    </style>
</head>
<body class="bg-[#090a0f] text-slate-100 min-h-screen">
    <!-- Navbar -->
    <header class="border-b border-white/5 py-4 px-6 flex flex-wrap justify-between items-center gap-3 bg-[#11131c]/80 backdrop-blur sticky top-0 z-50">
        <h1 class="font-heading font-bold text-lg text-amber-400">⚡ POKESTORE LIVE AUCTION</h1>
        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}" class="text-xs bg-white/5 hover:bg-white/10 px-4 py-2 rounded-xl border border-white/10 transition">← Kembali ke Etalase Utama</a>
            @auth
                <span class="text-xs text-slate-300 font-semibold hidden sm:inline">{{ Auth::user()->name }}</span>
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin') }}" class="text-xs bg-amber-400/10 text-amber-300 px-3 py-2 rounded-xl border border-amber-500/20 font-semibold">Panel Admin</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-xs bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white px-3 py-2 rounded-xl border border-red-500/20 font-semibold transition">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-xs bg-amber-400 text-slate-950 hover:bg-amber-300 px-4 py-2 rounded-xl font-bold transition">Login</a>
            @endauth
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-10">
        <!-- NOTIFIKASI KHUSUS PEMENANG YANG SEDANG LOGIN -->
        @auth
            @foreach($auctions as $auction)
                @php
                    $isExpired = $auction->status === 'closed' || \Carbon\Carbon::now()->greaterThanOrEqualTo(\Carbon\Carbon::parse($auction->end_time));
                    $winnerBid = $auction->highestBid ?? $auction->bids->sortByDesc('bid_amount')->first();
                    $isWinner = $isExpired && $winnerBid && $winnerBid->user_id === Auth::id();
                @endphp

                @if($isWinner)
                    @php
                        $winMsg = urlencode("Halo Admin PokeStore, saya *{$winnerBid->user->name}* memenangkan lelang *{$auction->item_name}* dengan penawaran akhir Rp " . number_format($winnerBid->bid_amount, 0, ',', '.') . ". Mohon info detail pembayarannya.");
                    @endphp
                    <div class="mb-6 bg-gradient-to-r from-amber-500/15 via-emerald-500/10 to-amber-500/15 border border-amber-400/40 rounded-3xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xl">
                        <div>
                            <span class="inline-block text-[10px] font-bold uppercase tracking-wider bg-amber-400 text-slate-950 px-2.5 py-0.5 rounded-full mb-1.5">
                                🏆 Selamat! Anda Menang Lelang
                            </span>
                            <h3 class="font-heading text-lg font-bold text-white">{{ $auction->item_name }}</h3>
                            <p class="text-xs text-slate-300 mt-0.5">
                                Bid pemenang Anda: <strong class="font-mono text-amber-300">Rp {{ number_format($winnerBid->bid_amount, 0, ',', '.') }}</strong>. Lanjutkan pembayaran ke WhatsApp admin.
                            </p>
                        </div>
                        <a href="https://wa.me/6282242320768?text={{ $winMsg }}" target="_blank" class="shrink-0 inline-flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs px-5 py-3.5 rounded-2xl transition shadow-lg shadow-emerald-500/20">
                            <span>Bayar via WhatsApp</span>
                            <span>↗</span>
                        </a>
                    </div>
                @endif
            @endforeach
        @endauth

        <div class="mb-8">
            <span class="bg-amber-500/10 text-amber-300 text-xs font-bold px-3 py-1 rounded-full border border-amber-500/25">Ruang Lelang Eksklusif</span>
            <h2 class="font-heading text-3xl font-bold mt-2">Pegang Koleksi Langka Melalui Sistem Bidding</h2>
            <p class="text-xs text-slate-400 mt-1">Login untuk ikut menawar. Saat waktu lelang habis, pemenang tertinggi akan muncul beserta tombol pembayaran WhatsApp.</p>
        </div>

        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 text-xs p-4 rounded-2xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/20 text-red-300 text-xs p-4 rounded-2xl mb-6">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($auctions as $auction)
                @php
                    $isExpired = $auction->status === 'closed' || \Carbon\Carbon::now()->greaterThanOrEqualTo(\Carbon\Carbon::parse($auction->end_time));
                    $winnerBid = $auction->highestBid ?? $auction->bids->sortByDesc('bid_amount')->first();
                    $isCurrentUserWinner = auth()->check() && $winnerBid && $winnerBid->user_id === auth()->id();
                @endphp

                <div class="bg-[#11131c] border {{ ($isExpired && $isCurrentUserWinner) ? 'border-amber-400/50' : 'border-white/5' }} rounded-3xl p-5 flex flex-col justify-between shadow-xl">
                    <div>
                        <div class="h-56 bg-[#090a0f] rounded-2xl mb-4 overflow-hidden flex items-center justify-center border border-white/10">
                            @if($auction->image_url)
                                <img src="{{ asset('storage/' . $auction->image_url) }}" alt="{{ $auction->item_name }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-xs text-slate-500">Preview Item Lelang</span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] bg-amber-400/10 text-amber-400 px-2.5 py-1 rounded-full font-bold">{{ $auction->category }}</span>
                            @if($isExpired)
                                <span class="text-[10px] bg-slate-700/60 text-slate-300 px-2.5 py-1 rounded-full font-bold">Selesai</span>
                            @else
                                <span class="text-[10px] bg-emerald-500/10 text-emerald-300 px-2.5 py-1 rounded-full font-bold">Sedang Berjalan</span>
                            @endif
                        </div>

                        <h3 class="font-heading text-lg font-bold mt-2 text-white">{{ $auction->item_name }}</h3>

                        <div class="mt-4 bg-[#090a0f] p-4 rounded-2xl border border-white/5 space-y-2">
                            <div class="flex justify-between text-xs text-slate-400">
                                <span>Harga Awal:</span>
                                <span class="font-mono text-slate-200">Rp {{ number_format($auction->start_price, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm font-bold text-amber-400">
                                <span>{{ $isExpired ? 'Bid Pemenang:' : 'Bid Tertinggi:' }}</span>
                                <span class="font-mono">Rp {{ number_format($winnerBid ? $winnerBid->bid_amount : ($auction->current_bid ?? $auction->start_price), 0, ',', '.') }}</span>
                            </div>
                            @if($winnerBid)
                                <div class="flex justify-between text-[11px] text-slate-400">
                                    <span>{{ $isExpired ? 'Pemenang:' : 'Penawar Teratas:' }}</span>
                                    <span class="font-semibold text-amber-300">{{ $winnerBid->user->name }}</span>
                                </div>
                            @endif
                            <div class="pt-2 border-t border-white/5 flex justify-between items-center text-xs">
                                <span class="text-slate-400">Sisa Waktu:</span>
                                <span class="font-mono font-bold {{ $isExpired ? 'text-slate-500' : 'text-red-400' }} font-heading" id="timer-{{ $auction->id }}">
                                    {{ $isExpired ? 'LELANG SELESAI' : 'Menghitung...' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6">
                        @if($isExpired)
                            @if($winnerBid)
                                @if($isCurrentUserWinner)
                                    @php
                                        $cardWinMsg = urlencode("Halo Admin PokeStore, saya *{$winnerBid->user->name}* memenangkan lelang *{$auction->item_name}* dengan bid Rp " . number_format($winnerBid->bid_amount, 0, ',', '.') . ". Lanjut pembayaran ya.");
                                    @endphp
                                    <div class="bg-emerald-500/10 border border-emerald-500/25 rounded-2xl p-4 text-center space-y-3">
                                        <p class="text-xs font-bold text-emerald-300">🏆 Anda memenangkan lelang ini!</p>
                                        <a href="https://wa.me/6282242320768?text={{ $cardWinMsg }}" target="_blank" class="w-full inline-flex items-center justify-center gap-1.5 bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold py-3 rounded-xl transition text-xs">
                                            <span>Lanjut Bayar via WA</span>
                                            <span>↗</span>
                                        </a>
                                    </div>
                                @else
                                    <div class="text-center bg-white/5 p-4 rounded-xl border border-white/10 space-y-1">
                                        <p class="text-xs text-slate-400">Lelang telah berakhir</p>
                                        <p class="text-xs font-bold text-amber-400">Pemenang: {{ $winnerBid->user->name }}</p>
                                        <p class="text-[11px] font-mono text-slate-300">Rp {{ number_format($winnerBid->bid_amount, 0, ',', '.') }}</p>
                                    </div>
                                @endif
                            @else
                                <div class="text-center bg-white/5 p-4 rounded-xl border border-white/10">
                                    <p class="text-xs text-slate-400">Lelang berakhir tanpa penawaran</p>
                                </div>
                            @endif
                        @else
                            @auth
                                <form action="{{ route('auction.bid', $auction->id) }}" method="POST" class="space-y-3" id="bid-form-{{ $auction->id }}">
                                    @csrf
                                    <input type="number" name="bid_amount" min="{{ ($auction->current_bid ?? $auction->start_price) + 1 }}" required placeholder="Min. Rp {{ number_format(($auction->current_bid ?? $auction->start_price) + 1, 0, ',', '.') }}" class="w-full bg-[#090a0f] border border-white/10 rounded-xl p-3 text-xs text-slate-200 focus:outline-none focus:border-amber-400">
                                    <button type="submit" class="w-full bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold py-3 rounded-xl transition text-xs shadow-lg shadow-amber-400/10">Kirim Penawaran (Bid)</button>
                                </form>
                            @else
                                <div class="text-center bg-white/5 p-4 rounded-xl border border-white/10">
                                    <p class="text-xs text-slate-400 mb-2">Ingin ikut menawar item ini?</p>
                                    <a href="{{ route('login') }}" class="inline-block bg-amber-400 text-slate-950 font-bold text-xs px-4 py-2 rounded-xl transition">Login / Buat Akun Lelang</a>
                                </div>
                            @endauth
                        @endif
                    </div>
                </div>

                @if(!$isExpired)
                    <script>
                        (function() {
                            const endTime = new Date("{{ \Carbon\Carbon::parse($auction->end_time)->toIso8601String() }}").getTime();
                            const timerElement = document.getElementById("timer-{{ $auction->id }}");
                            const bidForm = document.getElementById("bid-form-{{ $auction->id }}");
                            let reloaded = false;

                            const countdown = setInterval(function() {
                                const now = new Date().getTime();
                                const distance = endTime - now;

                                if (distance <= 0) {
                                    clearInterval(countdown);
                                    timerElement.innerHTML = "LELANG SELESAI";
                                    timerElement.classList.remove("text-red-400");
                                    timerElement.classList.add("text-slate-500");
                                    if (bidForm) {
                                        bidForm.querySelectorAll("input, button").forEach(el => el.disabled = true);
                                    }
                                    if (!reloaded) {
                                        reloaded = true;
                                        setTimeout(() => window.location.reload(), 1200);
                                    }
                                } else {
                                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                                    timerElement.innerHTML = (days > 0 ? days + "h " : "") + hours + "j " + minutes + "m " + seconds + "s";
                                }
                            }, 1000);
                        })();
                    </script>
                @endif
            @empty
                <div class="col-span-full py-20 text-center bg-[#11131c] border border-white/5 rounded-3xl">
                    <p class="text-3xl mb-3">⚡</p>
                    <h3 class="font-heading text-base font-bold text-slate-300">Belum Ada Sesi Lelang</h3>
                    <p class="text-xs text-slate-500 mt-1">Silakan cek kembali nanti atau tunggu admin menambahkan item lelang.</p>
                </div>
            @endforelse
        </div>
    </main>
</body>
</html>