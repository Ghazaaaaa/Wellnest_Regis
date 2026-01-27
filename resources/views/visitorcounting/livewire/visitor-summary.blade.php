<div class="mb-3" wire:poll.5s>
    <div class="d-flex flex-wrap gap-3 justify-content-center text-light">

        @forelse($boothStats as $booth)
            <div class="my-2 card-custom col-2 text-center p-3 d-flex flex-column">
                <h6 class="fw-bold text-white fs-4 card-title-fixed">
                    {{ $booth['activity_name'] }}
                </h6>
                <hr class="card-divider">
                <div class="d-flex  justify-content-center">
                    {{-- <div class="m-auto">
                        <p class="text-white fw-semibold small text-wrap">Checked-in <br> Visitors</p>
                        <h3 class="fw-bold text-light">
                            {{ $booth['total_visitor'] }}
                        </h3>
                    </div> --}}
                    {{-- <div class="m-auto">
                        <p class="text-white fw-semibold small text-wrap">Not Checked-<br> in Yet</p>
                        <h3 class="fw-bold text-light">
                            {{ $booth['total_not_scanned'] }}
                        </h3>
                    </div> --}}
                    <div class="m-auto">
                        <p class="fs-5 text-white fw-semibold small text-wrap">Total Visitors</p>
                        <h1 class="fs-1 fw-bold text-light">
                            {{ $booth['total_not_scanned'] }}
                        </h1>
                    </div>
                </div>

            </div>
        @empty
            <div class="text-center p-5">
                <p class="text-black">Belum ada data aktivitas tersedia.</p>
            </div>
        @endforelse

    </div>

    {{-- Opsional: Menampilkan Total Semua Scan di bawahnya --}}
    @if($totalAllScans > 0)
        <div class="text-center mt-5 mb-5">
            <h5 class="text-white total-scan">Total Scans From All Booths: {{ $totalAllScans }}</h5>
        </div>
    @endif
</div>
