<?php

namespace App\Http\Controllers\Concert;

use App\Http\Controllers\Controller;
use App\Jobs\SendCheckoutMailJob;
use App\Jobs\SendCheckoutMailToTeamJob;
use App\Models\Booth;
use App\Models\Cart;
use App\Models\CartProduct;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderDetailStatus;
use App\Models\OrderStatus;
use App\Models\ProductSubproduct;
use App\Models\Subproduct;
use App\Services\OrderMailerService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Str;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $token = env('CLIENT_TOKEN');
        $user = Auth::user();

        if (!$user || !$user->hasRole(['business-team', 'event-team', 'admin','scanner'])) {
            if ($request->token !== $token) {
                abort(404);
            }
        }

        return view('concert.dashboard');
    }

    public function getVisitorChartData(Request $request)
    {
        $token = env('CLIENT_TOKEN');
        $user = Auth::user();
        $concertActivityId = 99; // ID Gate Konser Anda

        if (!$user || !$user->hasRole(['business-team', 'event-team', 'admin', 'scanner'])) {
            if ($request->token !== $token) { abort(404); }
        }

        $visitorProducts = \App\Models\VisitorProduct::with(['orderDetails.visitorVisitorQr'])->get();

        $chartData = [
            'labels' => [],
            'registered' => [], 
            'qualified' => [],  // Kode lama dipertahankan
            'entered' => [],    
        ];

        foreach ($visitorProducts as $product) {
            // 1. Total Terdaftar (Semua yang beli produk ini)
            $registered = $product->orderDetails->count();

            // 2. Qualified (Tetap dihitung sesuai permintaan Anda, meski mungkin tidak tampil di JS)
            $qualified = $product->orderDetails->filter(function ($orderDetail) {
                return $orderDetail->visitorVisitorQr && 
                    $orderDetail->visitorVisitorQr->status === 'Clear';
            })->count();

            /**
             * 3. Entered (Logika Baru)
             * Kita menghitung berapa banyak QR dari produk ini yang sudah tercatat 
             * di tabel VisitorActivity untuk Gate Konser (ID 99)
             */
            $visitorQrIds = $product->orderDetails->pluck('visitorVisitorQr.id')->filter()->toArray();
            
            $entered = \App\Models\VisitorActivity::whereIn('visitor_qr_id', $visitorQrIds)
                ->where('activities_id', $concertActivityId)
                ->whereNotNull('checkin_at')
                ->count();

            $chartData['labels'][] = $product->name;
            $chartData['registered'][] = $registered;
            $chartData['qualified'][] = $qualified; // Tetap dikirim ke JSON
            $chartData['entered'][] = $entered;
        }

        return response()->json($chartData);
    }

}
