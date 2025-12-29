<div>

  <div class="order-navigation">
    <div class="col-lg-12">
      <div class="event-category-buttons">
        <ul class="nav nav-pills mb-3" id="events-tab" role="tablist">
          <li class="nav-item" role="presentation">
            <button wire:click="setOrderPage('unpaid')" class="nav-link {{ $orderPage === 'unpaid' ? 'active' : '' }}"  id="pills-tab1" data-bs-toggle="pill"
              data-bs-target="#pills-event1" type="button" role="tab" aria-controls="pills-event1"
              aria-selected="true">Unpaid</button>
          </li>
          <li class="nav-item" role="presentation">
            <button wire:click="setOrderPage('paid')" class="nav-link {{ $orderPage === 'paid' ? 'active' : '' }}" id="pills-tab2" data-bs-toggle="pill"
              data-bs-target="#pills-event2" type="button" role="tab" aria-controls="pills-event2"
              aria-selected="false">Paid</button>
          </li>
          <li class="nav-item" role="presentation">
            <button wire:click="setOrderPage('canceled')" class="nav-link {{ $orderPage === 'canceled' ? 'active' : '' }}" id="pills-tab3" data-bs-toggle="pill"
              data-bs-target="#pills-event3" type="button" role="tab" aria-controls="pills-event3"
              aria-selected="false">Canceled</button>
          </li>
        </ul>
      </div>
    </div>

  </div>
  <div class="mt-4">
    @if ($orderPage === 'unpaid')
    @livewire('exhibitor.order-unpaid')
  @elseif ($orderPage === 'paid')
  @livewire('exhibitor.order-paid')
@elseif ($orderPage === 'canceled')
  @livewire('exhibitor.order-canceled')

@endif
  </div>
</div>