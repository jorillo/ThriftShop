<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'seller_id', // Important: Connects item to the specific seller
        'quantity',
        'price'
    ];

    // Relationship: This item belongs to a big Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relationship: This item is a specific Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    // Relationship: This item was sold by a specific User (Seller)
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}