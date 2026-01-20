<?php

namespace App\Http\Livewire\Admin;

use App\Models\VisitorVisitorQr;
use App\Services\QrScannerService;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class Scanner extends Component
{
    public $message;
    public $type = self::TYPE_SUCCESS;
    public $scanData = null;

    // Message types
    const TYPE_SUCCESS = 'success';
    const TYPE_WARNING = 'warning';
    const TYPE_ERROR = 'danger';
    const TYPE_INFO = 'info';

    // Message texts
    const MSG_QR_NOT_FOUND = 'QR Code tidak terdaftar.';
    const MSG_QR_SCANNED = 'QR Code berhasil di-scan: %s';
    const MSG_SYSTEM_ERROR = 'Terjadi kesalahan sistem. Silakan coba lagi.';

    public $activityIdFromStorage;
    protected $listeners = [
        'qrScanned' => 'handleScan',
        'setActivityFromStorage' => 'updateActivityId'
    ];
    protected $qrScannerService;

    public $activities = [];

    public function boot(QrScannerService $qrScannerService)
    {
        $this->qrScannerService = $qrScannerService;
    }
    public function updateActivityId($id)
    {
        $this->activityIdFromStorage = $id;
    }

    public function mount(){
        $this->activities = \App\Models\Activity::all();
    }

    /**
     * Handle QR code scan event
     * 
     * @param string $qrData The scanned QR code data
     * @return void
     */
    public function handleScan($qrData)
    {
        try {
            $activityId = $this->activityIdFromStorage;
            // Validate QR data
            if (empty($qrData)) {
                $this->setErrorResponse(self::MSG_QR_NOT_FOUND);
                return;
            }

            if (!$activityId) {
                $this->setErrorResponse('Silakan pilih aktivitas terlebih dahulu.');
                return;
            }

            // Play beep sound
            $this->dispatchBrowserEvent('play-beep');

            // Process QR scan
            $result = $this->qrScannerService->processQrScan($qrData, $activityId);

            if (!$result['success']) {
                $this->setErrorResponse($result['message']);
                $this->scanData = $result['data'] ?? null;
                return;
            }

            // Set success response
            $this->setSuccessResponse(sprintf(self::MSG_QR_SCANNED, $qrData));
            $this->scanData = $result['data'];

        } catch (\Exception $e) {

            $this->setErrorResponse(self::MSG_SYSTEM_ERROR);
            // $this->scanData = null;
        }
    }

    /**
     * Set error response message
     * 
     * @param string $message
     * @return void
     */
    private function setErrorResponse($message)
    {
        $this->message = $message;
        $this->type = self::TYPE_ERROR;
        $this->dispatchBrowserEvent('alert-shown');
    }

    /**
     * Set success response message
     * 
     * @param string $message
     * @return void
     */
    private function setSuccessResponse($message)
    {
        $this->message = $message;
        $this->type = self::TYPE_SUCCESS;
        $this->dispatchBrowserEvent('alert-shown');
    }

    public function render()
    {
        return view('admin.scanner.livewire.scanner');
    }
}
