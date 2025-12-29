<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitorOrderStatus extends Model
{
    use HasFactory;
    protected $table = 'visitor_order_statuses';
    protected $guarded = [];

    public const VISITOR_ORDER_STATUS = [
        'unpaid' => 1,
        'paid' => 2,
        'canceled' => 3,
    ];
}
