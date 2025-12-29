<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $table = 'orders';
    protected $guarded = [];

    public function orderStatus(){
        return $this->belongsTo(OrderStatus::class);
    }

    public function orderDetails(){
        return $this->hasMany(OrderDetail::class);
    }

    public function invoice(){
        return $this->hasOne(Invoice::class);
    }

    public function customer(){
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
