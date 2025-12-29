<div>
    <div class="d-flex justify-content-between align-items-center mb-3 mt-3">
        <div class="d-flex align-items-center mb-3 gap-3">
            <select wire:model="selectedStatusId" id="filterStatus" class="form-select d-inline-block w-auto">
                <option value="">-- All Status --</option>
                @foreach ($statuses as $key => $value)
                    <option value="{{ $value }}">{{ ucfirst(str_replace('_', ' ', $key)) }}</option>
                @endforeach
            </select>
            <!-- Button trigger modal -->
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#filtersModal">
                Filter By
            </button>

            <!-- Modal -->
            <div class="modal fade" id="filtersModal" tabindex="-1" aria-labelledby="filtersModalLabel"
                >
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="filtersModalLabel">Filters</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="d-flex flex-column gap-3">
                                <div>
                                    <label for="exhibitor_filter">Exhibitor</label>
                                    <input wire:model.defer="exhibitorFilter" type="text" name="exhibitor_filter"
                                        id="exhibitor_filter">
                                </div>
                                <div>
                                    <label for="company_filter">Company</label>
                                    <input wire:model.defer="companyFilter" type="text" name="company_filter"
                                        id="company_filter">
                                </div>
                                <div>
                                    <label for="order_number_filter">Order Number</label>
                                    <input wire:model.defer="orderNumberFilter" type="text" name="order_number_filter"
                                        id="order_number_filter">
                                </div>
                                <div>

                                    <label for="invoice_number_filter">Invoice Number</label>
                                    <input wire:model.defer="invoiceNumberFilter" type="text"
                                        name="invoice_number_filter" id="invoice_number_filter">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" wire:click="refreshData"
                                data-bs-dismiss="modal">Filter</button>
                        </div>
                    </div>
                </div>
            </div>
            {{-- End of modal --}}
            <button type="button" class="btn btn-outline-secondary me-auto" wire:click="resetFilters"
                data-bs-dismiss="modal">
                Reset Filter
            </button>
        </div>


        <button wire:click="refreshData" class="btn btn-outline-primary">
            <i class="bi bi-arrow-clockwise"></i> Refresh
        </button>
    </div>

    <table border="1" cellspacing="0" cellpadding="5">
        <thead>
            <tr>
                <th>Exhibitor</th>
                <th>Company</th>
                <th>Phone Code</th>
                <th>Phone</th>
                <th>Order Number</th>
                <th>Invoice Number</th>
                <th>Booth Name</th>
                <th>Booth Payment Status</th>
                <th>Booth Payment Action</th>
                <th>Booth Last Updated</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($customers as $customer)
                        @php
                            $orderCount = $customer->orders->count();
                            $firstOrder = true;
                        @endphp
                        @foreach ($customer->orders as $order)
                                @php
                                    $orderDetailCount = $order->orderDetails->count();
                                    $firstOrderDetail = true;
                                @endphp
                                @foreach ($order->orderDetails as $orderDetail)
                                    <tr>
                                        @if ($firstOrder)
                                            <td rowspan="{{ $customer->orders->sum(fn($o) => $o->orderDetails->count()) }}">
                                                <a target="_blank" href={{ route('admin.dashboard.customer', ['id' => $customer->id]) }}>
                                                    {{ $customer->name }}
                                                </a>
                                            </td>
                                            <td rowspan="{{ $customer->orders->sum(fn($o) => $o->orderDetails->count()) }}">
                                                {{ $customer->company_name }}
                                            </td>
                                            <td rowspan="{{ $customer->orders->sum(fn($o) => $o->orderDetails->count()) }}">
                                                {{ $customer->countryPhoneCode()->phone_code ?? '-' }}
                                            </td>
                                            <td rowspan="{{ $customer->orders->sum(fn($o) => $o->orderDetails->count()) }}">
                                                {{ $customer->phone }}
                                            </td>
                                            @php $firstOrder = false; @endphp
                                        @endif

                                        @if ($firstOrderDetail)
                                            <td rowspan="{{ $orderDetailCount }}">{{ $order->order_number }}</td>
                                            <td rowspan="{{ $orderDetailCount }}">
                                                <div style="min-width: 150px; max-width: 100%;">
                                                    <textarea wire:model.lazy="invoiceNumbers.{{ $order->id }}"
                                                        wire:change="markAsEditedInvoiceNumber({{ $order->id }})" rows="7" class="form-control"
                                                        style="
                                                                                                                                                                            resize: none;
                                                                                                                                                                            overflow-wrap: break-word;
                                                                                                                                                                            height: 150px;

                                                                                                                                                                            font-size: 18px;
                                                                                                                                                                            line-height: 1.4;
                                                                                                                                                                        ">
                                                                                                                                                                    </textarea>

                                                    @if(in_array($order->id, $editedOrders))
                                                        <div class="mt-2 d-flex gap-2">
                                                            <button wire:click="saveInvoiceNumber({{ $order->id }})" class="btn btn-sm btn-success">
                                                                Save
                                                            </button>
                                                            <button wire:click="cancelEditInvoiceNumber({{ $order->id }})"
                                                                class="btn btn-sm btn-secondary">
                                                                Cancel
                                                            </button>
                                                        </div>
                                                    @endif

                                                </div>

                                            </td>
                                            @php $firstOrderDetail = false; @endphp
                                        @endif

                                        <td>
                                            <div>
                                                <p class="fw-bold">
                                                    {{ ucfirst($orderDetail->booth->name ?? '-') }}
                                                </p>
                                                <p class="text-muted">
                                                    Booth type : {{ ucfirst($orderDetail->subproduct->name ?? '-')}}
                                                </p>
                                                <p class="">
                                                    {{ 'Rp. ' . number_format($orderDetail->product_price ?? 0, 0, ',', '.') }}
                                                </p>
                                                <p class="text-muted">
                                                    {{ ucfirst($orderDetail->booth->category->description ?? '-')}}
                                                </p>
                                                <p>
                                                    <span class="fw-bolder text-muted">Notes:</span> {{$orderDetail->notes}}
                                                </p>
                                            </div>
                                        </td>
                                        @php
                                            $statusColor = match ($orderDetail->order_detail_status_id) {
                                                \App\Models\OrderDetailStatus::ORDER_DETAIL_STATUS['unpaid'] => 'text-warning',
                                                \App\Models\OrderDetailStatus::ORDER_DETAIL_STATUS['paid'] => 'text-success',
                                                \App\Models\OrderDetailStatus::ORDER_DETAIL_STATUS['canceled'] => 'text-danger',
                                                default => 'text-secondary',
                                            };
                                          @endphp
                                        <td class="{{$statusColor}}">
                                            {{ ucfirst(array_search($orderDetail->order_detail_status_id, \App\Models\OrderStatus::ORDER_STATUS)) }}
                                        </td>
                                        <td>
                                            @if ($orderDetail->order_detail_status_id == \App\Models\OrderDetailStatus::ORDER_DETAIL_STATUS['unpaid'])
                                                <div class="d-flex gap-3">
                                                    <button class="btn btn-success" data-bs-toggle="modal"
                                                        data-bs-target="#changeOrderDetailStatusModalPaid-{{$orderDetail->id}}" >
                                                        Set to Paid
                                                    </button>
                                                    <button class="btn btn-danger"  data-bs-toggle="modal"
                                                        data-bs-target="#changeOrderDetailStatusModalCancel-{{$orderDetail->id}}">
                                                        Set to Cancel
                                                    </button>
                                                </div>
                                                {{-- Modal Set to paid --}}
                                                <div class="modal fade" id="changeOrderDetailStatusModalPaid-{{$orderDetail->id}}" tabindex="-1"
                                                    aria-labelledby="changeOrderDetailStatusModalPaid-{{$orderDetail->id}}-Label"
                                                    >
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="cancelOrderModalLabel">Set to Paid</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                    aria-label="Close"></button>
                                                            </div>
                                                            <form method="POST"
                                                                action="{{ route('admin.dashboard.set-order-detail-paid', ['id' => $orderDetail->id]) }}">
                                                                @csrf
                                                                @method('POST')
                                                                <div class="modal-body">
                                                                    <p>Are You Sure to set {{$orderDetail->booth->name ?? ''}} to 'Paid'??</p>
                                                                    <p class="fw-bold">Retype this</p>
                                                                    <p>{{ $orderDetail->order->order_number }}</p>
                                                                    <input class="mt-3 form-control" type="text" name="orderNumber"
                                                                        placeholder="Retype Order Number" required>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-bs-dismiss="modal">Close</button>
                                                                    <button type="submit" class="btn btn-success">Set to `Paid`</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- End of Modal Set to paid --}}
                                                {{-- Modal Set to cancel --}}
                                                <div class="modal fade" id="changeOrderDetailStatusModalCancel-{{$orderDetail->id}}" tabindex="-1"
                                                    aria-labelledby="changeOrderDetailStatusModalCancel-{{$orderDetail->id}}-Label"
                                                    >
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="cancelOrderModalLabel">Set to Cancel</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                    aria-label="Close"></button>
                                                            </div>
                                                            <form method="POST"
                                                                action="{{ route('admin.dashboard.set-order-detail-cancel', ['id' => $orderDetail->id]) }}">
                                                                @csrf
                                                                @method('DELETE')
                                                                <div class="modal-body">
                                                                    <p>Are You Sure to set {{$orderDetail->booth->name ?? ''}} to 'Cancel'??</p>
                                                                    <p class="fw-bold">Retype this</p>
                                                                    <p>{{ $order->order_number }}</p>
                                                                    <input class="mt-3 form-control" type="text" name="orderNumber"
                                                                        placeholder="Retype Order Number" required>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-bs-dismiss="modal">Close</button>
                                                                    <button type="submit" class="btn btn-danger">Set to `Cancel`</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            {{ date("d-m-Y \a\t H:i:s", strtotime($orderDetail->updated_at)) }}
                                        </td>
                                    </tr>
                                @endforeach
                        @endforeach
            @endforeach
        </tbody>
    </table>
</div>