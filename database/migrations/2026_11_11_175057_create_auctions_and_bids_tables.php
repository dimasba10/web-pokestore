<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
    {
        // Perbarui tabel users bawaan Laravel (tambahkan kolom role)
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'user'])->default('user');
        });

        // Tabel Lelang Barang
        Schema::create('auctions', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->string('category'); // Kartu TCG / Action Figure
            $table->decimal('start_price', 12, 2);
            $table->decimal('current_bid', 12, 2)->nullable();
            $table->string('image_url')->nullable();
            $table->dateTime('end_time');
            $table->enum('status', ['active', 'closed'])->default('active');
            $table->timestamps();
        });

        // Tabel Riwayat Bid / Penawaran User
        Schema::create('bids', function (Blueprint $table) {
            $table->id();
            $table->foreignId('auction_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('bid_amount', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bids');
        Schema::dropIfExists('auctions');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
