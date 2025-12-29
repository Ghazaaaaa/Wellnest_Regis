<div>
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
        {{-- <div class="mb-3">
            <p class="fs-6 text-muted mb-0">
               Payment confirmed at: {{ date(" d-m-Y \a\\t H:i:s", strtotime($order->updated_at)) }}
            </p>
        </div> --}}
    </div>
    @endforeach
</div>