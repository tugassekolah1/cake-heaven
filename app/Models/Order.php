<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_email',
        'product_code',
        'quantity',
        'total_price',
        'customer_notes',
        'admin_notes',
        'status',
    ];
    // di dalam class Order
public function items()
{
    return $this->hasMany(OrderItem::class);
}
}