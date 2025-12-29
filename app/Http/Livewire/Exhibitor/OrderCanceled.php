<?php

namespace App\Http\Livewire\Exhibitor;

use App\Repositories\OrderRepository;
use Livewire\Component;

class OrderCanceled extends Component
{
    protected $orderRepository;
    
    public $orders = [];

    public function mount(OrderRepository $orderRepository)
    {
        $this->orderRepository = $orderRepository;
        $this->orders = $this->orderRepository->getOrders('canceled');
    }

    public function render()
    {
        return view('exhibitor.livewire.order-canceled');
    }
}
