<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitorActivity extends Model
{
    use HasFactory;

    protected $table = 'visitor_activities';
    protected $guarded = [];

    public function visitorVisitorQr(){
        return $this->belongsTo(VisitorVisitorQr::class);
    }

    public function activity(){
        return $this->belongsTo(Activity::class);
    }
}
