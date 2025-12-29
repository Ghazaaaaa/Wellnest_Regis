<?php

namespace App\Http\Controllers\Client;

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

        return view('client.dashboard');
    }

    public function getVisitorChartData(Request $request){

        $token = env('CLIENT_TOKEN');
        $user = Auth::user();

        if (!$user || !$user->hasRole(['business-team', 'event-team', 'admin','scanner'])) {
            if ($request->token !== $token) {
                abort(404);
            }
        }
        $visitorProducts = \App\Models\VisitorProduct::with(['orderDetails.visitorVisitorQr'])->get();

        $chartData = [
            'labels' => [],
            'registered' => [],
            'scanned' => [],
            'not_scanned' => [],
        ];

        foreach ($visitorProducts as $product) {
            $registered = $product->orderDetails->count();
            $scanned = $product->orderDetails->filter(function ($orderDetail) {
                return $orderDetail->visitorVisitorQr && $orderDetail->visitorVisitorQr->checkin_at !== null;
            })->count();

            $chartData['labels'][] = $product->name;
            $chartData['registered'][] = $registered;
            $chartData['scanned'][] = $scanned;
            $chartData['not_scanned'][] = $registered - $scanned;
        }

        return response()->json($chartData);
    }

}
