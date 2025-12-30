<?php

namespace App\Services;

use App\Models\VisitorVisitorQr;
use App\Models\VisitorActivity;
use Illuminate\Support\Facades\Log;

class QrScannerService
{
    /**
     * Process QR code scan
     * 
     * @param string $qrData
     * @return array
     */
    public function processQrScan($qrData, $activityId = null)
    {
        try {
            // Find visitor QR with related data
            $visitorVisitorQr = VisitorVisitorQr::with(['visitorQr', 'visitor', 'visitorOrderDetail.visitorProduct'])
                ->whereHas('visitorQr', function($query) use ($qrData) {
                    $query->where('unique_code', $qrData);
                })
                ->first();

            if (!$visitorVisitorQr) {
                return [
                    'success' => false,
                    'message' => 'The QR Code is not registered.'
                ];
            }

            // Check if QR has been used
            // if ($visitorVisitorQr->checkin_at) {
            //     return [
            //         'success' => false,
            //         'message' => 'The QR Code has already been scanned.',
            //         'data' => [
            //             'visitor_name' => $visitorVisitorQr->visitor->name ?? 'Unknown',
            //             'product_name' => $visitorVisitorQr->visitorOrderDetail->visitorProduct->name ?? 'Unknown',
            //             'checkin_time' => $visitorVisitorQr->checkin_at
            //     ]
            //     ];
            // }

            // Check product validity
            $product = $visitorVisitorQr->visitorOrderDetail->visitorProduct;
            if (!$product) {
                return [
                    'success' => false,
                    'message' => 'Product data not found.'
                ];
            }

            // Check if current date is before valid_date
            if ($product->valid_date && now()->lt($product->valid_date)) {
                return [
                    'success' => false,
                    'message' => 'QR Code is not yet valid. Becomes valid starting: ('. $product->name . ') ' . date('d/m/Y', strtotime($product->valid_date))
                ];
            }

            // Kita cari record activity yang sesuai dengan visitor_qr_id dan activity_id
            $activityRecord = VisitorActivity::where('visitor_qr_id', $visitorVisitorQr->id)
                ->where('activity_id', $activityId)
                ->first();

            if (!$activityRecord) {
                return [
                    'success' => false,
                    'message' => 'Pengunjung tidak terdaftar untuk kegiatan ini.'
                ];
            }

            // Cek apakah sudah pernah scan untuk kegiatan ini
            if ($activityRecord->checkin_at) {
                return [
                    'success' => false,
                    'message' => 'Sudah melakukan presensi di kegiatan ini.',
                    'data' => [
                        'visitor_name' => $visitorVisitorQr->visitor->name ?? 'Unknown',
                        'checkin_time' => $activityRecord->checkin_at
                    ]
                ];
            }

            // 4. Update checkin_at di tabel visitor_activities
            $activityRecord->update([
                'checkin_at' => now()
            ]);
            // Update checkin time
            // $visitorVisitorQr->update([
            //     'checkin_at' => now()
            // ]);

            return [
                'success' => true,
                'message' => 'QR Code scanned successfully.',
                'data' => [
                    'visitor_name' => $visitorVisitorQr->visitor->name ?? 'Unknown',
                    'product_name' => $product->name ?? 'Unknown',
                    'checkin_time' => now()->format('Y-m-d H:i:s')
                ]
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'An error occurred while processing the QR Code.'
            ];
        }
    }
} 