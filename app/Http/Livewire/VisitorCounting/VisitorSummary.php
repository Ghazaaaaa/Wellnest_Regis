<?php

namespace App\Http\Livewire\VisitorCounting;

use App\Models\VisitorVisitorQr;
use App\Models\VisitorActivity;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class VisitorSummary extends Component
{
    public $boothStats = []; // Default sebagai array kosong
    public $totalAllScans = 0;
    public $totalNotScanned = []; // Default sebagai angka nol

public function setVisitorSummary()
{
    // Query untuk yang sudah di-scan
    $scannedResults = DB::table('activities')
        ->leftJoin('visitor_activities', function($join) {
            $join->on('activities.id', '=', 'visitor_activities.activities_id')
                ->whereNotNull('visitor_activities.checkin_at');
        })
        ->select(
            'activities.id',
            'activities.name as activity_name',
            DB::raw('count(visitor_activities.id) as total_scanned')
        )
        ->groupBy('activities.id', 'activities.name')
        ->get();

    // Query untuk yang belum di-scan
    $notScannedResults = DB::table('activities')
        ->leftJoin('visitor_activities', function($join) {
            $join->on('activities.id', '=', 'visitor_activities.activities_id')
                ->whereNull('visitor_activities.checkin_at');
        })
        ->select(
            'activities.id',
            'activities.name as activity_name',
            DB::raw('count(visitor_activities.id) as total_not_scanned')
        )
        ->groupBy('activities.id', 'activities.name')
        ->get();

    // Gabungkan hasil
    $activityData = [];

    foreach ($scannedResults as $scanned) {
        $activityData[$scanned->id] = [
            'activity_name' => $scanned->activity_name,
            'total_scanned' => $scanned->total_scanned,
            'total_not_scanned' => 0
        ];
    }

    foreach ($notScannedResults as $notScanned) {
        if (isset($activityData[$notScanned->id])) {
            $activityData[$notScanned->id]['total_not_scanned'] = $notScanned->total_not_scanned;
        } else {
            $activityData[$notScanned->id] = [
                'activity_name' => $notScanned->activity_name,
                'total_scanned' => 0,
                'total_not_scanned' => $notScanned->total_not_scanned
            ];
        }
    }

    $this->boothStats = array_map(function ($item) {
        return [
            'activity_name' => $item['activity_name'],
            'total_visitor' => $item['total_scanned'],
            'total_not_scanned' => $item['total_not_scanned']
        ];
    }, array_values($activityData));

    $this->totalAllScans = collect($activityData)->sum('total_scanned');
    $this->totalNotScanned = collect($activityData)->sum('total_not_scanned');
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
