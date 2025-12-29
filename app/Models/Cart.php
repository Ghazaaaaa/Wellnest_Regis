<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;
    protected $table = 'carts';

    protected $fillable = ['user_id', 'product_id','is_checked_out'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function booths()
    {
        return $this->belongsToMany(Booth::class, 'cart_product', 'cart_id', 'product_id')->withPivot('subproduct_id');; 

    }
}
