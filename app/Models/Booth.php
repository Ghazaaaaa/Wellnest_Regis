<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booth extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $guarded = [];

    public static $color = [
        'bronze' => "#B15842",
        'silver' => "#5D6460",
        'gold' => "#B0933E",
        'diamond' => "#158F8B",
        'diamond-custom' => "#EC7FA9",
        'platinum' => "#5C7A94",
        'bronze-umkm' => "#B15842"
    ];

    public const CATEGORY = [
        'silver' => 5,
        'gold' => 4,
        'diamond' => 2,
        'platinum' => 1,
        'bronze-umkm' => 6,
    ];

    public static function formatRupiah($angka) {
        return "Rp. " . number_format(floor($angka), 0, ',', '.');
    }
    
    public static function parseRupiah($rupiah) {
        return (int) preg_replace('/[^\d]/', '', $rupiah);
    }

    public static function getColorFromId($id)
    {
        // Ambil semua keys dan urutkan berdasarkan panjang string (terpanjang dulu)
        $keys = array_keys(self::$color);
        usort($keys, function ($a, $b) {
            return strlen($b) - strlen($a);
        });

        // Cari warna yang cocok dengan awal ID
        foreach ($keys as $key) {
            if (strpos($id, $key) === 0) {
                return self::$color[$key];
            }
        }

        // Jika tidak ditemukan, return null
        return null;
    }

    public function carts()
    {
        return $this->belongsToMany(Cart::class, 'cart_product', 'product_id', 'cart_id');
    }

    public function orderDetails(){
        return $this->hasMany(OrderDetail::class, 'product_id');
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function subproducts(){
        return $this->belongsToMany(Subproduct::class, 'product_subproducts','product_id', 'subproduct_id'); 
    }
}
