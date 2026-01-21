<div class="mb-3" wire:poll.5s>
    <div class="d-flex flex-wrap gap-5 justify-content-center text-light">
        @if (false)
            <div class="card-report text-center p-3" style="min-width: 250px;">
                <h6 class="fw-bold text-gold fs-4">Qualified Visitors</h6>
                <p class="text-muted small">Already finished all activities (Status: Clear)</p>
                <hr style="height: 3px; color: #ffffff; ">
                <div class="mt-2">
                    <h2 class="display-4 fw-bold text-success">{{ $concertStats['qualified'] }}</h2>
                </div>
            </div>
        @endif

        <div class="card-report text-center p-3" style="min-width: 250px;">
            <h6 class="fw-bold text-gold fs-4">Current Attendance</h6>
            <p class="text-white small mt-2">Already scanned QR at concert entrance.</p>
            <hr style="height: 3px; color: #ffffff; ">
            <div class="mt-2">
                <h2 class="display-4 fw-bold text-light">{{ $concertStats['scanned'] }}</h2>
            </div>
        </div>

        <div class="card-report text-center p-3" style="min-width: 250px;">
            <h6 class="fw-bold text-gold fs-4">Yet to <br> Enter</h6>
            <p class="text-white small mt-2">Haven't scanned QR at concert entrance.</p>
            <hr style="height: 3px; color: #ffffff; ">
            <div class="mt-2">
                <h2 class="display-4 fw-bold text-light">{{ $concertStats['waiting'] }}</h2>
            </div>
        </div>

    </div>
</div>
