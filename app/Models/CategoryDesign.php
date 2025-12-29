<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryDesign extends Model
{
    use HasFactory;
    protected $table = "category_designs";

    protected $guarded = [];

    public function category(){
        return $this->belongsTo(Category::class);
    }
}
