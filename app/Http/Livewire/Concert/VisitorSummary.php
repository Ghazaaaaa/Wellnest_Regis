<?php

namespace App\Http\Livewire\Concert;

use App\Models\VisitorVisitorQr;
use App\Models\VisitorActivity;
use Livewire\Component;

class VisitorSummary extends Component
{
    public $concertStats = [];

    public function setVisitorSummary()
    {
        // Tentukan ID aktivitas konser Anda di sini
        $concertActivityId = 99; 

        // 1. Total yang sudah "Clear" (Memenuhi syarat masuk konser)
        $qualifiedCount = VisitorVisitorQr::where('status', 'Clear')->count();

        // 2. Total yang sudah benar-benar Scan di Pintu Konser
        $scannedConcertCount = VisitorActivity::where('activities_id', $concertActivityId)
            ->whereNotNull('checkin_at')
            ->count();

        // 3. Menghitung sisa (Yang sudah Clear tapi belum masuk gate konser)
        $waitingToEnter = $qualifiedCount - $scannedConcertCount;

        $this->concertStats = [
            'qualified' => $qualifiedCount,
            'scanned'   => $scannedConcertCount,
            'waiting'   => $waitingToEnter > 0 ? $waitingToEnter : 0,
        ];
    }

    public function mount()
    {
        $this->setVisitorSummary();
    }

    public function render()
    {
        // Tetap panggil setVisitorSummary agar data update saat wire:poll berjalan
        $this->setVisitorSummary(); 
        return view('concert.livewire.visitor-summary');
    }
}