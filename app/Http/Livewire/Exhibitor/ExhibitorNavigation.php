<?php

namespace App\Http\Livewire\Exhibitor;

use Livewire\Component;

class ExhibitorNavigation extends Component
{
    public $page = 'profile'; // Halaman default

    public function mount($page = 'profile')
    {
        $this->page = $page;
    }

    public function changePage($newPage)
    {
        $this->page = $newPage;
        $this->dispatchBrowserEvent('update-url', [
            'url' => route('exhibitor.dashboard', ['page' => $newPage])
        ]);
    }

    public function render()
    {
        return view('exhibitor.livewire.exhibitor-navigation', [
            'page' => $this->page
        ]);
    }
}
