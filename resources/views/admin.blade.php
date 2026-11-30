<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PokeStore - Panel Penjual</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-heading { font-family: 'Space Grotesk', sans-serif; }
    </style>
</head>
<body class="bg-[#090a0f] text-slate-100 min-h-screen">
    <!-- Navbar Admin -->
    <header class="bg-[#11131c] border-b border-white/5 py-4 px-6 flex flex-wrap justify-between items-center gap-3 sticky top-0 z-40">
        <div class="flex items-center space-x-3">
            <span class="w-3 h-3 rounded-full bg-amber-400"></span>
            <h1 class="font-heading text-lg font-bold text-white">Panel Admin PokeStore</h1>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('auction.index') }}" class="text-xs font-semibold bg-amber-400/10 text-amber-300 hover:bg-amber-400 hover:text-slate-950 border border-amber-500/20 px-4 py-2 rounded-xl transition">
                ⚡ Lihat Ruang Lelang
            </a>
            <a href="{{ route('home') }}" class="text-xs font-semibold bg-white/5 hover:bg-white/10 border border-white/10 px-4 py-2 rounded-xl transition">
                ← Lihat Etalase Pembeli
            </a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="text-xs font-semibold bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white border border-red-500/20 px-3 py-2 rounded-xl transition">
                    Logout
                </button>
            </form>
        </div>
    </header>

    <main class="max-w-7xl mx-auto p-6 space-y-8 mt-4">
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 text-xs p-4 rounded-2xl">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-500/10 border border-red-500/20 text-red-300 text-xs p-4 rounded-2xl">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/20 text-red-300 text-xs p-4 rounded-2xl">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- BAGIAN 1: ETALASE PRODUK -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Form Tambah Produk -->
            <div class="bg-[#11131c] border border-white/5 p-6 rounded-3xl shadow-xl h-fit">
                <h2 class="font-heading text-base font-bold mb-4 text-amber-400 flex items-center gap-2">
                    <span>➕</span> Tambah Produk Baru
                </h2>

                <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Kode Produk</label>
                        <input type="text" name="code" value="{{ old('code') }}" required placeholder="Contoh: PKM-001" class="w-full bg-[#090a0f] border border-white/10 rounded-xl p-3 text-xs text-slate-200 focus:outline-none focus:border-amber-400">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Nama Produk</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Charizard Holo" class="w-full bg-[#090a0f] border border-white/10 rounded-xl p-3 text-xs text-slate-200 focus:outline-none focus:border-amber-400">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Kategori</label>
                        <select name="category" class="w-full bg-[#090a0f] border border-white/10 rounded-xl p-3 text-xs text-slate-200 focus:outline-none focus:border-amber-400">
                            <option value="Kartu TCG">Kartu TCG</option>
                            <option value="Action Figure">Action Figure</option>
                            <option value="Merchandise">Merchandise</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ old('price') }}" required placeholder="150000" class="w-full bg-[#090a0f] border border-white/10 rounded-xl p-3 text-xs text-slate-200 focus:outline-none focus:border-amber-400">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Stok</label>
                            <input type="number" name="stock" value="{{ old('stock', 1) }}" required class="w-full bg-[#090a0f] border border-white/10 rounded-xl p-3 text-xs text-slate-200 focus:outline-none focus:border-amber-400">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Kondisi</label>
                            <select name="condition" class="w-full bg-[#090a0f] border border-white/10 rounded-xl p-3 text-xs text-slate-200 focus:outline-none focus:border-amber-400">
                                <option value="New / Mint">New / Mint</option>
                                <option value="Second / Good">Second / Good</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Upload Gambar</label>
                        <input type="file" name="image" accept="image/*" class="w-full bg-[#090a0f] border border-white/10 rounded-xl p-2.5 text-xs text-slate-400">
                    </div>
                    <button type="submit" class="w-full bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold py-3 rounded-xl transition text-xs">Simpan Produk</button>
                </form>
            </div>

            <!-- Tabel Daftar Produk -->
            <div class="lg:col-span-2 bg-[#11131c] border border-white/5 p-6 rounded-3xl shadow-xl h-fit">
                <h2 class="font-heading text-base font-bold mb-4 text-amber-400">📦 Daftar Produk Toko</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#090a0f] text-slate-400 uppercase tracking-wider">
                            <tr>
                                <th class="p-3.5 rounded-l-xl">Gambar</th>
                                <th class="p-3.5">Kode</th>
                                <th class="p-3.5">Nama Produk</th>
                                <th class="p-3.5">Harga</th>
                                <th class="p-3.5">Stok</th>
                                <th class="p-3.5 text-center rounded-r-xl">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse($products as $product)
                                <tr class="hover:bg-white/[0.02]">
                                    <td class="p-3.5">
                                        <div class="w-12 h-12 rounded-lg bg-[#090a0f] overflow-hidden border border-white/10 flex items-center justify-center">
                                            @if($product->image_url)
                                                <img src="{{ asset('storage/' . $product->image_url) }}" class="w-full h-full object-cover">
                                            @else
                                                <span class="text-[10px] text-slate-600">No img</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="p-3.5 font-mono text-amber-400 font-bold">{{ $product->code }}</td>
                                    <td class="p-3.5 font-semibold text-white">{{ $product->name }}</td>
                                    <td class="p-3.5 font-mono">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    <td class="p-3.5 font-mono">
                                        <div class="flex items-center gap-2">
                                            <span class="{{ $product->stock <= 0 ? 'text-red-400 font-bold' : 'text-white' }}">{{ $product->stock }}</span>
                                            @if($product->stock > 0)
                                                <form action="{{ route('product.decrement', $product->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" title="Kurangi 1 stok (deal di WA)" class="bg-amber-400/15 text-amber-300 hover:bg-amber-400 hover:text-slate-950 px-2 py-0.5 rounded-md text-[11px] font-bold transition">
                                                        -1
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-[10px] text-red-400 font-sans font-semibold">Habis</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="p-3.5">
                                        <div class="flex items-center justify-center gap-2">
                                            <button type="button"
                                                onclick="openEditModal(
                                                    '{{ route('product.update', $product->id) }}',
                                                    @js($product->code),
                                                    @js($product->name),
                                                    '{{ (int) $product->price }}',
                                                    '{{ $product->stock }}',
                                                    '{{ $product->image_url ? asset('storage/' . $product->image_url) : '' }}'
                                                )"
                                                class="bg-sky-500/10 text-sky-400 hover:bg-sky-500 hover:text-slate-950 px-3 py-1.5 rounded-lg font-bold transition">
                                                Edit
                                            </button>

                                            <form action="{{ route('product.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white px-3 py-1.5 rounded-lg font-bold transition">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-slate-500">Belum ada produk yang dimasukkan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- BAGIAN 2: MANAJEMEN LELANG -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 pt-4 border-t border-white/5">
            <!-- Form Tambah Item Lelang -->
            <div class="bg-[#11131c] border border-amber-500/20 p-6 rounded-3xl shadow-xl h-fit">
                <h2 class="font-heading text-base font-bold mb-4 text-amber-400 flex items-center gap-2">
                    <span>⚡</span> Tambah Item Lelang
                </h2>

                <form action="{{ route('auction.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Nama Barang Lelang</label>
                        <input type="text" name="item_name" value="{{ old('item_name') }}" required placeholder="Contoh: Pikachu Illustrator Promo" class="w-full bg-[#090a0f] border border-white/10 rounded-xl p-3 text-xs text-slate-200 focus:outline-none focus:border-amber-400">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Kategori</label>
                        <select name="category" class="w-full bg-[#090a0f] border border-white/10 rounded-xl p-3 text-xs text-slate-200 focus:outline-none focus:border-amber-400">
                            <option value="Kartu TCG">Kartu TCG</option>
                            <option value="Action Figure">Action Figure</option>
                            <option value="Merchandise">Merchandise</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Harga Awal (Rp)</label>
                        <input type="number" name="start_price" value="{{ old('start_price') }}" required placeholder="500000" class="w-full bg-[#090a0f] border border-white/10 rounded-xl p-3 text-xs text-slate-200 focus:outline-none focus:border-amber-400">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Batas Waktu Lelang (Selesai)</label>
                        <input type="datetime-local" name="end_time" value="{{ old('end_time') }}" required class="w-full bg-[#090a0f] border border-white/10 rounded-xl p-3 text-xs text-slate-200 focus:outline-none focus:border-amber-400">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Gambar Barang Lelang</label>
                        <input type="file" name="image" accept="image/*" class="w-full bg-[#090a0f] border border-white/10 rounded-xl p-2.5 text-xs text-slate-400">
                    </div>

                    <button type="submit" class="w-full bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold py-3 rounded-xl transition text-xs shadow-lg shadow-amber-400/10">
                        Rilis Item Lelang
                    </button>
                </form>
            </div>

            <!-- Tabel Daftar Item Lelang -->
            <div class="lg:col-span-2 bg-[#11131c] border border-white/5 p-6 rounded-3xl shadow-xl h-fit">
                <h2 class="font-heading text-base font-bold mb-4 text-amber-400">🔥 Daftar Sesi Lelang</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#090a0f] text-slate-400 uppercase tracking-wider">
                            <tr>
                                <th class="p-3.5 rounded-l-xl">Gambar</th>
                                <th class="p-3.5">Item</th>
                                <th class="p-3.5">Bid Tertinggi</th>
                                <th class="p-3.5">Batas Waktu</th>
                                <th class="p-3.5">Status</th>
                                <th class="p-3.5 text-center rounded-r-xl">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse($auctions as $auction)
                                <tr class="hover:bg-white/[0.02]">
                                    <td class="p-3.5">
                                        <div class="w-12 h-12 rounded-lg bg-[#090a0f] overflow-hidden border border-white/10 flex items-center justify-center">
                                            @if($auction->image_url)
                                                <img src="{{ asset('storage/' . $auction->image_url) }}" class="w-full h-full object-cover">
                                            @else
                                                <span class="text-[10px] text-slate-600">No img</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="p-3.5">
                                        <div class="font-semibold text-white">{{ $auction->item_name }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $auction->category }}</div>
                                    </td>
                                    <td class="p-3.5 font-mono text-amber-400 font-bold">
                                        Rp {{ number_format($auction->current_bid ?? $auction->start_price, 0, ',', '.') }}
                                    </td>
                                    <td class="p-3.5 font-mono text-slate-300">
                                        {{ \Carbon\Carbon::parse($auction->end_time)->format('d M Y H:i') }}
                                    </td>
                                    <td class="p-3.5">
                                        @if($auction->status === 'active' && \Carbon\Carbon::now()->lessThan(\Carbon\Carbon::parse($auction->end_time)))
                                            <span class="bg-emerald-500/10 text-emerald-300 border border-emerald-500/20 px-2.5 py-1 rounded-full text-[10px] font-bold">Aktif</span>
                                        @else
                                            <span class="bg-slate-500/10 text-slate-400 border border-white/10 px-2.5 py-1 rounded-full text-[10px] font-bold">Selesai</span>
                                        @endif
                                    </td>
                                    <td class="p-3.5 text-center">
                                        <form action="{{ route('auction.destroy', $auction->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus item lelang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white px-3 py-1.5 rounded-lg font-bold transition">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-slate-500">Belum ada item lelang yang dibuat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- MODAL EDIT PRODUK -->
    <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 backdrop-blur-sm p-4">
        <div class="bg-[#11131c] border border-white/10 rounded-3xl max-w-md w-full p-6 shadow-2xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-heading text-base font-bold text-amber-400">
                    ✏️ Edit Produk <span id="editCodeLabel" class="font-mono text-white"></span>
                </h3>
                <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-white text-sm font-bold px-2 py-1">✕</button>
            </div>

            <form id="editForm" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Nama Produk</label>
                    <input type="text" id="editName" name="name" required class="w-full bg-[#090a0f] border border-white/10 rounded-xl p-3 text-xs text-slate-200 focus:outline-none focus:border-amber-400">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Harga (Rp)</label>
                        <input type="number" id="editPrice" name="price" required class="w-full bg-[#090a0f] border border-white/10 rounded-xl p-3 text-xs text-slate-200 focus:outline-none focus:border-amber-400">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Stok</label>
                        <input type="number" id="editStock" name="stock" required class="w-full bg-[#090a0f] border border-white/10 rounded-xl p-3 text-xs text-slate-200 focus:outline-none focus:border-amber-400">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Ganti Gambar (Opsional)</label>
                    <div id="editImagePreviewWrap" class="mb-2 hidden">
                        <img id="editImagePreview" src="" alt="Preview" class="w-20 h-20 object-cover rounded-xl border border-white/10">
                    </div>
                    <input type="file" name="image" accept="image/*" class="w-full bg-[#090a0f] border border-white/10 rounded-xl p-2.5 text-xs text-slate-400">
                    <p class="text-[10px] text-slate-500 mt-1">Biarkan kosong jika tidak ingin mengganti gambar.</p>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeEditModal()" class="w-1/2 bg-white/5 hover:bg-white/10 text-slate-300 font-bold py-3 rounded-xl transition text-xs">
                        Batal
                    </button>
                    <button type="submit" class="w-1/2 bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold py-3 rounded-xl transition text-xs">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(updateUrl, code, name, price, stock, imageUrl) {
            const modal = document.getElementById('editModal');
            document.getElementById('editForm').action = updateUrl;
            document.getElementById('editCodeLabel').textContent = '(' + code + ')';
            document.getElementById('editName').value = name;
            document.getElementById('editPrice').value = price;
            document.getElementById('editStock').value = stock;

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