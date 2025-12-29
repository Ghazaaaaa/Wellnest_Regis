<?php

namespace App\Http\Controllers\Exhibitor;

use App\Http\Controllers\Controller;
use App\Jobs\SendCanceledMailJob;
use App\Models\Order;
use App\Models\OrderDetailStatus;
use App\Models\OrderStatus;
use App\Services\OrderMailerService;
use DB;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function cancelOrder($id, Request $request, OrderMailerService $mailer) {
        $user = Auth::user();
        // Validasi input
        $validated = $request->validate([
            'reason' => 'nullable|string|max:255',
        ]);
        try {
            // Ambil order berdasarkan ID
            $order = Order::with('orderDetails')->findOrFail($id);
    
            // Pastikan order belum dibatalkan sebelumnya
            if ($order->order_status_id === OrderStatus::ORDER_STATUS['canceled']) {
                return redirect()->back()->with('error', 'This order has been canceled before');
            }
            DB::beginTransaction();
            // Update status order ke "Cancelled"
            $order->update([
                'order_status_id' => OrderStatus::ORDER_STATUS['canceled'],
                'note' => "CANCELED: " . ($validated['reason'] ?? 'No reason provided'),
            ]);
    
            // Perbarui status setiap order detail
            foreach ($order->orderDetails as $orderDetail) {
                $orderDetail->update([
                    'order_detail_status_id' => OrderDetailStatus::ORDER_DETAIL_STATUS['canceled'],
                ]);
            }

            try {
                dispatch(new SendCanceledMailJob($user, $order))->onQueue('default');
            } catch (Exception $e) {
                throw new \RuntimeException('Checkout email could not be sent.', 500, $e);
            }
            DB::commit();
            // return redirect("dashboard/order?orderPage=canceled")
            //     ->with('success', 'Order '.$order->number.' has been canceled');
            return redirect("dashboard/booth")
                ->with('success', 'Order '.$order->order_number.' has been canceled');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error while cancelling order, try again later.');
        }
    }
    
}
