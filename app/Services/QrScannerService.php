<?php

namespace App\Services;

use App\Models\VisitorVisitorQr;
use App\Models\VisitorActivity;
use App\Models\Activity;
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
            $activity = Activity::find($activityId);
            $activityName = $activity ? $activity->name : 'Unknown Activity';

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

            $product = $visitorVisitorQr->visitorOrderDetail->visitorProduct;
            if (!$product) {
                return ['success' => false, 'message' => 'Product data not found.'];
            }

            // Check if current date is before valid_date
            if ($product->valid_date && now()->lt($product->valid_date)) {
                return [
                    'success' => false,
                    'message' => 'QR Code is not yet valid. Becomes valid starting: ('. $product->name . ') ' . date('d/m/Y', strtotime($product->valid_date))
                ];
            }

            // Tentukan ID Kegiatan Konser
            $concertActivityId = 99; 

            // Ambil data record aktivitas (baik konser maupun biasa)
            $activityRecord = VisitorActivity::where('visitor_qr_id', $visitorVisitorQr->id)
                ->where('activities_id', $activityId)
                ->first();

            if (!$activityRecord) {
                return [
                    'success' => false, 
                    'message' => 'Pengunjung tidak terdaftar untuk kegiatan ini.',
                    'data' => [
                        'visitor_name' => $visitorVisitorQr->visitor->name ?? 'Unknown',
                        'product_name' => $activityName ?? 'Unknown',
                        'checkin_time' => '-'
                    ]
                ];
            }

            // --- PROTEKSI SCAN GANDA (Berlaku untuk Konser & Booth Biasa) ---
            if ($activityRecord->checkin_at) {
                $waktuScan = ($activityRecord->checkin_at instanceof \Carbon\Carbon) 
                    ? $activityRecord->checkin_at 
                    : \Carbon\Carbon::parse($activityRecord->checkin_at);

                return [
                    'success' => false,
                    'message' => 'Peringatan: Pengunjung sudah pernah scan di ' . $activityName . ' sebelumnya.',
                    'data' => [
                        'visitor_name' => $visitorVisitorQr->visitor->name ?? 'Unknown',
                        'product_name' => $activityName ?? 'Unknown',
                        'checkin_time' => $waktuScan->format('d/m/Y H:i:s') 
                    ]
                ];
            }

            // --- PROSES CHECK-IN ---
            // Update waktu scan di tabel aktivitas
            $activityRecord->update(['checkin_at' => now()]);

            // Jika yang di-scan adalah Konser, update juga checkin_at di tabel utama
            if ($activityId == $concertActivityId) {
                $visitorVisitorQr->update(['checkin_at' => now()]);
                $message = 'Selamat menikmati konser! Akses diberikan.';
            } else {
                // Logika pengecekan sisa booth untuk update status 'Clear' (tetap ada sebagai pelengkap data)
                $remaining = VisitorActivity::where('visitor_qr_id', $visitorVisitorQr->id)
                    ->where('activities_id', '!=', $concertActivityId)
                    ->whereNull('checkin_at')
                    ->count();

                if ($remaining === 0) {
                    $visitorVisitorQr->update(['status' => 'Clear']);
                    $message = 'Presensi berhasil. Semua booth telah dikunjungi.';
                } else {
                    $message = 'Presensi berhasil di booth ' . $activityName . '. Sisa booth: ' . $remaining;
                }
            }

            return [
                'success' => true,
                'message' => $message,
                'data' => [
                    'visitor_name' => $visitorVisitorQr->visitor->name ?? 'Unknown',
                    'product_name' => $activityName ?? 'Unknown',
                    'checkin_time' => now()->format('Y-m-d H:i:s')
                ]
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ];
        }
    }
    
    public function processQrScanOld($qrData, $activityId = null)
    {
        try {
            $activity = Activity::find($activityId);
            $activityName = $activity ? $activity->name : 'Unknown Activity';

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

            $activityRecord = VisitorActivity::where('visitor_qr_id', $visitorVisitorQr->id)
                ->where('activities_id', $activityId) // Gunakan activities_id sesuai SQL Anda
                ->first();

            // --- LOGIKA KHUSUS KONSER (REWARD) ---
            // Tentukan ID Kegiatan yang dianggap sebagai Pintu Konser
            $concertActivityId = 99; // GANTI DENGAN ID KONSER ANDA

            if ($activityId == $concertActivityId) {
                // Cek apakah status sudah Clear
                if ($visitorVisitorQr->status !== 'Clear') {
                    return [
                        'success' => false,
                        'message' => 'Maaf, Anda belum menyelesaikan semua kegiatan wajib. Status saat ini: ' . $visitorVisitorQr->status,
                        'data' => [
                            'visitor_name' => $visitorVisitorQr->visitor->name ?? 'Unknown',
                            'product_name' => $activityName ?? 'Unknown',
                            'checkin_time' => now()->format('Y-m-d H:i:s')
                        ]
                    ];
                }

                // Cek jika sudah pernah masuk konser
                if ($visitorVisitorQr->checkin_at) {
                    return [
                        'success' => false,
                        'message' => 'Anda sudah masuk ke area konser sebelumnya.',
                        'data' => [
                            'visitor_name' => $visitorVisitorQr->visitor->name ?? 'Unknown',
                            'product_name' => $activityName ?? 'Unknown',
                            'checkin_time' => now()->format('Y-m-d H:i:s')
                        ]
                    ];
                }

                // Jika OK, update checkin_at utama sebagai tanda sudah masuk konser
                $visitorVisitorQr->update(['checkin_at' => now()]);
                $activityRecord->update(['checkin_at' => now()]);


                return [
                    'success' => true,
                    'message' => 'Selamat menikmati konser! Akses diberikan.',
                    'data' => [
                        'visitor_name' => $visitorVisitorQr->visitor->name ?? 'Unknown',
                        'product_name' => $activityName ?? 'Unknown',
                        'checkin_time' => now()->format('Y-m-d H:i:s')
                    ]
                ];
            }

            // --- LOGIKA KEGIATAN BIASA (SYARAT) ---
            

            if (!$activityRecord) {
                return [
                    'success' => false, 
                    'message' => 'Pengunjung tidak terdaftar untuk kegiatan ini.',
                    'data' => [
                        'visitor_name' => $visitorVisitorQr->visitor->name ?? 'Unknown',
                        'product_name' => $activityName ?? 'Unknown',
                        'checkin_time' => '-'
                    ]
                ];
            }

            // PROTEKSI SCAN GANDA DI BOOTH BIASA
            if ($activityRecord->checkin_at) {
                $waktuScan = ($activityRecord->checkin_at instanceof \Carbon\Carbon) 
                    ? $activityRecord->checkin_at 
                    : \Carbon\Carbon::parse($activityRecord->checkin_at);

                return [
                    'success' => false,
                    'message' => 'Peringatan: Pengunjung sudah pernah scan di booth ' . $activityName . ' sebelumnya.',
                    'data' => [
                        'visitor_name' => $visitorVisitorQr->visitor->name ?? 'Unknown',
                        'product_name' => $activityName ?? 'Unknown',
                        'checkin_time' => $waktuScan->format('d/m/Y H:i:s') 
                    ]
                ];
            }

            // Update presensi kegiatan
            $activityRecord->update(['checkin_at' => now()]);

            // Cek apakah semua kegiatan (selain konser) sudah selesai
            $remaining = VisitorActivity::where('visitor_qr_id', $visitorVisitorQr->id)
                ->where('activities_id', '!=', $concertActivityId) // Jangan hitung gate konser itu sendiri
                ->whereNull('checkin_at')
                ->count();

            if ($remaining === 0) {
                // Semua syarat terpenuhi, ubah status ke Clear
                $visitorVisitorQr->update(['status' => 'Clear']);
                $message = 'Presensi berhasil. SEMUA KEGIATAN SELESAI! Anda sekarang bisa masuk ke konser.';
            } else {
                $message = 'Presensi berhasil. Sisa kegiatan wajib: ' . $remaining;
            }
            // Update checkin time
            // $visitorVisitorQr->update([
            //     'checkin_at' => now()
            // ]);

            return [
                'success' => true,
                'message' => $message,
                'data' => [
                    'visitor_name' => $visitorVisitorQr->visitor->name ?? 'Unknown',
                    'product_name' => $activityName ?? 'Unknown',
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