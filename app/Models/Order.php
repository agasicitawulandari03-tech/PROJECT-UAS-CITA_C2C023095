<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_address',
        'customer_phone',
        'total_price',
        'status',
    ];

    // Definisi relasi ke OrderItem
   public function orderItems()
{
    return $this->hasMany(OrderItem::class);
}
}