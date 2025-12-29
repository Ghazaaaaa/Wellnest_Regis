<?php

namespace App\Http\Livewire\Exhibitor;


use App\Repositories\BoothRepository;
use Auth;
use Livewire\Component;
use Log;

class Booth extends Component
{
    protected $boothRepository;

    public $booths;

    protected $listeners = ['refreshBooths' => 'loadBooths'];

    public $boothsInCart = [];


    public $selectedBooth = null;

    public function mount(BoothRepository $boothRepository)
    {
        $this->boothRepository = $boothRepository;
        $this->loadBooths();
        $this->loadBoothsInCart();
        
    }

    public function loadBooths()
    {
        $this->booths = \App\Models\Booth::with('orderDetails','category')->get();
    }

    public function loadBoothsInCart(){
        $this->boothsInCart = $this->boothRepository->getBoothesInCart();
    }


    public function addBoothToCart(){
        $this->boothRepository->addBoothToCart($this->selectedBooth);
    }

    public function selectBooth($boothName){
        $booth = \App\Models\Booth::firstWhere('name', $boothName);
        if($booth){
            $this->selectedBooth = $booth;
        }
    }

    public function render()
    {
        return view('exhibitor.livewire.booth');
    }
}
