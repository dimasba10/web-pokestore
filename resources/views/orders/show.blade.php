<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order {{ $order->order_code }} — POKESTORE</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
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
            <a href="{{ route('orders.index') }}"
               class="text-[11px] font-mono uppercase tracking-wider px-3.5 py-2 bg-[#11111a] hover:border-[#a855f7] text-white border border-white/15 transition">
                ← Pesanan Saya
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-5 sm:px-8 py-8 space-y-6">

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

        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 pb-4">
            <div>
                <span class="text-[11px] font-mono text-[#c084fc] font-bold">{{ $order->order_code }}</span>
                <h1 class="font-display text-3xl uppercase text-white">DETAIL <span class="text-[#a855f7]">ORDER</span></h1>
            </div>
            <span class="border border-white/15 bg-[#12121d] px-3 py-1 font-mono text-[11px] uppercase font-bold">
                {{ str_replace('_', ' ', $order->status) }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- QRIS & Upload Bukti -->
            <div class="bg-[#0d0d14] border border-white/10 p-6 space-y-4">
                <h2 class="font-display text-2xl uppercase text-white border-b border-white/10 pb-2">
                    PEMBAYARAN <span class="text-[#a855f7]">QRIS</span>
                </h2>

                <div class="font-mono text-xs space-y-1.5">
                    <div class="flex justify-between">
                        <span class="text-zinc-400">Total Tagihan</span>
                        <span class="font-bold text-base text-[#c084fc]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                    @if($order->expires_at)
                        <div class="flex justify-between">
                            <span class="text-zinc-400">Batas Bayar (24 Jam)</span>
                            <span class="text-white">{{ $order->expires_at->format('d M Y, H:i') }}</span>
                        </div>
                    @endif
                </div>

                @php
                    $staticQris = collect(['images/qris.png', 'images/qris.jpg', 'images/qris.jpeg', 'images/qris.webp'])
                        ->first(fn ($path) => file_exists(public_path($path)));
                    $qrisText = $order->qris_string
                        ?? $order->qr_string
                        ?? ('POKESTORE|' . $order->order_code . '|IDR|' . (int) $order->total_amount);
                @endphp

                @if(!empty($order->qris_image_url))
                    <div class="bg-white p-3 w-48 mx-auto">
                        <img src="{{ asset('storage/' . $order->qris_image_url) }}" alt="QRIS" class="w-full h-auto">
                    </div>
                @elseif($staticQris)
                    <div class="bg-white p-3 w-48 mx-auto">
                        <img src="{{ asset($staticQris) }}" alt="QRIS" class="w-full h-auto">
                    </div>
                @else
                    <div class="bg-white p-3 w-48 mx-auto flex flex-col items-center gap-2 text-[#07070b]">
                        <div id="qris-canvas" class="flex items-center justify-center"></div>
                        <span class="text-[10px] font-mono font-bold tracking-wider">{{ $order->order_code }}</span>
                    </div>
                @endif

                @if($order->payment_proof_url)
                    <div class="text-xs font-mono">
                        <a href="{{ asset('storage/' . $order->payment_proof_url) }}" target="_blank" class="text-[#c084fc] hover:underline">
                            Lihat Bukti Pembayaran Terunggah ↗
                        </a>
                    </div>
                @endif

                @if(in_array($order->status, ['pending_payment', 'waiting_verification']))
                    <form action="{{ route('orders.proof', $order->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3 pt-2 border-t border-white/10">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-mono uppercase text-zinc-400 mb-1">Upload Bukti Bayar</label>
                            <input type="file" name="payment_proof" accept="image/*" required
                                   class="w-full bg-[#07070b] border border-white/15 p-1.5 text-xs font-mono text-zinc-400 file:mr-2 file:py-1 file:px-2.5 file:border-0 file:bg-[#1a1a28] file:text-white file:text-xs">
                        </div>
                        <button type="submit"
                                class="w-full bg-[#a855f7] hover:bg-[#9333ea] text-white font-mono text-xs font-bold uppercase py-2.5 transition cursor-pointer">
                            Kirim Bukti
                        </button>
                    </form>
                @endif
            </div>

            <!-- Item & Pengiriman -->
            <div class="bg-[#0d0d14] border border-white/10 p-6 space-y-4">
                <h2 class="font-display text-2xl uppercase text-white border-b border-white/10 pb-2">
                    ITEM &amp; <span class="text-[#a855f7]">PENGIRIMAN</span>
                </h2>

                <div class="divide-y divide-white/10 text-xs">
                    @foreach($order->items as $item)
                        <div class="py-2.5 flex justify-between gap-3">
                            <div>
                                <div class="font-semibold text-white">{{ $item->product_name }}</div>
                                <div class="font-mono text-[11px] text-zinc-400">{{ $item->product_code }} × {{ $item->quantity }}</div>
                            </div>
                            <div class="font-mono text-white">
                                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                </div>

                @if(!empty($order->shipping_address))
                    <div class="text-xs border-t border-white/10 pt-3">
                        <span class="text-[10px] font-mono uppercase text-zinc-400 block mb-1">Alamat</span>
                        <p class="text-zinc-300 leading-relaxed">{{ $order->shipping_address }}</p>
                    </div>
                @endif

                @if($order->tracking_number)
                    <div class="bg-[#12121d] border border-[#a855f7]/30 p-3.5 font-mono text-xs space-y-1">
                        <div class="text-[10px] uppercase text-[#c084fc] font-bold">Informasi Resi</div>
                        <div>Kurir: <strong class="text-white">{{ strtoupper($order->courier ?? '-') }}</strong></div>
                        <div>No. Resi: <strong class="text-white">{{ $order->tracking_number }}</strong></div>
                    </div>
                @endif
            </div>
        </div>

    </main>

    <script>
        (function () {
            const target = document.getElementById('qris-canvas');
            if (target && typeof QRCode !== 'undefined') {
                new QRCode(target, {
                    text: @js($qrisText),
                    width: 160,
                    height: 160,
                    colorDark: '#07070b',
                    colorLight: '#ffffff',
                    correctLevel: QRCode.CorrectLevel.M
                });
            }
        })();
    </script>
</body>
</html>