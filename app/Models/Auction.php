<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Auction extends Model
{
    protected $fillable = [
        'item_name',
        'category',
        'start_price',
        'current_bid',
        'image_url',
        'end_time',
        'status',
    ];

    protected $casts = [
        'start_price' => 'decimal:2',
        'current_bid' => 'decimal:2',
        'end_time' => 'datetime',
    ];

    public function bids()
    {
        return $this->hasMany(Bid::class)->latest('bid_amount');
    }

    public function highestBid()
    {
        return $this->hasOne(Bid::class)->orderByDesc('bid_amount');
    }
}