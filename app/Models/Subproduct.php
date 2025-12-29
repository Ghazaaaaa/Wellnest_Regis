<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subproduct extends Model
{
    use HasFactory;

    protected $table = "subproducts";
    protected $guarded = [];


    public function subproductDetails(){
        return $this->hasMany(SubproductDetails::class);
    }
}
