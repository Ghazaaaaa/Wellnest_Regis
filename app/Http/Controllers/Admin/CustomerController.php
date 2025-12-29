<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Log;

class CustomerController extends Controller
{
    public function getCustomers(){
        $customers = Customer::with(['businessSector'])->orderBy('name','asc')->get();
        return view('admin.customer.index',[
            'customers' => $customers
        ]);
    }
    public function getCustomer($id){
        $customer = Customer::with(['businessSector'])->find($id);
        return view('admin.customer.show',[
            'customer' => $customer
        ]);
    }
}
