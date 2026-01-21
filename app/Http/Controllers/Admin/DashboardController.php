<?php

namespace App\Http\Controllers\Admin;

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

        return view('visitorcounting.dashboard');
    }

    public function getVisitorChartData(Request $request)
    {
        $token = env('CLIENT_TOKEN');
        $user = Auth::user();

        // Proteksi akses
        if (!$user || !$user->hasRole(['business-team', 'event-team', 'admin', 'scanner'])) {
            if ($request->token !== $token) {
                abort(404);
            }
        }

        // Ambil data produk dengan relasi QR-nya
        $visitorProducts = \App\Models\VisitorProduct::with(['orderDetails.visitorVisitorQr'])->get();

        $chartData = [
            'labels' => [],
            'registered' => [], // Total pendaftar
            'qualified' => [],  // Pengunjung yang statusnya sudah 'Clear' (siap masuk konser)
            'entered' => [],    // Pengunjung yang sudah scan di gate konser (checkin_at tidak null)
        ];

        foreach ($visitorProducts as $product) {
            // 1. Total Terdaftar per Produk
            $registered = $product->orderDetails->count();

            // 2. Menghitung yang sudah "Clear" (Syarat misi selesai)
            $qualified = $product->orderDetails->filter(function ($orderDetail) {
                return $orderDetail->visitorVisitorQr && 
                    $orderDetail->visitorVisitorQr->status === 'Clear';
            })->count();

            // 3. Menghitung yang sudah masuk Gate Konser (checkin_at terisi)
            $entered = $product->orderDetails->filter(function ($orderDetail) {
                return $orderDetail->visitorVisitorQr && 
                    $orderDetail->visitorVisitorQr->checkin_at !== null;
            })->count();

            // Masukkan ke array Chart
            $chartData['labels'][] = $product->name;
            $chartData['registered'][] = $registered;
            $chartData['qualified'][] = $qualified;
            $chartData['entered'][] = $entered;
        }

        return response()->json($chartData);
    }

}
