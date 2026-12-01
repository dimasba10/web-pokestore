<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'user_id',
        'total_amount',
        'status',
        'expires_at',
        'paid_at',
        'qris_payload',
        'payment_proof_url',
        'courier',
        'tracking_number',
        'notes',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function isExpiredNow(): bool
    {
        return $this->status === 'pending_payment'
            && $this->expires_at !== null
            && Carbon::now()->greaterThanOrEqualTo($this->expires_at);
    }
}