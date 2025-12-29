<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitorVisitorQr extends Model
{
    use HasFactory;
    protected $table = 'visitor_visitor_qrs';
    protected $guarded = [];


    protected $casts = [
        'is_email_sending' => 'bool'
    ];

    public function visitorOrder(){
        return $this->belongsTo(VisitorOrder::class);
    }

    public function visitorQr(){
        return $this->belongsTo(VisitorQr::class);
    }

    public function visitorOrderDetail(){
        return $this->belongsTo(VisitorOrderDetail::class);
    }

    public function visitor(){
        return $this->belongsTo(Visitor::class);
    }
}
