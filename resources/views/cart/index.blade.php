<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang — POKESTORE</title>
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
                <a href="{{ route('orders.index') }}"
                   class="text-[11px] font-mono uppercase tracking-wider px-3.5 py-2 bg-[#11111a] hover:border-[#a855f7] text-white border border-white/15 transition">
                    Pesanan Saya
                </a>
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

        <h1 class="font-display text-3xl sm:text-4xl uppercase text-white border-b border-white/10 pb-4">
            KERANJANG <span class="text-[#a855f7]">BELANJA</span>
        </h1>

        @php
            $items = $cartItems ?? collect();
            $removeRouteName = collect(['cart.remove', 'cart.destroy', 'cart.delete'])
                ->first(fn ($name) => \Illuminate\Support\Facades\Route::has($name));
        @endphp

        @if($items->isEmpty())
            <div class="bg-[#0d0d14] border border-white/10 p-12 text-center space-y-4">
                <p class="font-mono text-xs text-zinc-400">Keranjang masih kosong.</p>
                <a href="{{ route('home') }}"
                   class="inline-block bg-[#a855f7] hover:bg-[#9333ea] text-white font-mono text-xs font-bold uppercase px-5 py-2.5 transition">
                    Belanja Sekarang
                </a>
            </div>
        @else
            @php $subtotal = 0; @endphp
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-[#0d0d14] border border-white/10 divide-y divide-white/10">
                    @foreach($items as $item)
                        @php
                            $lineTotal = ($item->product->price ?? 0) * $item->quantity;
                            $subtotal += $lineTotal;
                        @endphp
                        <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-3.5">
                                <div class="w-16 h-16 bg-[#12121d] border border-white/10 overflow-hidden shrink-0">
                                    @if(!empty($item->product->image_url))
                                        <img src="{{ asset('storage/' . $item->product->image_url) }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <div>
                                    <div class="font-mono text-[11px] text-[#c084fc] font-bold">{{ $item->product->code ?? '-' }}</div>
                                    <div class="font-semibold text-sm text-white">{{ $item->product->name ?? 'Produk' }}</div>
                                    <div class="font-mono text-xs text-zinc-400 mt-0.5">
                                        Rp {{ number_format($item->product->price ?? 0, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between sm:justify-end gap-3 font-mono">
                                @if(\Illuminate\Support\Facades\Route::has('cart.update'))
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" min="1" max="{{ $item->product->stock ?? 99 }}" value="{{ $item->quantity }}"
                                               class="w-16 bg-[#07070b] border border-white/15 px-2 py-1 text-xs text-white text-center">
                                        <button type="submit"
                                                class="bg-[#12121d] hover:border-[#a855f7] text-zinc-200 border border-white/15 px-2.5 py-1 text-[11px] uppercase cursor-pointer">
                                            Update
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-zinc-300">× {{ $item->quantity }}</span>
                                @endif

                                <div class="text-xs font-bold text-white min-w-[95px] text-right">
                                    Rp {{ number_format($lineTotal, 0, ',', '.') }}
                                </div>

                                @if($removeRouteName)
                                    <form action="{{ route($removeRouteName, $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white border border-red-500/30 px-2.5 py-1 text-[11px] uppercase cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="bg-[#0d0d14] border border-white/10 p-6 h-fit space-y-4">
                    <h2 class="font-display text-2xl uppercase text-white border-b border-white/10 pb-3">
                        CHECKOUT <span class="text-[#a855f7]">QRIS</span>
                    </h2>

                    <div class="flex items-center justify-between font-mono text-xs">
                        <span class="text-zinc-400">Total Tagihan</span>
                        <span class="text-base font-bold text-[#c084fc]">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>

                    <form action="{{ route('orders.checkout') }}" method="POST" class="space-y-3.5">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-mono uppercase text-zinc-400 mb-1">Alamat Pengiriman</label>
                            <textarea name="shipping_address" rows="3" required placeholder="Alamat lengkap &amp; no. HP"
                                      class="w-full bg-[#07070b] border border-white/15 p-3 text-xs text-white focus:outline-none focus:border-[#a855f7]">{{ old('shipping_address') }}</textarea>
                        </div>

                        <p class="text-[11px] font-mono text-zinc-400">
                            Batas pembayaran QRIS: <strong class="text-white">24 jam</strong>.
                        </p>

                        <button type="submit"
                                class="w-full bg-[#a855f7] hover:bg-[#9333ea] text-white font-mono text-xs font-bold uppercase tracking-wider py-3 transition cursor-pointer">
                            Buat Pesanan QRIS
                        </button>
                    </form>
                </div>
            </div>
        @endif

    </main>
</body>
</html>