<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan — POKESTORE Admin</title>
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
            <a href="{{ route('admin.orders') }}" class="font-display text-xl tracking-wide text-white uppercase">
                POKE<span class="text-[#a855f7]">STORE</span> <span class="text-zinc-500 text-base font-mono">ORDERS</span>
            </a>

            <div class="flex items-center gap-2">
                <a href="{{ route('admin') }}"
                   class="text-[11px] font-mono uppercase tracking-wider px-3.5 py-2 bg-[#11111a] hover:border-[#a855f7] text-white border border-white/15 transition">
                    Panel Admin
                </a>
                <a href="{{ route('home') }}"
                   class="text-[11px] font-mono uppercase tracking-wider font-bold px-3.5 py-2 bg-[#a855f7] hover:bg-[#9333ea] text-white transition">
                    Etalase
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

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-white/10 pb-4">
            <h1 class="font-display text-3xl sm:text-4xl uppercase text-white">
                SEMUA <span class="text-[#a855f7]">PESANAN</span>
            </h1>
            <span class="text-xs font-mono text-zinc-400">Total: <strong class="text-white">{{ $orders->count() }}</strong></span>
        </div>

        <div class="bg-[#0d0d14] border border-white/10 overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="text-[11px] font-mono uppercase text-zinc-400 border-b border-white/10">
                    <tr>
                        <th class="py-3 px-4">Order</th>
                        <th class="py-3 px-4">Pembeli &amp; Item</th>
                        <th class="py-3 px-4">Total</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Resi &amp; Aksi</th>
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
                        <tr class="hover:bg-white/[0.02] align-top">
                            <td class="py-3.5 px-4 font-mono">
                                <div class="font-bold text-[#c084fc]">{{ $order->order_code }}</div>
                                <div class="text-[11px] text-zinc-500 mt-0.5">{{ $order->created_at?->format('d M Y, H:i') }}</div>
                                @if($order->status === 'pending_payment' && $order->expires_at)
                                    <div class="text-[10px] text-zinc-400 mt-1">Exp: {{ $order->expires_at->format('d M H:i') }}</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-white">{{ $order->user->name ?? '-' }}</div>
                                <div class="text-[11px] text-zinc-400">{{ $order->user->email ?? '-' }}</div>
                                <div class="mt-1.5 space-y-0.5 text-[11px] text-zinc-300 font-mono">
                                    @foreach($order->items as $item)
                                        <div>{{ $item->product_name }} ({{ $item->product_code }}) × {{ $item->quantity }}</div>
                                    @endforeach
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-mono">
                                <div class="font-bold text-white">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                                @if($order->payment_proof_url)
                                    <a href="{{ asset('storage/' . $order->payment_proof_url) }}" target="_blank"
                                       class="inline-block mt-1 text-[11px] text-[#c084fc] hover:underline">
                                        Bukti Bayar ↗
                                    </a>
                                @else
                                    <div class="text-[11px] text-zinc-500 mt-1">Belum ada bukti</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-block border px-2.5 py-1 text-[10px] font-mono uppercase font-bold {{ $badgeClass }}">
                                    {{ str_replace('_', ' ', $order->status) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($order->status !== 'expired')
                                    <form action="{{ route('admin.orders.ship', $order->id) }}" method="POST" class="flex flex-wrap items-center gap-2">
                                        @csrf
                                        <input type="text" name="courier" value="{{ $order->courier ?? 'JNE' }}" placeholder="Kurir" required
                                               class="w-20 bg-[#07070b] border border-white/15 px-2.5 py-1.5 text-xs font-mono text-white focus:outline-none focus:border-[#a855f7]">
                                        <input type="text" name="tracking_number" value="{{ $order->tracking_number }}" placeholder="No. Resi" required
                                               class="w-36 bg-[#07070b] border border-white/15 px-2.5 py-1.5 text-xs font-mono text-white focus:outline-none focus:border-[#a855f7]">
                                        <button type="submit"
                                                class="bg-[#a855f7] hover:bg-[#9333ea] text-white px-3 py-1.5 font-mono text-[11px] font-bold uppercase cursor-pointer">
                                            Simpan
                                        </button>
                                        @if($order->tracking_number)
                                            <a href="{{ route('admin.orders.receipt', $order->id) }}" target="_blank"
                                               class="bg-white hover:bg-zinc-200 text-[#07070b] px-3 py-1.5 font-mono text-[11px] font-bold uppercase">
                                                Cetak Resi
                                            </a>
                                        @endif
                                    </form>
                                @else
                                    <span class="text-[11px] font-mono text-red-400">Expired (stok kembali)</span>
                                @endif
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