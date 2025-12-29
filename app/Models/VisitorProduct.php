<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitorProduct extends Model
{
    use HasFactory;
    protected $table = 'visitor_products';
    protected $guarded = [];

    public const VISITOR_PRODUCT = [
        "Day 1" => 1,
    ];

    public function orderDetails(){
        return $this->hasMany(VisitorOrderDetail::class);
    }
}
