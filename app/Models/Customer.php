<?php

namespace App\Models;

use DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
    protected $table = 'customers';

    protected $guarded = [];


    public function user(){
        return $this->belongsTo(User::class);
    }

    public function orders(){
        return $this->hasMany(Order::class);
    }

    public function businessSector(){
        return $this->belongsTo(BusinessSector::class);
    }
    
    public function countryPhoneCode()
    {
        return DB::table('countries')->where('id', $this->country_phone_code_id)->first();
    }
    public function country()
    {
        return DB::table('countries')->where('id', $this->country_id)->first();
    }
    public function state()
    {
        return DB::table('states')->where('id', $this->state_id)->first();
    }
    public function city()
    {
        return DB::table('cities')->where('id', $this->city_id)->first();
    }
}
