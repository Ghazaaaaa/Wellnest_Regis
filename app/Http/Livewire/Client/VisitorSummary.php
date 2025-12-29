<?php

namespace App\Http\Livewire\Client;

use App\Models\VisitorProduct;
use Livewire\Component;
use Illuminate\Support\Facades\Log;

class VisitorSummary extends Component
{
    public $visitorSummary = [];

    public function setVisitorSummary()
    {
        $visitorProducts = VisitorProduct::with([
            'orderDetails.visitorVisitorQr'
        ])->get();

        $summary = [];
        $totalRegistered = 0;
        $totalRegisteredOnline = 0;
        $totalRegisteredOts = 0;
        $totalScanned = 0;

        foreach ($visitorProducts as $product) {
            $registeredOnline = $product->orderDetails->filter(function ($orderDetail) {
                return $orderDetail->visitorVisitorQr && !$orderDetail->visitorVisitorQr->is_ots;
            })->count();
            $registeredOts = $product->orderDetails->filter(function ($orderDetail) {
                return $orderDetail->visitorVisitorQr && $orderDetail->visitorVisitorQr->is_ots;
            })->count();

            $scanned = $product->orderDetails->filter(function ($orderDetail) {
                return $orderDetail->visitorVisitorQr && $orderDetail->visitorVisitorQr->checkin_at !== null;
            })->count();

            $notScanned = $registeredOnline + $registeredOts - $scanned;

            $totalRegistered += $registeredOnline + $registeredOts;
            $totalRegisteredOnline += $registeredOnline;
            $totalRegisteredOts += $registeredOts;
            $totalScanned += $scanned;

            $summary[] = [
                'product_name' => $product->name,
                'registered' => $registeredOnline + $registeredOts,
                'registered_online' => $registeredOnline,
                'registered_ots' => $registeredOts,
                'scanned' => $scanned,
                'not_scanned' => $notScanned
            ];
        }

        $this->visitorSummary = [
            'per_product' => $summary,
            'total' => [
                'registered' => $totalRegistered,
                'registered_online' => $totalRegisteredOnline,
                'registered_ots' => $totalRegisteredOts,
                'scanned' => $totalScanned,
                'not_scanned' => $totalRegistered - $totalScanned,
            ],
        ];
    }
    

    public function mount()
    {
        $this->setVisitorSummary();
    }

    public function render()
    {
        $this->setVisitorSummary();
        return view('client.livewire.visitor-summary');
    }
}
