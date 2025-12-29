<div class="mb-3" wire:poll.5s>
    <div class="d-flex flex-wrap gap-3 justify-content-center text-light">
        @foreach ($visitorSummary['per_product'] as $index => $product)
            <div class="card-custom text-center p-3">
                <h6 class="fw-bold text-gold fs-4">Day {{ $index + 1 }}</h6>
                <hr style="height: 3px; color: #ae8c53; ">
                <div class="text-start mt-2">
                    <p class="d-flex justify-content-between text-gold">
                        <span>Registered Online :</span>
                        <span>{{ $product['registered_online'] }}</span>
                    </p>
                    <p class="d-flex justify-content-between text-gold">
                        <span>Registered OTS :</span>
                        <span>{{ $product['registered_ots'] }}</span>
                    </p>
                    <p class="d-flex justify-content-between text-gold">
                        <span>Total Registered :</span>
                        <span>{{ $product['registered'] }}</span>
                    </p>
                    <hr>
                    <p class="d-flex justify-content-between text-gold">
                        <span>Check In :</span>
                        <span>{{ $product['scanned'] }}</span>
                    </p>
                    <p class="d-flex justify-content-between text-gold">
                        <span>Not Check In :</span>
                        <span>{{ $product['not_scanned'] }}</span>
                    </p>
                </div>
            </div>
        @endforeach

        <div class="card-custom text-center p-3">
            <h6 class="fw-bold text-gold fs-4">Total</h6>
                            <hr style="height: 3px; color: #ae8c53; ">
            <div class="text-start mt-2">
                <p class="d-flex justify-content-between text-gold">
                    <span>Registered Online :</span>
                    <span>{{ $visitorSummary['total']['registered_online'] }}</span>
                </p>
                <p class="d-flex justify-content-between text-gold">
                    <span>Registered OTS :</span>
                    <span>{{ $visitorSummary['total']['registered_ots'] }}</span>
                </p>
                <p class="d-flex justify-content-between text-gold">
                    <span>Total Registered :</span>
                    <span>{{ $visitorSummary['total']['registered'] }}</span>
                </p>
                <hr>
                <p class="d-flex justify-content-between text-gold">
                    <span>Check In :</span>
                    <span>{{ $visitorSummary['total']['scanned'] }}</span>
                </p>
                <p class="d-flex justify-content-between text-gold">
                    <span>Not Check In :</span>
                    <span>{{ $visitorSummary['total']['not_scanned'] }}</span>
                </p>
            </div>
        </div>
    </div>
</div>


