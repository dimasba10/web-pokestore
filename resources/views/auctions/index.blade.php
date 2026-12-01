<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Auction — POKESTORE</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-display { font-family: 'Anton', sans-serif; letter-spacing: 0.01em; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body class="bg-[#07070b] text-[#f4f3f8] min-h-screen antialiased selection:bg-[#a855f7] selection:text-white">

    <header class="sticky top-0 z-40 bg-[#07070b]/90 backdrop-blur-md border-b border-white/10">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="font-display text-xl tracking-wide text-white uppercase">
                POKE<span class="text-[#a855f7]">STORE</span>
            </a>

            <div class="flex items-center gap-2">
                <a href="{{ route('home') }}"
                   class="text-[11px] font-mono uppercase tracking-wider px-3.5 py-2 bg-[#11111a] hover:border-[#a855f7] text-white border border-white/15 transition">
                    Etalase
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
                @else
                    <a href="{{ route('login') }}"
                       class="text-[11px] font-mono uppercase tracking-wider font-bold px-4 py-2 bg-[#a855f7] hover:bg-[#9333ea] text-white transition">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-5 sm:px-8 py-8 space-y-6">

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

        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/40 text-red-300 text-xs font-mono px-4 py-3">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="border-b border-white/10 pb-4 flex items-end justify-between gap-4">
            <h1 class="font-display text-3xl sm:text-4xl uppercase text-white">
                LIVE <span class="text-[#a855f7]">AUCTION</span>
            </h1>
            <span class="text-[11px] font-mono uppercase text-zinc-400">{{ $auctions->count() }} Item</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($auctions as $auction)
                @php
                    $tz = 'Asia/Jakarta';
                    $now = \Carbon\Carbon::now($tz);
                    $endTime = \Carbon\Carbon::parse($auction->end_time)->setTimezone($tz);

                    $isActive = $auction->status === 'active' && $now->lt($endTime);

                    $topBidModel = $auction->highestBid
                        ?? $auction->latestBid
                        ?? (method_exists($auction, 'bids') ? $auction->bids()->with('user')->orderByDesc('bid_amount')->first() : null);

                    $leaderName = $topBidModel?->user?->name
                        ?? $auction->winner?->name
                        ?? $auction->leader?->name
                        ?? null;

                    $currentPrice = $topBidModel?->bid_amount
                        ?? $auction->current_bid
                        ?? $auction->highest_bid
                        ?? $auction->start_price;

                    $minBid = $currentPrice + 10000;

                    $adminWa = '6282242320768';
                    $waMessage = "Halo Admin POKESTORE, saya ingin konfirmasi pemenang lelang:\n"
                        . "- Item: {$auction->item_name}\n"
                        . "- Bid Tertinggi: Rp " . number_format($currentPrice, 0, ',', '.') . "\n"
                        . ($leaderName ? "- Pemenang / Leader: {$leaderName}\n" : "");
                    $waUrl = 'https://wa.me/' . $adminWa . '?text=' . urlencode($waMessage);
                @endphp

                <article class="bg-[#0d0d14] border border-white/10 flex flex-col justify-between">
                    <div>
                        <div class="aspect-[4/3] bg-[#12121d] border-b border-white/10 overflow-hidden relative">
                            @if($auction->image_url)
                                <img src="{{ asset('storage/' . $auction->image_url) }}" alt="{{ $auction->item_name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-xs font-mono text-zinc-600">NO_IMAGE</div>
                            @endif

                            <span class="absolute top-3 left-3 text-[10px] font-mono uppercase font-bold px-2.5 py-1 border {{ $isActive ? 'bg-[#a855f7] text-white border-[#a855f7]' : 'bg-[#07070b]/90 text-zinc-400 border-white/15' }}">
                                {{ $isActive ? 'LIVE' : 'SELESAI' }}
                            </span>
                        </div>

                        <div class="p-4 space-y-2">
                            <div class="text-[11px] font-mono uppercase text-zinc-400">{{ $auction->category }}</div>
                            <h2 class="font-display text-2xl uppercase text-white leading-tight">{{ $auction->item_name }}</h2>

                            <div class="pt-2 border-t border-white/10 flex items-baseline justify-between font-mono">
                                <span class="text-[10px] uppercase text-zinc-400">Bid Tertinggi</span>
                                <span class="text-base font-bold text-[#c084fc]">Rp {{ number_format($currentPrice, 0, ',', '.') }}</span>
                            </div>

                            <div class="flex items-center justify-between text-[11px] font-mono text-zinc-400">
                                <span>Berakhir</span>
                                <span>{{ $endTime->format('d M Y, H:i') }}</span>
                            </div>

                            <div class="text-[11px] font-mono text-zinc-300">
                                Leader:
                                @if($leaderName)
                                    <strong class="text-white">{{ $leaderName }}</strong>
                                @else
                                    <span class="text-zinc-500">Belum ada bid</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="p-4 pt-0 space-y-2.5">
                        @if($isActive)
                            @auth
                                @if(Auth::user()->role !== 'admin')
                                    <form action="{{ route('auction.bid', $auction->id) }}" method="POST" class="flex gap-2">
                                        @csrf
                                        <input type="number" name="bid_amount" min="{{ $minBid }}" step="1000" value="{{ $minBid }}" required
                                               class="w-full bg-[#07070b] border border-white/15 px-3 py-2 text-xs font-mono text-white focus:outline-none focus:border-[#a855f7]">
                                        <button type="submit"
                                                class="shrink-0 bg-[#a855f7] hover:bg-[#9333ea] text-white font-mono text-xs font-bold uppercase px-4 py-2 transition cursor-pointer">
                                            Bid
                                        </button>
                                    </form>
                                    <div class="text-[10px] font-mono text-zinc-500">
                                        Min. bid: Rp {{ number_format($minBid, 0, ',', '.') }}
                                    </div>
                                @else
                                    <div class="text-center font-mono text-[11px] text-zinc-400 py-2 border border-white/10 bg-[#12121d]">
                                        Mode Admin (Read Only)
                                    </div>
                                @endif
                            @else
                                <a href="{{ route('login') }}"
                                   class="block w-full text-center bg-[#a855f7] hover:bg-[#9333ea] text-white font-mono text-xs font-bold uppercase py-2.5 transition">
                                    Login untuk Bid
                                </a>
                            @endauth
                        @else
                            <div class="text-center font-mono text-xs uppercase text-zinc-500 py-2 border border-white/10 bg-[#12121d]">
                                Lelang Berakhir
                            </div>

                            @if($leaderName)
                                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                                   class="block w-full text-center bg-[#a855f7] hover:bg-[#9333ea] text-white font-mono text-xs font-bold uppercase py-2.5 transition">
                                    Konfirmasi Pemenang via WA ↗
                                </a>
                            @endif
                        @endif
                    </div>
                </article>
            @empty
                <div class="col-span-full py-16 text-center bg-[#0d0d14] border border-white/10 font-mono text-xs text-zinc-400">
                    Belum ada sesi lelang.
                </div>
            @endforelse
        </div>

    </main>
</body>
</html>