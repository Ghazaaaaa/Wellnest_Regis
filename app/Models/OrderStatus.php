<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderStatus extends Model
{
    use HasFactory;

    public const ORDER_STATUS = [
        'unpaid' => 1,
        'paid' => 2,
        'canceled' => 3,
    ];

    public function orders(){
        return $this->hasMany(Order::class);
    }
}
