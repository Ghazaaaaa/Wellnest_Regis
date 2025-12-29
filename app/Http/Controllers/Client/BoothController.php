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

class BoothController extends Controller
{
    public function getBooth($id)
    {
        $booth = Booth::with([
            'category.categoryDesigns',
            'orderDetails' => function ($query) {
                $query->firstWhere('order_detail_status_id', '!=', OrderDetailStatus::ORDER_DETAIL_STATUS['canceled']);
            },
            'orderDetails.orderDetailStatus',
            'orderDetails.order.customer',
            'orderDetails.subproduct',
            'subproducts' => function ($query) {
                $query->orderBy('id', 'asc');
            },
            'subproducts.subproductDetails' => function ($query) {
                $query->orderBy('id', 'asc');
            }
        ])->where('name', $id)->first();




        if (!$booth) {
            return response()->json([
                'success' => false,
                'status' => 404,
                'message' => 'Booth not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'status' => 200,
            'data' => ['booth' => $booth],
        ]);
    }
}
