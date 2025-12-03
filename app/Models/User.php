<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    // NOTE: We removed 'HasApiTokens' because we are using Web (Session) Auth
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',             // <--- Required
        'shop_name',        // <--- Required
        'phone',            // <--- Required
        'business_permit',  // <--- Required
        'status',           // <--- THIS IS THE MISSING PIECE!
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // --- Roles Helpers ---
    public function isSeller() { return $this->role === 'seller'; }
    public function isAdmin() { return $this->role === 'admin'; }

    // --- Relationships ---
    public function products() { return $this->hasMany(Product::class); }
    public function orders() { return $this->hasMany(Order::class); }
}