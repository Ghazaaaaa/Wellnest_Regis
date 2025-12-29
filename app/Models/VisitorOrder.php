<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitorOrder extends Model
{
    use HasFactory;
    protected $table = 'visitor_orders';
    protected $guarded = [];


    public function visitor(){
        return $this->belongsTo(Visitor::class);
    }

    public function visitorOrderDetails(){
        return $this->hasMany(VisitorOrderDetail::class);
    }
    public function visitorOrderStatus(){
        return $this->belongsTo(VisitorOrderStatus::class);
    }

    public function visitorVisitorQrs(){
        return $this->hasMany(VisitorVisitorQr::class);
    }
}
