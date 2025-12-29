<div>
    @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show mt-3 mb-3" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3 mb-3" role="alert">
        {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @if ($orders->isEmpty())
        <div class="text-center mb-5">
            <img  src={{asset('images/icons/empty-cart.png')}} alt="" style="width: 40%; opacity: 0.2;">
            <p class="fs-3 text-muted">No Orders found</p>
        </div>
    @endif
    
    @foreach ($orders as $order)
    <div class="order-summary mt-5 mb-5">
        <div class="d-flex align-items-center justify-content-between">
            <div id="order-header" class="flex-grow-1">
                <p class="fs-6 fw-light mb-1">Order Number:</p>
                <h3 class="order-title fs-4 mb-1">
                    {{$order->order_number}}
                </h3>
                <p class="fs-6 text-muted mb-0">
                    {{ date("d-m-Y \a\\t H:i:s", strtotime($order->created_at)) }}
                </p>
            </div>
        
            <!-- Icon titik tiga (dropdown menu) -->
            <div>
                <button class="btn btn-light p-1" type="button" data-bs-toggle="modal"  data-bs-target="#cancelOrderModal">
                    <i class="bi bi-trash" style="color:red"></i>
                </button>
            </div>
            {{-- <div class="dropdown">
                <button class="btn btn-light p-1" type="button" id="orderOptions" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-three-dots"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="orderOptions">
                    <li>
                        <a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#cancelOrderModal">
                            Cancel Order
                        </a>
                    </li>
                </ul>
            </div> --}}
        </div>
        
        <!-- Modal Konfirmasi Cancel Order -->
        <div class="modal fade" id="cancelOrderModal" tabindex="-1" aria-labelledby="cancelOrderModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="cancelOrderModalLabel">Confirm Cancellation</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" action="{{ route('order.cancel-order', ['id' => $order->id]) }}">
                        @csrf
                        @method('DELETE')
                        <div class="modal-body">
                            <p>Are you sure you want to cancel this order?</p>
                            <input class="mt-3 form-control" type="text" name="reason" placeholder="Reason to cancel" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-danger">Yes, Cancel Order</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>        
        
        
        <hr class="mt-2">
        <div class="order-items">
            @foreach ($order->orderDetails as $orderDetail)
            <div class="order-item">
                <div class="order-info">
                    <h4 class="fw-bold">{{ucfirst($orderDetail->booth->name) }}</h4>
                    <p class="fs-6">Booth type : {{$orderDetail->subproduct->name}}</p>
                    <p class="size">{{$orderDetail->booth->category->description}}</p>
                    <p class="fs-6"> <span>Notes : </span>{{$orderDetail->notes ?? '-'}}</p>
                </div>
                <div>
                    @php
                    $statusColor = match($orderDetail->order_detail_status_id) {
                        \App\Models\OrderDetailStatus::ORDER_DETAIL_STATUS['unpaid'] => 'text-warning',
                        \App\Models\OrderDetailStatus::ORDER_DETAIL_STATUS['paid'] => 'text-success',
                        \App\Models\OrderDetailStatus::ORDER_DETAIL_STATUS['canceled'] => 'text-danger',
                        default => 'text-secondary',
                    };
                    @endphp
                    <p class="price text-end"> {{ \App\Models\Booth::formatRupiah($orderDetail->product_price) }}</p>
                    <p class="text-end {{$statusColor}}"> {{ucfirst(array_search( $orderDetail->order_detail_status_id, \App\Models\OrderDetailStatus::ORDER_DETAIL_STATUS,))}}  </p>
                    @if ($orderDetail->order_detail_status_id != \App\Models\OrderDetailStatus::ORDER_DETAIL_STATUS['unpaid'])
                        <p class="text-muted text-end">{{date("d-m-Y \a\t H:i:s", strtotime($orderDetail->updated_at))}} </p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    
        <div class="order-total">
            <span class="total-label">Total :</span>
            <span class="total-price">{{\App\Models\Booth::formatRupiah($order->total_price) }}</span>
        </div>
    
        <p class="fs-5"><span class="fw-bold">Your order is being processed.</span>&nbsp;Our representative team will contact you via the registered <b> phone number </b></p>
    </div>
    @endforeach
</div>