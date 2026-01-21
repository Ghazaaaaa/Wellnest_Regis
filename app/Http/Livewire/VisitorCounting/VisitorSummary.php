<?php

namespace App\Http\Livewire\VisitorCounting;

use App\Models\VisitorVisitorQr;
use App\Models\VisitorActivity;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class VisitorSummary extends Component
{
    public $boothStats = []; // Default sebagai array kosong
    public $totalAllScans = 0; // Default sebagai angka nol

    public function setVisitorSummary()
    {
        $results = VisitorActivity::query()
            ->whereNotNull('checkin_at')
            ->with('activity:id,name')
            ->select('activities_id', DB::raw('count(*) as total')) // Gunakan Facade DB
            ->groupBy('activities_id')
            ->get();

        $this->boothStats = $results->map(function ($item) {
            return [
                'activity_name' => $item->activity->name ?? 'Unknown Activity',
                'total_visitor' => $item->total,
            ];
        })->toArray();

        $this->totalAllScans = $results->sum('total');
    }

    public function mount()
    {
        $this->setVisitorSummary();
    }

    public function render()
    {
        // Tetap panggil setVisitorSummary agar data update saat wire:poll berjalan
        $this->setVisitorSummary(); 
        return view('visitorcounting.livewire.visitor-summary');
    }
}