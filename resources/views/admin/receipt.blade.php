<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resi {{ $order->order_code }} — POKESTORE</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-display { font-family: 'Anton', sans-serif; letter-spacing: 0.01em; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; color: #07070b !important; }
            .print-sheet { border: 1px solid #07070b !important; background: #ffffff !important; color: #07070b !important; }
        }
    </style>
</head>
<body class="bg-[#07070b] text-[#f4f3f8] min-h-screen py-8 px-4 antialiased">

    <div class="max-w-2xl mx-auto space-y-4">
        <div class="no-print flex items-center justify-between">
            <a href="{{ route('admin') }}"
               class="text-xs font-mono uppercase tracking-wider text-zinc-400 hover:text-white">
                ← Kembali ke Admin
            </a>
            <button type="button" onclick="window.print()"
                    class="bg-[#a855f7] hover:bg-[#9333ea] text-white font-mono text-xs font-bold uppercase tracking-wider px-4 py-2 cursor-pointer">
                Cetak Label Resi
            </button>
        </div>

        <div class="print-sheet bg-[#0d0d14] border border-white/15 p-6 sm:p-8 space-y-6">
            <div class="flex items-start justify-between border-b border-white/10 pb-4">
                <div>
                    <div class="font-display text-2xl uppercase">
                        POKE<span class="text-[#a855f7]">STORE</span>
                    </div>
                    <p class="text-[11px] font-mono text-zinc-400 mt-0.5">SHIPPING LABEL / RECEIPT</p>
                </div>
                <div class="text-right font-mono">
                    <div class="text-xs font-bold text-[#c084fc]">{{ $order->order_code }}</div>
                    <div class="text-[11px] text-zinc-400">{{ $order->created_at?->format('d M Y, H:i') }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs border-b border-white/10 pb-4">
                <div>
                    <span class="text-[10px] font-mono uppercase text-zinc-400 block">Penerima</span>
                    <div class="font-bold text-sm mt-0.5">{{ $order->user->name ?? '-' }}</div>
                    <div class="text-zinc-400 font-mono text-[11px]">{{ $order->user->email ?? '-' }}</div>
                    @if(!empty($order->shipping_address))
                        <div class="text-zinc-300 mt-1.5 leading-relaxed">{{ $order->shipping_address }}</div>
                    @endif
                </div>
                <div class="sm:text-right font-mono">
                    <span class="text-[10px] font-mono uppercase text-zinc-400 block">Pengiriman</span>
                    <div class="font-bold text-sm mt-0.5">{{ strtoupper($order->courier ?? 'KURIR') }}</div>
                    <div class="text-[#c084fc] font-bold mt-1">{{ $order->tracking_number ?? '-' }}</div>
                    <div class="text-[10px] uppercase text-zinc-400 mt-1">Status: {{ str_replace('_', ' ', $order->status) }}</div>
                </div>
            </div>

            <div class="space-y-2 text-xs">
                <div class="text-[10px] font-mono uppercase text-zinc-400">Daftar Item</div>
                <div class="divide-y divide-white/10 border-y border-white/10">
                    @foreach($order->items as $item)
                        <div class="py-2.5 flex items-center justify-between gap-3">
                            <div>
                                <span class="font-semibold">{{ $item->product_name }}</span>
                                <span class="font-mono text-[11px] text-zinc-400">({{ $item->product_code }})</span>
                            </div>
                            <div class="font-mono">
                                {{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-between font-mono pt-1">
                <span class="text-xs uppercase text-zinc-400">Total Pembayaran</span>
                <span class="text-lg font-bold text-[#c084fc]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

</body>
</html>