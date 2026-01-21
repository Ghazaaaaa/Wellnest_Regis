<div class="mb-3" wire:poll.5s>
    <div class="d-flex flex-wrap gap-3 justify-content-center text-light">

        @forelse($boothStats as $booth)
            <div class="card-custom text-center p-3 d-flex flex-column">
                
                <h6 class="fw-bold text-white fs-4 card-title-fixed">
                    {{ $booth['activity_name'] }}
                </h6>

                <p class="text-white fw-semibold small">Total Visitor (Checked-in)</p>
                <hr class="card-divider">

                <div class="mt-auto">
                    <h2 class="display-4 fw-bold text-light">
                        {{ $booth['total_visitor'] }}
                    </h2>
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
            <h5 class="text-white total-scan">Total Keseluruhan Scan: {{ $totalAllScans }}</h5>
        </div>
    @endif
</div>
