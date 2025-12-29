@extends('layouts.app')
@section('title')
  Admin - Order Page
@endsection

@section('styles')
  <link href={{ asset('css/admin/order.css') }} rel="stylesheet" />
@endsection

@section('content')
  <!-- ===============  FAQ wrapper start =============== -->
  <div class="bg-container">
    <div class="main-container container d-flex flex-column" style="margin-top: 150px; padding:20px;">
      <h1>Order</h1>
      @php
          $role = auth()->user()->getRoleNames()->first();
          echo $role;
          $isEventTeam = auth()->user()->hasRole('event-team')
      @endphp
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
    
    
      
      <table class="table table-bordered mt-3">
        <thead class="table-light">
          <tr>
            <th>Exhibitor</th>
            <th>Phone Code</th>
            <th>Phone</th>
            <th>Order Number</th>
            <th>Order Date</th>
            <th>Order Item</th>  {{-- Pengecekkan kondisi apakah ada booth dengan category_id = 5, jika role 'event-team' maka tampikan booth dengan category_id = 5 --}}
            <th>Total</th> {{-- Pengecekkan kondisi apakah ada booth dengan category_id = 5, jika role 'event-team' maka tampikan harga booth total dengan category_id = 5 --}}
            <th>Payment Status</th>
            <th>Action</th>
            <th>Last Updated</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($customers as $customer)
            @if ($customer->orders->isEmpty())
              <tr>
                <td>
                  <a target="_blank" href={{ route('admin.dashboard.customer', ['id' => $customer->id]) }}>
                    {{ $customer->name }}
                  </a>
                </td>
                <td>{{ $customer->countryPhoneCode()->phone_code ?? '-' }}</td>
                <td>{{ $customer->phone ?? '-' }}</td>
                <td colspan="6" class="text-center">No Orders</td>
              </tr>
            @else
              @php
                $rowspanCustomer = $customer->orders->sum(fn($order) => $order->orderDetails->count());
              @endphp
              
              @foreach ($customer->orders as $orderIndex => $order)
                @foreach ($order->orderDetails as $detailIndex => $detail)
                  <tr>
                    @if ($orderIndex == 0 && $detailIndex == 0)
                      <td rowspan="{{ $rowspanCustomer }}">
                        <a target="_blank" href={{ route('admin.dashboard.customer', ['id' => $customer->id]) }}>
                          {{ $customer->name }}
                        </a>
                      </td>
                      <td rowspan="{{ $rowspanCustomer }}">{{ $customer->countryPhoneCode()->phone_code ?? '-' }}</td>
                      <td rowspan="{{ $rowspanCustomer }}">{{ $customer->phone ?? '-' }}</td>
                    @endif

                    @if ($detailIndex == 0)
                      <td rowspan="{{ $order->orderDetails->count() }}">{{ $order->order_number }}</td>
                      <td rowspan="{{ $order->orderDetails->count() }}">
                        {{ date("d-m-Y \a\t H:i:s", strtotime($order->created_at)) }}
                      </td>
                    @endif
                    
                    <td>
                      @if (!$isEventTeam || ($detail->booth->category_id == 5))
                          <div>
                              <p class="fw-bold">
                                  {{ ucfirst($detail->booth->name) ?? '-' }} ({{ number_format($detail->booth->price ?? 0, 0, ',', '.') }})
                              </p>
                              <p class="text-muted">
                                  {{ ucfirst($detail->booth->description) ?? '-' }} 
                              </p>
                          </div>
                      @else
                          <p>-</p>
                      @endif
                  </td>
                    
                    @if ($detailIndex == 0)
                    <td rowspan="{{ $order->orderDetails->count() }}">
                      @if (!$isEventTeam)
                          {{ number_format($order->total_price, 0, ',', '.') }}
                      @else
                          {{ number_format($order->orderDetails->where('booth.category_id', 5)->sum('booth.price'), 0, ',', '.') }}
                      @endif
                  </td>
                      <td rowspan="{{ $order->orderDetails->count() }}">
                        @php
                            $statusColor = match($order->order_status_id) {
                              \App\Models\OrderStatus::ORDER_STATUS['unpaid'] => 'text-warning',
                                \App\Models\OrderStatus::ORDER_STATUS['paid'] => 'text-success',
                                \App\Models\OrderStatus::ORDER_STATUS['canceled'] => 'text-danger',
                                default => 'text-secondary',
                            };
                        @endphp
                        <div>
                          <p class="fw-bold {{ $statusColor }}">
                            {{ ucfirst(array_search($order->order_status_id, \App\Models\OrderStatus::ORDER_STATUS)) }} 
                          </p>
                          <p class="text-muted">
                            Note : {{$order->note ?? '-' }}
                          </p>
                        </div>
                      </td>
                      <td rowspan="{{ $order->orderDetails->count() }}">
                        @if ($order->order_status_id == \App\Models\OrderStatus::ORDER_STATUS['unpaid'])
                        <div class="d-flex gap-3">
                          <a class="btn btn-success" href="#" data-bs-toggle="modal" data-bs-target="#changeOrderStatusModalPaid-{{$order->id}}">
                            Set to Paid
                          </a>
                          <a class="btn btn-danger" href="#" data-bs-toggle="modal" data-bs-target="#changeOrderStatusModalCancel-{{$order->id}}">
                            Set to Cancel
                          </a>
                        </div>
                          {{-- Modal Set to paid --}}
                          <div class="modal fade" id="changeOrderStatusModalPaid-{{$order->id}}" tabindex="-1" aria-labelledby="changeOrderStatusModalPaid-{{$order->id}}-Label" aria-hidden="true">
                            <div class="modal-dialog">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title" id="cancelOrderModalLabel">Set to Paid</h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form method="POST" action="{{ route('admin.dashboard.set-order-paid', ['id' => $order->id]) }}">
                                  @csrf
                                  @method('POST')
                                  <div class="modal-body">
                                    <p>Are You Sure to set this order to 'Paid'??</p>
                                    <p class="fw-bold">Retype this</p>
                                    <p>{{ $order->order_number }}</p>
                                    <input class="mt-3 form-control" type="text" name="orderNumber" placeholder="Retype Order Number" required>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-success">Set to `Paid`</button>
                                  </div>
                                </form>
                              </div>
                            </div>
                          </div>
                          {{-- End of Modal Set to paid --}}
                          {{-- Modal Set to paid --}}
                          <div class="modal fade" id="changeOrderStatusModalCancel-{{$order->id}}" tabindex="-1" aria-labelledby="changeOrderStatusModalCancel-{{$order->id}}-Label" aria-hidden="true">
                            <div class="modal-dialog">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title" id="cancelOrderModalLabel">Set to Cancel</h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form method="POST" action="{{ route('admin.dashboard.set-order-cancel', ['id' => $order->id]) }}">
                                  @csrf
                                  @method('DELETE')
                                  <div class="modal-body">
                                    <p>Are You Sure to set this order to 'Cancel'??</p>
                                    <p class="fw-bold">Retype this</p>
                                    <p>{{ $order->order_number }}</p>
                                    <input class="mt-3 form-control" type="text" name="orderNumber" placeholder="Retype Order Number" required>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-danger">Set to `Cancel`</button>
                                  </div>
                                </form>
                              </div>
                            </div>
                          </div>
                          {{-- End of Modal Set to paid --}}
                        @endif
                      </td>
                      <td rowspan="{{ $order->orderDetails->count() }}">
                        {{ date("d-m-Y \a\t H:i:s", strtotime($order->updated_at)) }}
                      </td>
                    @endif
                  </tr>
                @endforeach
              @endforeach
            @endif
          @endforeach
          
        </tbody>
      </table>
    </div>
  </div>
@endsection
