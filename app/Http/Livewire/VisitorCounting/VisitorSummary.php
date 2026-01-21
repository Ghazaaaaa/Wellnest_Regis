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
        $results = DB::table('activities')
                    ->leftJoin('visitor_activities', function($join) {
                        $join->on('activities.id', '=', 'visitor_activities.activities_id')
                            ->whereNotNull('visitor_activities.checkin_at');
                    })
                    ->select(
                        'activities.name as activity_name', 
                        DB::raw('count(visitor_activities.id) as total')
                    )
                    ->groupBy('activities.id', 'activities.name')
                    ->get();

        $this->boothStats = $results->map(function ($item) {
            return [
                'activity_name' => $item->activity_name ?? 'Unknown Activity',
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