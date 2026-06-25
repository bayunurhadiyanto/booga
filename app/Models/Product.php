<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'category',
        'colors',
        'sizes',
        'image',
        'stock',
        'is_active'
    ];

    protected $casts = [
        'colors' => 'array',
        'sizes' => 'array',
        'is_active' => 'boolean',
        'price' => 'float',
        'stock' => 'integer'
    ];

    // RELASI KE CART ITEMS
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
    // METHOD HELPER: Cek apakah produk aktif
    public function isActive()
    {
        return $this->is_active && $this->stock > 0;
    }

    // METHOD HELPER: Format harga dengan RP (PERBAIKI INI)
    public function formattedPrice()
    {
        // Convert decimal ke float
        $price = (float) $this->price;
        return 'Rp ' . number_format($price, 0, ',', '.');
    }

    // METHOD HELPER: Cek stok tersedia
    public function hasStock($quantity = 1)
    {
        return $this->stock >= $quantity;
    }

    // METHOD HELPER: Kurangi stok
    public function decreaseStock($quantity = 1)
    {
        if ($this->hasStock($quantity)) {
            $this->stock -= $quantity;
            $this->save();
            return true;
        }
        return false;
    }

    // METHOD HELPER: Tambah stok
    public function increaseStock($quantity = 1)
    {
        $this->stock += $quantity;
        $this->save();
        return true;
    }

    // METHOD HELPER: Cek apakah size tersedia
    public function hasSize($size)
    {
        return in_array($size, $this->sizes ?? []);
    }

    // METHOD HELPER: Cek apakah color tersedia
    public function hasColor($color)
    {
        return in_array($color, $this->colors ?? []);
    }

    // SCOPE: Hanya produk aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where('stock', '>', 0);
    }

    // SCOPE: Produk berdasarkan kategori
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    // SCOPE: Produk dengan stok tersedia
    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    // ACCESSOR: Get price as float
    public function getPriceFloatAttribute()
    {
        return (float) $this->price;
    }

    // ACCESSOR: Get formatted price untuk blade
    public function getFormattedPriceAttribute()
    {
        return $this->formattedPrice();
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}