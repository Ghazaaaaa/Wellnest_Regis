<div class="mb-3" wire:poll.5s>
    <div class="d-flex flex-wrap gap-3 justify-content-center text-light">
        
        {{-- Loop melalui data boothStats yang dikirim dari controller --}}
        @forelse($boothStats as $booth)
            <div class="card-custom text-center p-3" style="min-width: 250px; border: 2px solid #ae8c53;">
                {{-- Nama Aktivitas diambil dari array --}}
                <h6 class="fw-bold text-gold fs-4">{{ $booth['activity_name'] }}</h6>
                
                <p class="text-muted small">Total Visitor (Checked-in)</p>
                <hr style="height: 3px; color: #ae8c53;">
                
                <div class="mt-2">
                    {{-- Total Visitor diambil dari array --}}
                    <h2 class="display-4 fw-bold text-info">{{ $booth['total_visitor'] }}</h2>
                </div>
            </div>
        @empty
            {{-- Tampilan jika belum ada data sama sekali --}}
            <div class="text-center p-5">
                <p class="text-muted">Belum ada data aktivitas tersedia.</p>
            </div>
        @endforelse

    </div>

    {{-- Opsional: Menampilkan Total Semua Scan di bawahnya --}}
    @if($totalAllScans > 0)
        <div class="text-center mt-4">
            <h5 class="text-gold">Total Keseluruhan Scan: {{ $totalAllScans }}</h5>
        </div>
    @endif
</div>