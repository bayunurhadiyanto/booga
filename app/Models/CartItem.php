<?php
// app/Models/CartItem.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = ['cart_id', 'user_id', 'product_id', 'size', 'quantity'];

    // Relasi ke product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Relasi ke cart
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    // Hitung subtotal untuk item ini
    public function getSubtotalAttribute()
    {
        return $this->product->price * $this->quantity;
    }

    // Format subtotal dengan RP
    public function getFormattedSubtotalAttribute()
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }
}