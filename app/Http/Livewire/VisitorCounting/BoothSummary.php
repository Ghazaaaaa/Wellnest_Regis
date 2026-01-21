<?php

namespace App\Http\Livewire\VisitorCounting;

use App\Models\Booth;
use App\Models\OrderDetailStatus;
use Livewire\Component;

class BoothSummary extends Component
{

    public $boothSummary = [];

    public function setBoothSummary()
    {
        $query = Booth::with(['orderDetails.order.customer', 'category', 'orderDetails.subproduct'])->orderBy('name');
            $allowedCategories = Booth::CATEGORY; // Admin melihat semua kategori
        // Ambil data booth yang telah difilter
        $booths = $query->get();

        // Hitung summary hanya dari kategori yang diperbolehkan
        $summary = collect(array_keys($allowedCategories))->mapWithKeys(function ($category) use ($booths) {
            $total = $booths->where('category_id', Booth::CATEGORY[$category])->count();
            $bookedPaid = $booths->where('category_id', Booth::CATEGORY[$category])
                        ->filter(fn($booth) => $booth->orderDetails->contains(
                            'order_detail_status_id',
                            OrderDetailStatus::ORDER_DETAIL_STATUS['paid']
                        ))->count();

            $bookedUnpaid = $booths->where('category_id', Booth::CATEGORY[$category])
                        ->filter(fn($booth) => $booth->orderDetails->contains(
                            'order_detail_status_id',
                            OrderDetailStatus::ORDER_DETAIL_STATUS['unpaid']
                        ))->count();
            
            $available = $total - $bookedPaid - $bookedUnpaid;
            return [
                $category => [
                    'total' => $total,
                    'booked_paid' => $bookedPaid,
                    'booked_unpaid' => $bookedUnpaid,
                    'available' => $available
                ],
            ];
        })->toArray();

        $this->boothSummary = $summary;
    }

    public function mount(){
        $this->setBoothSummary();
    }
    public function render()
    {
        $this->setBoothSummary();
        return view('client.livewire.booth-summary');
    }
}
