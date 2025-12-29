<div>
    <div class="navigation-exhibitor row mt-5">
        <div>
            <div class="ed-main-wrap">
                <div class="ed-tabs-wrapper">
                    <div class="tabs-pill">
                        <ul class="nav nav-pills justify-content-center" id="pills-tab2" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button wire:click="changePage('profile')" class="nav-link {{ $page === 'profile' ? 'active' : '' }}"  class="nav-link active" id="pills-details-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-details" type="button" role="tab"
                                    aria-controls="pills-details" aria-selected="true"> <i
                                        class="bi bi bi-person-circle"></i> <span>Profile</span></button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button wire:click="changePage('booth')" class="nav-link {{ $page === 'booth' ? 'active' : '' }}" class="nav-link" id="pills-schedule-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-schedule" type="button" role="tab"
                                    aria-controls="pills-schedule" aria-selected="false"><i class="bi bi-calendar3"></i>
                                    <span>Booth</span></button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button wire:click="changePage('order')" class="nav-link {{ $page === 'order' ? 'active' : '' }}" class="nav-link" id="pills-gallary-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-gallary" type="button" role="tab"
                                    aria-controls="pills-gallary" aria-selected="false"><i class="bi bi-credit-card-fill"></i>
                                    <span>My Order</span></button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-4">
        @if ($page === 'profile')
            @livewire('exhibitor.profile')
        @elseif ($page === 'booth')
            @livewire('exhibitor.booth')
        @elseif ($page === 'order')
            @livewire('exhibitor.order-navigation')
        @endif
    </div>
    <script>
        window.addEventListener('update-url', event => {
            history.pushState(null, '', event.detail.url);
        });
    </script>
</div>