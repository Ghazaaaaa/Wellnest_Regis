<?php

namespace App\Http\Livewire\Exhibitor;

use Livewire\Component;

class OrderNavigation extends Component
{
    public $orderPage = 'unpaid'; // Halaman default

    protected $queryString = ['orderPage']; // Agar URL berubah sesuai halaman

    public function mount($orderPage = 'unpaid')
    {
        $this->orderPage = $orderPage;
    }

    public function setOrderPage($orderPage)
    {
        if ($this->orderPage !== $orderPage) { // Hanya update jika berbeda
            $this->orderPage = $orderPage;
            $this->emit('orderPageChanged', $orderPage);
        }
    }
    public function render()
    {
        return view('exhibitor.livewire.order-navigation');
    }
}
