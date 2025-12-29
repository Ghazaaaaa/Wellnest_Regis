<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitorQr extends Model
{
    use HasFactory;
    protected $table = 'visitor_qrs';
    protected $guarded = [];
}
