<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya — POKESTORE</title>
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
                <a href="{{ route('cart.index') }}"
                   class="text-[11px] font-mono uppercase tracking-wider px-3.5 py-2 bg-[#11111a] hover:border-[#a855f7] text-white border border-white/15 transition">
                    Cart
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-5 sm:px-8 py-8 space-y-6">

        <h1 class="font-display text-3xl sm:text-4xl uppercase text-white border-b border-white/10 pb-4">
            PESANAN <span class="text-[#a855f7]">SAYA</span>
        </h1>

        <div class="bg-[#0d0d14] border border-white/10 overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="text-[11px] font-mono uppercase text-zinc-400 border-b border-white/10">
                    <tr>
                        <th class="py-3 px-4">Order</th>
                        <th class="py-3 px-4">Total</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Resi</th>
                        <th class="py-3 px-4 text-right">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse($orders as $order)
                        @php
                            $badgeClass = match($order->status) {
                                'paid', 'shipped' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/40',
                                'waiting_verification' => 'bg-[#a855f7]/20 text-[#e9d5ff] border-[#a855f7]/50',
                                'expired', 'cancelled' => 'bg-red-500/15 text-red-300 border-red-500/40',
                                default => 'bg-zinc-800 text-zinc-200 border-white/15',
                            };
                        @endphp
                        <tr class="hover:bg-white/[0.02]">
                            <td class="py-3.5 px-4 font-mono">
                                <div class="font-bold text-[#c084fc]">{{ $order->order_code }}</div>
                                <div class="text-[11px] text-zinc-500">{{ $order->created_at?->format('d M Y, H:i') }}</div>
                            </td>
                            <td class="py-3.5 px-4 font-mono font-bold text-white">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-block border px-2.5 py-1 text-[10px] font-mono uppercase font-bold {{ $badgeClass }}">
                                    {{ str_replace('_', ' ', $order->status) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-xs text-zinc-300">
                                @if($order->tracking_number)
                                    <span class="text-[#c084fc]">{{ strtoupper($order->courier ?? '') }}</span> {{ $order->tracking_number }}
                                @else
                                    <span class="text-zinc-500">-</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('orders.show', $order->id) }}"
                                   class="inline-block bg-[#a855f7] hover:bg-[#9333ea] text-white font-mono text-[11px] font-bold uppercase px-3 py-1.5 transition">
                                    Bayar / Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center font-mono text-zinc-500">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </main>
</body>
</html>