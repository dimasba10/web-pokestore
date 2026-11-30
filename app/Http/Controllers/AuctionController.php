<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Auction;
use App\Models\Bid;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AuctionController extends Controller
{
    public function index()
    {
        $now = Carbon::now();

        // Tutup otomatis lelang yang batas waktunya sudah lewat
        Auction::where('status', 'active')
            ->where('end_time', '<=', $now)
            ->update(['status' => 'closed']);

        // Ambil lelang aktif dan lelang yang sudah selesai (agar hasil pemenang & link WA tetap terlihat)
        $auctions = Auction::with(['highestBid.user', 'bids.user'])
            ->latest()
            ->get();

        return view('auctions.index', compact('auctions'));
    }

    public function store(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Akses ditolak! Hanya admin yang bisa membuat lelang.');
        }

        $request->validate([
            'item_name'   => 'required|string|max:255',
            'category'    => 'required|string',
            'start_price' => 'required|numeric|min:1000',
            'end_time'    => 'required|date|after:now',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'end_time.after' => 'Batas waktu lelang harus lebih dari waktu saat ini.',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('auctions', 'public');
        }

        Auction::create([
            'item_name'   => $request->item_name,
            'category'    => $request->category,
            'start_price' => $request->start_price,
            'current_bid' => $request->start_price,
            'image_url'   => $imagePath,
            'end_time'    => Carbon::parse($request->end_time),
            'status'      => 'active',
        ]);

        return redirect()->route('admin')->with('success', 'Sesi lelang baru berhasil dirilis!');
    }

    public function destroy($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Akses ditolak!');
        }

        $auction = Auction::findOrFail($id);
        if ($auction->image_url && Storage::disk('public')->exists($auction->image_url)) {
            Storage::disk('public')->delete($auction->image_url);
        }
        $auction->delete();

        return redirect()->route('admin')->with('success', 'Item lelang berhasil dihapus!');
    }

    public function placeBid(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors(['email' => 'Silakan login terlebih dahulu untuk menawar.']);
        }

        $auction = Auction::findOrFail($id);

        if ($auction->status !== 'active' || Carbon::now()->greaterThanOrEqualTo(Carbon::parse($auction->end_time))) {
            $auction->update(['status' => 'closed']);
            return back()->withErrors(['bid_amount' => 'Sesi lelang ini sudah berakhir!']);
        }

        $minBid = ($auction->current_bid ?? $auction->start_price) + 1;

        $request->validate([
            'bid_amount' => 'required|numeric|min:' . $minBid,
        ], [
            'bid_amount.min' => 'Nominal bid harus lebih tinggi dari penawaran tertinggi saat ini (Rp ' . number_format($auction->current_bid ?? $auction->start_price, 0, ',', '.') . ').',
        ]);

        Bid::create([
            'auction_id' => $auction->id,
            'user_id'    => Auth::id(),
            'bid_amount' => $request->bid_amount,
        ]);

        $auction->update([
            'current_bid' => $request->bid_amount,
        ]);

        return back()->with('success', 'Penawaran Rp ' . number_format($request->bid_amount, 0, ',', '.') . ' berhasil dikirim!');
    }
}