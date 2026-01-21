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
        $concertActivityId = 99; 

        // --- LOGIKA LAMA (TETAP DIPERTAHANKAN) ---
        $qualifiedCount = VisitorVisitorQr::where('status', 'Clear')->count();

        // --- LOGIKA BARU ---
        // 1. Ambil total semua visitor yang memiliki QR (tanpa peduli status kualifikasi)
        $totalAllVisitors = VisitorVisitorQr::count(); 

        // 2. Total yang sudah benar-benar Scan di Pintu Konser
        $scannedConcertCount = VisitorActivity::where('activities_id', $concertActivityId)
            ->whereNotNull('checkin_at')
            ->count();

        // 3. Menghitung yang BELUM scan (Total Visitor - Yang sudah Scan)
        $yetToScan = $totalAllVisitors - $scannedConcertCount;

        // Simpan ke dalam stats tanpa menghapus key lama agar view tidak error
        $this->concertStats = [
            'qualified' => $qualifiedCount, // Tetap ada jika ingin ditampilkan/disembunyikan nanti
            'scanned'   => $scannedConcertCount,
            'waiting'   => $yetToScan > 0 ? $yetToScan : 0, // Sekarang "waiting" berarti belum scan
            'total'     => $totalAllVisitors, // Tambahan info total visitor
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