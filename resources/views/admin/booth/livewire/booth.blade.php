<div wire:poll.5s class="main-container container d-flex flex-column" style="margin-top: 150px; padding:20px;">
      <div class="mb-3">
        <h1>Booths</h1>
        <div>
          <table class="mt-3">
            <thead class="table-light">
                <tr>
                    <th>Category</th>
                    <th>Booked Paid / Total Booths</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($summary as $category => $data)
                    <tr>
                        <td>{{ ucfirst(str_replace('-', ' ', $category)) }}</td>
                        <td>{{ $data['booked'] }} / {{ $data['total'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        
        </div>
      </div>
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
    <table>
        <thead>
            <tr>
                <th>Booth Name</th>
                <th>Exhibitor</th>
                <th>Booked (Paid) at</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($booths as $booth)
            <tr>
                <td>
                  <div>
                    <p class="fw-bold">
                      {{ ucfirst($booth->name) ?? '-' }}
                    </p>
                    <p class="text-muted">
                      {{ ucfirst($booth->category->description) ?? '-' }} 
                    </p>
                  </div>
                </td>
                <td>
                    @php
                        $orderDetails = $booth->orderDetails;
                        $exhibitor = null;
                        $bookedAt = "-";
                        if ($orderDetails->isNotEmpty()){
                            foreach ($orderDetails as $orderDetail){
                                if ($orderDetail->order_detail_status_id == \App\Models\OrderDetailStatus::ORDER_DETAIL_STATUS['paid']){
                                    $bookedAt = date("d-m-Y \a\\t H:i:s", strtotime($orderDetail->updated_at));
                                    $order = $orderDetail->order;
                                    $exhibitor = $order->customer;
                                    break;
                                }
                            }
                        }
                    @endphp
                    @if ($exhibitor !=null)
                        <a target="_blank" href={{route('admin.dashboard.customer',['id' => $exhibitor->id])}}>{{$exhibitor->name}}</a>
                        <p>
                          <span class="fw-bolder text-muted">Booth type:</span> {{$orderDetail->subproduct->name}}
                        </p>
                        <p>
                          <span class="fw-bolder text-muted">Notes:</span> {{$orderDetail->notes}}
                        </p>
                    @else
                        -
                    @endif
                    
                </td>
                <td>
                  {{$bookedAt}}   
                </td>
            </tr>
                
            @endforeach
        </tbody>
    </table>
    </div>