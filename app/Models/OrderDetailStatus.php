<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetailStatus extends Model
{
    use HasFactory;
    protected $table = 'order_detail_statuses';
    protected $guarded = [];

    public const ORDER_DETAIL_STATUS = [
        'unpaid' => 1,
        'paid' => 2,
        'canceled' => 3,
    ];


    public function orderDetails(){
        return $this->hasMany(OrderDetail::class);
    }
}
