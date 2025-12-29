<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    use HasFactory;
    protected $table = 'order_details';
    protected $guarded = [];


    public function orderDetailStatus(){
        return $this->belongsTo(OrderDetailStatus::class);
    }

    public function booth(){
        return $this->belongsTo(Booth::class, 'product_id');
    }

    public function order(){
        return $this->belongsTo(Order::class);
    }

    public function subproduct(){
        return $this->belongsTo(Subproduct::class);
    }
}
