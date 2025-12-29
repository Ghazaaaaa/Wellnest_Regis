<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitorOrderDetail extends Model
{
    use HasFactory;
    protected $table = 'visitor_order_details';
    protected $guarded = [];


    public function visitorOrder(){
        return $this->belongsTo(VisitorOrder::class);
    }

    public function visitorProduct(){
        return $this->belongsTo(VisitorProduct::class);
    }

    public function visitorVisitorQr(){
        return $this->hasOne(VisitorVisitorQr::class);
    }
}
