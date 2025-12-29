<?php

namespace App\Repositories;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Cart;
use App\Models\OrderDetailStatus;
use App\Models\OrderStatus;
use Illuminate\Support\Facades\Auth;

class OrderRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'order_number',
        'customer_id',
        'total_price',
        'discount',
        'order_status_id'
    ];

    /**
     * Return searchable fields.
     *
     * @return array
     */
    public function getFieldsSearchable()
    {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model.
     **/
    public function model()
    {
        return Order::class;
    }


    public function getOrders($status = 'all')
{
    // Cari customer berdasarkan user_id yang login
    $customer = Customer::firstWhere('user_id', Auth::id());

    // Jika customer tidak ditemukan, return collection kosong
    if (!$customer) {
        return collect();
    }

    // Ambil orders milik customer dengan relasi
    $query = Order::with(['orderDetails.booth.category', 'invoice', 'orderDetails.subproduct'])
        ->where('customer_id', $customer->id)
        ->orderBy('created_at', 'desc');

    // Filter berdasarkan status
    if ($status == 'paid') {
        $query->whereHas('orderDetails', function ($q) {
            $q->where('order_detail_status_id', OrderDetailStatus::ORDER_DETAIL_STATUS['paid']); // Semua orderDetails harus bernilai 2
        });
    } elseif ($status == 'unpaid') {
        $query->whereHas('orderDetails', function ($q) {
            $q->where('order_detail_status_id', OrderDetailStatus::ORDER_DETAIL_STATUS['unpaid']); // Setidaknya ada satu orderDetail bernilai 1
        });
    } elseif ($status == 'canceled') {
        $query->whereHas('orderDetails', function ($q) {
            $q->where('order_detail_status_id',OrderDetailStatus::ORDER_DETAIL_STATUS['canceled']); // Setidaknya ada satu orderDetail bernilai 3
        });
    }

    return $query->get(); // Eksekusi query dan return hasilnya
}

    
    


}