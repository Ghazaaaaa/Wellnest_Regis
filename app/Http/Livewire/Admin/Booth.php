<?php

namespace App\Http\Livewire\Admin;

use App\Models\OrderDetailStatus;
use Auth;
use Livewire\Component;

class Booth extends Component
{
    public $booths = [];
    public $summary = [];

    public function mount(){
        $this->setBoothData();
    }

    public function setBoothData()
    {
        $query = \App\Models\Booth::with(['orderDetails.order.customer', 'category','orderDetails.subproduct'])->orderBy('name');

        // Tentukan kategori yang akan ditampilkan berdasarkan role pengguna
        if (Auth::user()->hasRole('business-team')) {
            $query->where('category_id', '!=', \App\Models\Booth::CATEGORY['bronze-umkm']);
            $allowedCategories = array_filter(\App\Models\Booth::CATEGORY, fn($id) => $id != \App\Models\Booth::CATEGORY['bronze-umkm']);
        } elseif (Auth::user()->hasRole('event-team')) {
            $query->where('category_id',  \App\Models\Booth::CATEGORY['umkm']);
            $allowedCategories = ['umkm' =>  \App\Models\Booth::CATEGORY['umkm']];
        } else {
            $allowedCategories =  \App\Models\Booth::CATEGORY; // Admin melihat semua kategori
        }

        // Ambil data booth yang telah difilter
        $booths = $query->get();

        // Hitung summary hanya dari kategori yang diperbolehkan
        $summary = collect(array_keys($allowedCategories))->mapWithKeys(function ($category) use ($booths) {
            return [
                $category => [
                    'total' => $booths->where('category_id',  \App\Models\Booth::CATEGORY[$category])->count(),
                    'booked' => $booths->where('category_id',  \App\Models\Booth::CATEGORY[$category])
                        ->filter(fn($booth) => $booth->orderDetails->contains(
                            'order_detail_status_id',
                            OrderDetailStatus::ORDER_DETAIL_STATUS['paid']
                        ))->count(),
                ],
            ];
        })->toArray();

        $this->summary = $summary;
        $this->booths = $booths;
    }

    public function render()
    {
        $this->setBoothData();
        return view('admin.booth.livewire.booth');
    }
}
