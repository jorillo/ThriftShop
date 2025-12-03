<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // CRITICAL: This allows these fields to be saved via Order::create()
    protected $fillable = [
        'user_id',
        'customer_name',
        'shipping_address',
        'phone',
        'total_amount',
        'payment_method',
        'status',
        'tracking_number'
    ];

    // Relationship: An order belongs to a Buyer (User)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship: An order has many Items
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}