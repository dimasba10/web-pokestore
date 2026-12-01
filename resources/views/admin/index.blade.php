<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — POKESTORE</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-display { font-family: 'Anton', sans-serif; letter-spacing: 0.01em; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body class="bg-[#07070b] text-[#f4f3f8] min-h-screen antialiased selection:bg-[#a855f7] selection:text-white">

    <!-- Navbar Admin -->
    <header class="sticky top-0 z-40 bg-[#07070b]/90 backdrop-blur-md border-b border-white/10">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('admin') }}" class="font-display text-xl tracking-wide text-white uppercase">
                POKE<span class="text-[#a855f7]">STORE</span> <span class="text-zinc-500 text-base font-mono">ADMIN</span>
            </a>

            <div class="flex items-center gap-2">
                <a href="#pesanan"
                   class="hidden sm:inline-block text-[11px] font-mono uppercase tracking-wider px-3.5 py-2 bg-[#11111a] hover:border-[#a855f7] text-zinc-200 border border-white/15 transition">
                    Orders ({{ isset($orders) ? $orders->count() : 0 }})
                </a>
                <a href="{{ route('auction.index') }}"
                   class="text-[11px] font-mono uppercase tracking-wider px-3.5 py-2 bg-[#11111a] hover:bg-[#a855f7] text-white border border-white/15 transition">
                    Live Auction
                </a>
                <a href="{{ route('home') }}"
                   class="text-[11px] font-mono uppercase tracking-wider font-bold px-3.5 py-2 bg-[#a855f7] hover:bg-[#9333ea] text-white transition">
                    Etalase
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="text-[11px] font-mono uppercase tracking-wider px-3 py-2 text-zinc-400 hover:text-red-400 transition cursor-pointer">
                        Exit
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-5 sm:px-8 py-8 space-y-10">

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

        <!-- 1. KONFIRMASI PESANAN & CETAK RESI -->
        <section id="pesanan" class="bg-[#0d0d14] border border-white/10 p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-3">
                <h2 class="font-display text-2xl uppercase text-white">
                    PESANAN <span class="text-[#a855f7]">&amp; RESI</span>
                </h2>
                <a href="{{ route('admin.orders') }}"
                   class="text-[11px] font-mono uppercase tracking-wider px-3.5 py-1.5 bg-[#12121d] hover:border-[#a855f7] text-[#c084fc] border border-white/15 transition">
                    Semua Order ↗
                </a>
            </div>

            @php $orderList = $orders ?? collect(); @endphp

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="text-[11px] font-mono uppercase text-zinc-400 border-b border-white/10">
                        <tr>
                            <th class="py-3 px-3">Order</th>
                            <th class="py-3 px-3">Pembeli &amp; Item</th>
                            <th class="py-3 px-3">Total</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-3">Resi &amp; Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse($orderList as $order)
                            @php
                                $badgeClass = match($order->status) {
                                    'paid', 'shipped' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/40',
                                    'waiting_verification' => 'bg-[#a855f7]/20 text-[#e9d5ff] border-[#a855f7]/50',
                                    'expired', 'cancelled' => 'bg-red-500/15 text-red-300 border-red-500/40',
                                    default => 'bg-zinc-800 text-zinc-200 border-white/15',
                                };
                            @endphp
                            <tr class="hover:bg-white/[0.02] align-top">
                                <td class="py-3.5 px-3 font-mono">
                                    <div class="font-bold text-[#c084fc]">{{ $order->order_code }}</div>
                                    <div class="text-[11px] text-zinc-500 mt-0.5">{{ $order->created_at?->format('d M Y, H:i') }}</div>
                                    @if($order->status === 'pending_payment' && $order->expires_at)
                                        <div class="text-[10px] text-zinc-400 mt-1">Exp: {{ $order->expires_at->format('d M H:i') }}</div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-3">
                                    <div class="font-semibold text-white">{{ $order->user->name ?? '-' }}</div>
                                    <div class="text-[11px] text-zinc-400">{{ $order->user->email ?? '-' }}</div>
                                    <div class="mt-1.5 space-y-0.5 text-[11px] text-zinc-300 font-mono">
                                        @foreach($order->items as $item)
                                            <div>{{ $item->product_name }} ({{ $item->product_code }}) × {{ $item->quantity }}</div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="py-3.5 px-3 font-mono">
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
                                <td class="py-3.5 px-3">
                                    <span class="inline-block border px-2.5 py-1 text-[10px] font-mono uppercase font-bold {{ $badgeClass }}">
                                        {{ str_replace('_', ' ', $order->status) }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-3">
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
                                <td colspan="5" class="py-8 text-center font-mono text-zinc-500">Belum ada pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- 2. PRODUK ETALASE -->
        <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Form Tambah Produk -->
            <div class="bg-[#0d0d14] border border-white/10 p-6 h-fit space-y-4">
                <h2 class="font-display text-2xl uppercase text-white border-b border-white/10 pb-3">
                    TAMBAH <span class="text-[#a855f7]">PRODUK</span>
                </h2>

                <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-mono uppercase text-zinc-400 mb-1">Kode</label>
                        <input type="text" name="code" value="{{ old('code') }}" required placeholder="PKM-001"
                               class="w-full bg-[#07070b] border border-white/15 px-3 py-2 text-xs font-mono text-white focus:outline-none focus:border-[#a855f7]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-mono uppercase text-zinc-400 mb-1">Nama Produk</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Charizard ex SAR"
                               class="w-full bg-[#07070b] border border-white/15 px-3 py-2 text-xs text-white focus:outline-none focus:border-[#a855f7]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-mono uppercase text-zinc-400 mb-1">Kategori</label>
                        <select name="category"
                                class="w-full bg-[#07070b] border border-white/15 px-3 py-2 text-xs text-white focus:outline-none focus:border-[#a855f7]">
                            <option value="Kartu TCG">Kartu TCG</option>
                            <option value="Action Figure">Action Figure</option>
                            <option value="Merchandise">Merchandise</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-mono uppercase text-zinc-400 mb-1">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ old('price') }}" required placeholder="150000"
                               class="w-full bg-[#07070b] border border-white/15 px-3 py-2 text-xs font-mono text-white focus:outline-none focus:border-[#a855f7]">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-mono uppercase text-zinc-400 mb-1">Stok</label>
                            <input type="number" name="stock" value="{{ old('stock', 1) }}" required
                                   class="w-full bg-[#07070b] border border-white/15 px-3 py-2 text-xs font-mono text-white focus:outline-none focus:border-[#a855f7]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-mono uppercase text-zinc-400 mb-1">Kondisi</label>
                            <select name="condition"
                                    class="w-full bg-[#07070b] border border-white/15 px-3 py-2 text-xs text-white focus:outline-none focus:border-[#a855f7]">
                                <option value="New / Mint">New / Mint</option>
                                <option value="Second / Good">Second / Good</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-mono uppercase text-zinc-400 mb-1">Gambar</label>
                        <input type="file" name="image" accept="image/*"
                               class="w-full bg-[#07070b] border border-white/15 p-1.5 text-xs font-mono text-zinc-400 file:mr-2 file:py-1 file:px-2.5 file:border-0 file:bg-[#1a1a28] file:text-white file:text-xs">
                    </div>
                    <button type="submit"
                            class="w-full bg-[#a855f7] hover:bg-[#9333ea] text-white font-mono text-xs font-bold uppercase tracking-wider py-2.5 transition cursor-pointer">
                        Simpan Produk
                    </button>
                </form>
            </div>

            <!-- Tabel Daftar Produk -->
            <div class="lg:col-span-2 bg-[#0d0d14] border border-white/10 p-6 h-fit space-y-4">
                <h2 class="font-display text-2xl uppercase text-white border-b border-white/10 pb-3">
                    DAFTAR <span class="text-[#a855f7]">PRODUK</span>
                </h2>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="text-[11px] font-mono uppercase text-zinc-400 border-b border-white/10">
                            <tr>
                                <th class="py-3 px-3">Produk</th>
                                <th class="py-3 px-3">Harga</th>
                                <th class="py-3 px-3">Stok</th>
                                <th class="py-3 px-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @forelse($products as $product)
                                <tr class="hover:bg-white/[0.02]">
                                    <td class="py-3 px-3">
                                        <div class="flex items-center gap-3">
                                            <div class="w-11 h-11 bg-[#12121d] border border-white/10 overflow-hidden shrink-0 flex items-center justify-center">
                                                @if($product->image_url)
                                                    <img src="{{ asset('storage/' . $product->image_url) }}" class="w-full h-full object-cover">
                                                @else
                                                    <span class="text-[10px] font-mono text-zinc-600">N/A</span>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="flex items-center gap-2 font-mono text-[11px]">
                                                    <span class="text-[#c084fc] font-bold">{{ $product->code }}</span>
                                                    <span class="text-zinc-500">{{ $product->category }}</span>
                                                </div>
                                                <div class="font-semibold text-white">{{ $product->name }}</div>
                                                @if(!empty($product->condition))
                                                    <div class="text-[10px] font-mono text-zinc-400">{{ $product->condition }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-3 font-mono text-white">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-3 font-mono">
                                        <div class="flex items-center gap-2">
                                            <span class="{{ $product->stock <= 0 ? 'text-red-400 font-bold' : 'text-white' }}">{{ $product->stock }}</span>
                                            @if($product->stock > 0)
                                                <form action="{{ route('product.decrement', $product->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" title="Kurangi 1 stok"
                                                            class="bg-[#12121d] hover:bg-[#a855f7] text-[#c084fc] hover:text-white border border-white/15 px-2 py-0.5 text-[11px] font-bold cursor-pointer">
                                                        -1
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-3 px-3">
                                        <div class="flex items-center justify-end gap-2 font-mono text-[11px]">
                                            <button type="button"
                                                onclick="openEditModal(
                                                    '{{ route('product.update', $product->id) }}',
                                                    @js($product->code),
                                                    @js($product->name),
                                                    '{{ (int) $product->price }}',
                                                    '{{ $product->stock }}',
                                                    @js($product->condition ?? 'New / Mint'),
                                                    '{{ $product->image_url ? asset('storage/' . $product->image_url) : '' }}'
                                                )"
                                                class="bg-[#12121d] hover:bg-white hover:text-[#07070b] text-white border border-white/15 px-2.5 py-1 uppercase cursor-pointer">
                                                Edit
                                            </button>

                                            <form action="{{ route('product.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white border border-red-500/30 px-2.5 py-1 uppercase cursor-pointer">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center font-mono text-zinc-500">Belum ada produk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- 3. LELANG -->
        <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Form Tambah Lelang -->
            <div class="bg-[#0d0d14] border border-white/10 p-6 h-fit space-y-4">
                <h2 class="font-display text-2xl uppercase text-white border-b border-white/10 pb-3">
                    SESI <span class="text-[#a855f7]">LELANG</span>
                </h2>

                <form action="{{ route('auction.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-mono uppercase text-zinc-400 mb-1">Nama Item</label>
                        <input type="text" name="item_name" value="{{ old('item_name') }}" required placeholder="Pikachu Promo"
                               class="w-full bg-[#07070b] border border-white/15 px-3 py-2 text-xs text-white focus:outline-none focus:border-[#a855f7]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-mono uppercase text-zinc-400 mb-1">Kategori</label>
                        <select name="category"
                                class="w-full bg-[#07070b] border border-white/15 px-3 py-2 text-xs text-white focus:outline-none focus:border-[#a855f7]">
                            <option value="Kartu TCG">Kartu TCG</option>
                            <option value="Action Figure">Action Figure</option>
                            <option value="Merchandise">Merchandise</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-mono uppercase text-zinc-400 mb-1">Harga Awal (Rp)</label>
                        <input type="number" name="start_price" value="{{ old('start_price') }}" required placeholder="500000"
                               class="w-full bg-[#07070b] border border-white/15 px-3 py-2 text-xs font-mono text-white focus:outline-none focus:border-[#a855f7]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-mono uppercase text-zinc-400 mb-1">Waktu Berakhir</label>
                        <input type="datetime-local" name="end_time" value="{{ old('end_time') }}" required
                               class="w-full bg-[#07070b] border border-white/15 px-3 py-2 text-xs font-mono text-white focus:outline-none focus:border-[#a855f7]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-mono uppercase text-zinc-400 mb-1">Gambar</label>
                        <input type="file" name="image" accept="image/*"
                               class="w-full bg-[#07070b] border border-white/15 p-1.5 text-xs font-mono text-zinc-400 file:mr-2 file:py-1 file:px-2.5 file:border-0 file:bg-[#1a1a28] file:text-white file:text-xs">
                    </div>
                    <button type="submit"
                            class="w-full bg-[#a855f7] hover:bg-[#9333ea] text-white font-mono text-xs font-bold uppercase tracking-wider py-2.5 transition cursor-pointer">
                        Rilis Lelang
                    </button>
                </form>
            </div>

            <!-- Tabel Daftar Lelang -->
            <div class="lg:col-span-2 bg-[#0d0d14] border border-white/10 p-6 h-fit space-y-4">
                <h2 class="font-display text-2xl uppercase text-white border-b border-white/10 pb-3">
                    DAFTAR <span class="text-[#a855f7]">LELANG</span>
                </h2>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="text-[11px] font-mono uppercase text-zinc-400 border-b border-white/10">
                            <tr>
                                <th class="py-3 px-3">Item</th>
                                <th class="py-3 px-3">Bid Tertinggi</th>
                                <th class="py-3 px-3">Berakhir</th>
                                <th class="py-3 px-3">Status</th>
                                <th class="py-3 px-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @forelse($auctions as $auction)
                                <tr class="hover:bg-white/[0.02]">
                                    <td class="py-3 px-3">
                                        <div class="font-semibold text-white">{{ $auction->item_name }}</div>
                                        <div class="text-[11px] font-mono text-zinc-400">{{ $auction->category }}</div>
                                    </td>
                                    <td class="py-3 px-3 font-mono text-[#c084fc] font-bold">
                                        Rp {{ number_format($auction->current_bid ?? $auction->start_price, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-3 font-mono text-zinc-300">
                                        {{ \Carbon\Carbon::parse($auction->end_time)->format('d M Y, H:i') }}
                                    </td>
                                    <td class="py-3 px-3 font-mono text-[10px] uppercase font-bold">
                                        @if($auction->status === 'active' && \Carbon\Carbon::now()->lessThan(\Carbon\Carbon::parse($auction->end_time)))
                                            <span class="bg-[#a855f7]/20 text-[#e9d5ff] border border-[#a855f7]/50 px-2 py-1">Aktif</span>
                                        @else
                                            <span class="bg-zinc-800 text-zinc-400 border border-white/10 px-2 py-1">Selesai</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3 text-right">
                                        <form action="{{ route('auction.destroy', $auction->id) }}" method="POST" onsubmit="return confirm('Hapus item lelang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white border border-red-500/30 px-2.5 py-1 font-mono text-[11px] uppercase cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center font-mono text-zinc-500">Belum ada lelang.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

    </main>

    <!-- Modal Edit Produk -->
    <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 p-4">
        <div class="bg-[#0d0d14] border border-white/15 max-w-md w-full p-6 space-y-4">
            <div class="flex justify-between items-center border-b border-white/10 pb-3">
                <h3 class="font-display text-xl uppercase text-white">
                    EDIT <span id="editCodeLabel" class="text-[#c084fc] font-mono text-sm"></span>
                </h3>
                <button type="button" onclick="closeEditModal()" class="text-zinc-400 hover:text-white font-mono text-xs cursor-pointer">✕</button>
            </div>

            <form id="editForm" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-[11px] font-mono uppercase text-zinc-400 mb-1">Nama Produk</label>
                    <input type="text" id="editName" name="name" required
                           class="w-full bg-[#07070b] border border-white/15 px-3 py-2 text-xs text-white focus:outline-none focus:border-[#a855f7]">
                </div>

                <div class="grid grid-cols-3 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-mono uppercase text-zinc-400 mb-1">Harga</label>
                        <input type="number" id="editPrice" name="price" required
                               class="w-full bg-[#07070b] border border-white/15 px-2.5 py-2 text-xs font-mono text-white focus:outline-none focus:border-[#a855f7]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-mono uppercase text-zinc-400 mb-1">Stok</label>
                        <input type="number" id="editStock" name="stock" required
                               class="w-full bg-[#07070b] border border-white/15 px-2.5 py-2 text-xs font-mono text-white focus:outline-none focus:border-[#a855f7]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-mono uppercase text-zinc-400 mb-1">Kondisi</label>
                        <select id="editCondition" name="condition"
                                class="w-full bg-[#07070b] border border-white/15 px-2 py-2 text-xs text-white focus:outline-none focus:border-[#a855f7]">
                            <option value="New / Mint">New / Mint</option>
                            <option value="Second / Good">Second / Good</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-mono uppercase text-zinc-400 mb-1">Gambar Baru (Opsional)</label>
                    <div id="editImagePreviewWrap" class="mb-2 hidden">
                        <img id="editImagePreview" src="" alt="Preview" class="w-16 h-16 object-cover border border-white/15">
                    </div>
                    <input type="file" name="image" accept="image/*"
                           class="w-full bg-[#07070b] border border-white/15 p-1.5 text-xs font-mono text-zinc-400 file:mr-2 file:py-1 file:px-2.5 file:border-0 file:bg-[#1a1a28] file:text-white file:text-xs">
                </div>

                <div class="flex gap-2.5 pt-2 font-mono text-xs uppercase">
                    <button type="button" onclick="closeEditModal()"
                            class="w-1/2 bg-[#12121d] hover:bg-white/10 text-zinc-300 border border-white/15 py-2.5 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="w-1/2 bg-[#a855f7] hover:bg-[#9333ea] text-white font-bold py-2.5 cursor-pointer">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(updateUrl, code, name, price, stock, condition, imageUrl) {
            const modal = document.getElementById('editModal');
            document.getElementById('editForm').action = updateUrl;
            document.getElementById('editCodeLabel').textContent = code;
            document.getElementById('editName').value = name;
            document.getElementById('editPrice').value = price;
            document.getElementById('editStock').value = stock;
            document.getElementById('editCondition').value = condition || 'New / Mint';

            const previewWrap = document.getElementById('editImagePreviewWrap');
            const previewImg = document.getElementById('editImagePreview');
            if (imageUrl) {
                previewImg.src = imageUrl;
                previewWrap.classList.remove('hidden');
            } else {
                previewWrap.classList.add('hidden');
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditModal() {
            const modal = document.getElementById('editModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</body>
</html>