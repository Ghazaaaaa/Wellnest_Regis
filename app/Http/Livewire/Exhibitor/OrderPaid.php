<?php

namespace App\Http\Livewire\Exhibitor;

use App\Repositories\OrderRepository;
use Livewire\Component;

class OrderPaid extends Component
{
    protected $orderRepository;
    
    public $orders = [];

    public function mount(OrderRepository $orderRepository)
    {
        $this->orderRepository = $orderRepository;
        $this->orders = $this->orderRepository->getOrders('paid');
    }
    public function render()
    {
        return view('exhibitor.livewire.order-paid');
    }
}
