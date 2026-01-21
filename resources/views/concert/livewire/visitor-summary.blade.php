<div class="mb-3" wire:poll.5s>
    <div class="d-flex flex-wrap gap-3 justify-content-center text-light">
        @if (false)
            <div class="card-custom text-center p-3" style="min-width: 250px;">
                <h6 class="fw-bold text-gold fs-4">Qualified Visitors</h6>
                <p class="text-muted small">Sudah menyelesaikan semua misi (Status: Clear)</p>
                <hr style="height: 3px; color: #ae8c53; ">
                <div class="mt-2">
                    <h2 class="display-4 fw-bold text-success">{{ $concertStats['qualified'] }}</h2>
                </div>
            </div>
        @endif

        <div class="card-custom text-center p-3" style="min-width: 250px; border: 2px solid #ae8c53;">
            <h6 class="fw-bold text-gold fs-4">Current Attendance</h6>
            <p class="text-muted small">Sudah scan di Gate Konser</p>
            <hr style="height: 3px; color: #ae8c53; ">
            <div class="mt-2">
                <h2 class="display-4 fw-bold text-info">{{ $concertStats['scanned'] }}</h2>
            </div>
        </div>

        <div class="card-custom text-center p-3" style="min-width: 250px;">
            <h6 class="fw-bold text-gold fs-4">Yet to Enter</h6>
            <p class="text-muted small">Belum scan di Gate Konser</p>
            <hr style="height: 3px; color: #ae8c53; ">
            <div class="mt-2">
                <h2 class="display-4 fw-bold text-warning">{{ $concertStats['waiting'] }}</h2>
            </div>
        </div>

    </div>
</div>