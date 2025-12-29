<?php

namespace App\Http\Livewire\Admin;

use App\Models\Booth;
use App\Models\Customer;
use App\Models\OrderDetailStatus;
use Auth;
use Livewire\Component;
use Log;

class Order extends Component
{
    public $selectedStatusId = null;
    public $invoiceNumbers = [];
    public $originalInvoiceNumbers = [];
    public $editedOrders = [];

    protected $listeners = ['markAsEditedInvoiceNumber'];


    // Variable for filter
    public $exhibitorFilter = '';
    public $companyFilter = '';
    public $orderNumberFilter = '';
    public $invoiceNumberFilter = '';

    // End of variable for filter

    // ✅ Simpan status di query string
    protected $queryString = [
        'selectedStatusId' => ['except' => ''],
        'exhibitorFilter' => ['except' => ''],
        'companyFilter' => ['except' => ''],
        'orderNumberFilter' => ['except' => ''],
        'invoiceNumberFilter' => ['except' => ''],
    ];

    public function markAsEditedInvoiceNumber($orderId)
    {
        if (!in_array($orderId, $this->editedOrders)) {
            $this->editedOrders[] = $orderId;
        }
    }

    public function saveInvoiceNumber($orderId)
    {
        $invoiceNumber = $this->invoiceNumbers[$orderId];

        $order = \App\Models\Order::with('invoice')->find($orderId);
        if (!$order)
            return;

        if ($order->invoice) {
            $order->invoice->update(['invoice_number' => $invoiceNumber]);
        } else {
            $order->invoice()->create(['invoice_number' => $invoiceNumber]);
        }

        $this->originalInvoiceNumbers[$orderId] = $invoiceNumber;
        $this->editedOrders = array_diff($this->editedOrders, [$orderId]);
    }

    public function cancelEditInvoiceNumber($orderId)
    {
        $this->invoiceNumbers[$orderId] = $this->originalInvoiceNumbers[$orderId];
        $this->editedOrders = array_diff($this->editedOrders, [$orderId]);
    }
    public function refreshData()
    {
        $this->editedOrders = [];
    }

    public function resetFilters()
    {
        $this->exhibitorFilter = '';
        $this->companyFilter = '';
        $this->orderNumberFilter = '';
        $this->invoiceNumberFilter = '';
        $this->selectedStatusId = null;
        $this->refreshData(); 
    }


    public function render()
    {

        $statusToFilter = $this->selectedStatusId;

        $customers = Customer::with(['orders.orderDetails.booth.category', 'orders.invoice', 'orders.orderDetails.subproduct'])
            ->when($this->exhibitorFilter, fn($query) =>
                $query->where('name', 'like', '%' . $this->exhibitorFilter . '%'))
            ->when($this->companyFilter, fn($query) =>
                $query->where('company_name', 'like', '%' . $this->companyFilter . '%'))
            ->orderBy('id')
            ->get();

        $customers->each(function ($customer) use ($statusToFilter) {
            $customer->orders->each(function ($order) use ($statusToFilter) {
                // Simpan invoice number agar tidak hilang
                $invoiceNumber = $order->invoice->invoice_number ?? '';
                if (!in_array($order->id, $this->editedOrders)) {
                    $this->invoiceNumbers[$order->id] = $invoiceNumber;
                    $this->originalInvoiceNumbers[$order->id] = $invoiceNumber;
                }

                // Filter order details
                $order->orderDetails = $order->orderDetails->filter(function ($detail) use ($statusToFilter) {
                    $user = Auth::user();

                    $passRoleFilter = true;
                    if ($user->hasRole('event-team')) {
                        $passRoleFilter = $detail->booth->category_id == Booth::CATEGORY['umkm'];
                    } elseif ($user->hasRole('business-team')) {
                        $passRoleFilter = $detail->booth->category_id != Booth::CATEGORY['umkm'];
                    }

                    $passStatusFilter = $statusToFilter
                        ? $detail->order_detail_status_id == $statusToFilter
                        : true;

                    return $passRoleFilter && $passStatusFilter;
                })->values();
            });

            $customer->orders = $customer->orders
                ->filter(function ($order) {
                    $matchOrderNumber = $this->orderNumberFilter
                        ? str_contains(strtolower($order->order_number), strtolower($this->orderNumberFilter))
                        : true;

                    $matchInvoiceNumber = $this->invoiceNumberFilter
                        ? str_contains(strtolower($order->invoice->invoice_number ?? ''), strtolower($this->invoiceNumberFilter))
                        : true;

                    return $matchOrderNumber && $matchInvoiceNumber && $order->orderDetails->isNotEmpty();
                })
                ->values();
        });

        return view('admin.order.livewire.order', [
            'customers' => $customers,
            'statuses' => OrderDetailStatus::ORDER_DETAIL_STATUS,
        ]);
    }
}