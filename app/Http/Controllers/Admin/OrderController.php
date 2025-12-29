<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booth;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderDetailStatus;
use App\Models\OrderStatus;
use Auth;
use DB;
use Exception;
use Illuminate\Http\Request;
use Log;

class OrderController extends Controller
{
    public function index()
    {
        // Ambil semua customer beserta orders dan orderDetails
        $customers = Customer::with(['orders.orderDetails.booth'])->orderBy('id')->get();
    
        // Periksa role pengguna
        if (Auth::user()->hasRole('event-team')) {
            // Hapus orderDetail yang memiliki booth.category_id != 5 (UMKM)
            $customers->each(function ($customer) {
                $customer->orders->each(function ($order) {
                    $order->orderDetails = $order->orderDetails->filter(function ($orderDetail) {
                        return $orderDetail->booth->category_id == Booth::CATEGORY['umkm'];
                    })->values(); // Reset indeks array
                });
    
                // Hapus order yang tidak memiliki orderDetails setelah filtering
                $customer->orders = $customer->orders->filter(fn($order) => $order->orderDetails->isNotEmpty())->values();
            });
    
        } elseif (Auth::user()->hasRole('business-team')) {
            // Hapus orderDetail yang memiliki booth.category_id = 5 (UMKM)
            $customers->each(function ($customer) {
                $customer->orders->each(function ($order) {
                    $order->orderDetails = $order->orderDetails->filter(function ($orderDetail) {
                        return $orderDetail->booth->category_id != Booth::CATEGORY['umkm'];
                    })->values();
                });
    
                // Hapus order yang tidak memiliki orderDetails setelah filtering
                $customer->orders = $customer->orders->filter(fn($order) => $order->orderDetails->isNotEmpty())->values();
            });
        }
    
        return view('admin.order.index', ['customers' => $customers]);
    }
    

    public function setOrderPaid($id, Request $request)
    {
        $order = Order::with(['orderDetails.booth'])->find($id);
        $request->validate([
            'orderNumber' => 'required|string',
        ]);

        if ($request->input('orderNumber') != $order->order_number) {
            return redirect()->back()->with('error', 'Order number confirmation does not match');
        }

        if ($order->order_status_id === OrderStatus::ORDER_STATUS['paid']) {
            return redirect()->back()->with('error', 'Order is already paid');
        }

        DB::beginTransaction();
        try {
            // Update status order
            $order->update(['order_status_id' => OrderStatus::ORDER_STATUS['paid']]);

            // Update status detail order
            $order->orderDetails()->update(['order_detail_status_id' => OrderDetailStatus::ORDER_DETAIL_STATUS['paid']]);

            DB::commit();

            // TODO :: send email to exhibitor

            return redirect()->route('admin.dashboard.orders')->with('success', 'Order ' . $order->order_number . ' marked as paid');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.dashboard.orders')->with('error', 'Failed to mark order as paid, try again later');
        }
    }
    public function setOrderCancel($id, Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'orderNumber' => 'required|string|max:255',
        ]);

        try {
            // Ambil order berdasarkan ID
            $order = Order::with('orderDetails')->findOrFail($id);
            
            if ($request->input('orderNumber') != $order->order_number) {
                return redirect()->back()->with('error', 'Order number confirmation does not match');
            }
            // Pastikan order belum dibatalkan sebelumnya
            if ($order->order_status_id === OrderStatus::ORDER_STATUS['canceled']) {
                return redirect()->back()->with('error', 'This order has been canceled before');
            }
            DB::beginTransaction();
            // Update status order ke "Cancelled"
            $order->update([
                'order_status_id' => OrderStatus::ORDER_STATUS['canceled'],
                'note' => "CANCELED: BY ADMIN",
            ]);

            // Perbarui status setiap order detail
            foreach ($order->orderDetails as $orderDetail) {
                $orderDetail->update([
                    'order_detail_status_id' => OrderDetailStatus::ORDER_DETAIL_STATUS['canceled'],
                ]);
            }
            DB::commit();
            // TODO :: send email to exhibitor
            return redirect()->route('admin.dashboard.orders')
                ->with('success', 'Order ' . $order->order_number . ' has been canceled');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error while cancelling order, try again later.');
        }
    }

    public function setOrderDetailPaid($id,Request $request){
        $orderDetail = OrderDetail::with(relations: ['order', 'booth'])->find($id);
        $request->validate([
            'orderNumber' => 'required|string',
        ]);

        if ($request->input('orderNumber') != $orderDetail->order->order_number) {
            return redirect()->back()->with('error', 'Order  number confirmation does not match');
        }

        if ($orderDetail->order_detail_status_id === OrderDetailStatus::ORDER_DETAIL_STATUS['paid']) {
            return redirect()->back()->with('error', 'Order Detail is already paid');
        }

        DB::beginTransaction();
        try {
            // Update status order
            $orderDetail->update(['order_detail_status_id' => OrderDetailStatus::ORDER_DETAIL_STATUS['paid']]);

            // TODO: PERHITUNGKAN TOTAL ORDER DETAIL DI ORDER

            DB::commit();

            return redirect()->back()->with('success', 'Booth ' . $orderDetail->booth->name  . ' in order number '. $orderDetail->order->order_number . ' marked as paid');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to mark order as paid, try again later');
        }
    }

    public function setOrderDetailCancel($id, Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'orderNumber' => 'required|string|max:255',
        ]);

        try {
            // Ambil order berdasarkan ID
            $orderDetail = OrderDetail::with(relations: ['order', 'booth'])->findOrFail($id);
            
            if ($request->input('orderNumber') != $orderDetail->order->order_number) {
                return redirect()->back()->with('error', 'Order  number confirmation does not match');
            }
            // Pastikan order belum dibatalkan sebelumnya
            if ($orderDetail->order_detail_status_id === OrderDetailStatus::ORDER_DETAIL_STATUS['canceled']) {
                return redirect()->back()->with('error', 'This order has been canceled before');
            }
            DB::beginTransaction();
            // Update status order ke "Cancelled"
            $orderDetail->update([
                'order_detail_status_id' => OrderDetailStatus::ORDER_DETAIL_STATUS['canceled'],
            ]);
            DB::commit();
            return redirect()->back()->with('success', 'Booth ' . $orderDetail->booth->name  . ' in order number '. $orderDetail->order->order_number . ' marked as canceled');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error while cancelling order, try again later.');
        }
    }


}
