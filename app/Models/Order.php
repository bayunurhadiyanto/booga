<?php
// app/Models/Order.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'customer_city',
        'customer_postal_code',
        'shipment_method',
        'payment_method',
        'subtotal',
        'shipping_cost',
        'total',
        'status',
        'notes'
    ];

    protected $casts = [
        'subtotal' => 'float',
        'shipping_cost' => 'float',
        'total' => 'float',
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke order items
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Generate order number
    public static function generateOrderNumber()
    {
        return 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid());
    }

    // Format status
    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'Menunggu Pembayaran',
            'processing' => 'Diproses',
            'shipped' => 'Dikirim',
            'delivered' => 'Sampai',
            'cancelled' => 'Dibatalkan'
        ];

        return $labels[$this->status] ?? $this->status;
    }

    // Format metode pembayaran
    public function getPaymentMethodLabelAttribute()
    {
        $labels = [
            'mandiri' => 'Bank Mandiri',
            'bri' => 'Bank BRI',
            'bca' => 'Bank BCA',
            'alfamart' => 'Alfamart',
            'indomaret' => 'Indomaret'
        ];

        return $labels[$this->payment_method] ?? ucfirst($this->payment_method);
    }

    // Format metode pengiriman
    public function getShipmentMethodLabelAttribute()
    {
        return strtoupper($this->shipment_method);
    }

    // Format tanggal order
    public function getOrderDateAttribute()
    {
        return $this->created_at->format('d M Y, H:i');
    }

    // Format total harga
    public function getFormattedTotalAttribute()
    {
        return 'Rp ' . number_format($this->total, 0, ',', '.');
    }
}