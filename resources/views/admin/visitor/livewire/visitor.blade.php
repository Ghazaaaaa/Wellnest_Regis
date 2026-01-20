<div>
    <p>
        Email Sent : {{$totalMailSend}}
    </p>
    <button id="sheetjsexport" class="btn btn-info" style="font-weight: normal; color: white; background-color: #2BB0AE;"><b>Export as XLSX</b></button>
    <p class="mt-2 mb-2">
        @if ($successMessage !=null)
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ $successMessage }}
                <button type="button" wire:click="dismissSuccessMessage" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </p>

    <div class="row mb-3">
        <div class="col-md-4">
            <input type="text" wire:model.debounce.500ms="filterName" class="form-control" placeholder="Filter by name">
        </div>
        <div class="col-md-3">
            <select wire:model="filterEmailSent" class="form-control">
                <option value="all">All</option>
                <option value="sent">Email Sent</option>
                <option value="not_sent">Email Not Sent</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-secondary" wire:click="clearFilters">Clear</button>
        </div>
    </div>

    <!-- Mobile View (Hidden on desktop) -->
    <div class="d-block d-md-none">
        @foreach ($visitors as $visitor)
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">{{ $loop->iteration + (($visitors->currentPage() - 1) * $visitors->perPage()) }}. {{ $visitor->name }}</h6>
                    <p class="card-text">
                        <small class="text-muted">Phone:</small> ({{ $visitor->country_code }}) {{ $visitor->phone }}<br>
                        {{-- <small class="text-muted">Institution:</small> {{ $visitor->institution }}<br> --}}
                        <small class="text-muted">Email:</small> {{ $visitor->email }}
                    </p>

                    {{-- @php
                        $visitorProducts = \App\Models\VisitorProduct::VISITOR_PRODUCT;
                    @endphp

                    @foreach ($visitorProducts as $label => $productId)
                        @php
                            $matchedQr = $visitor->visitorVisitorQrs->first(function ($qr) use ($productId) {
                                return optional($qr->visitorOrderDetail)->visitor_product_id === $productId;
                            });
                        @endphp
                        <div class="mb-2">
                            <strong>{{ $label }}:</strong><br>
                            @if ($matchedQr)
                                <small class="text-muted">Email Sent at:</small> {{ $matchedQr->email_sent_at ?? "-" }}<br>
                                @if ($matchedQr->is_email_sending)
                                    <span class="badge bg-info">Send Email In Process</span><br>
                                @endif

                                @if ($matchedQr->is_email_sending)
                                    <button class="btn btn-sm btn-secondary" disabled>Sending...</button>
                                @else
                                    @if ($matchedQr->email_sent_at)
                                        <button class="btn btn-sm btn-warning" wire:click="resendMail({{$matchedQr}})">
                                            Resend (Sent)
                                        </button>
                                    @else
                                        <button class="btn btn-sm btn-primary" wire:click="resendMail({{$matchedQr}})">
                                            Resend Email
                                        </button>
                                    @endif
                                @endif
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </div>
                    @endforeach --}}
                </div>
            </div>
        @endforeach
    </div>

    <!-- Desktop View (Hidden on mobile) -->
    <div class="table-responsive d-none d-md-block">
        <table class="table table-bordered" id="TableToExport" wire:poll.5s>
            @php $number = 1 + (($visitors->currentPage() - 1) * $visitors->perPage()); @endphp

            <thead>
                <tr>
                    <th rowspan="1">No.</th>
                    <th rowspan="1">Name</th>
                    <th rowspan="1">Phone</th>
                    {{-- <th rowspan="1">Institution</th> --}}
                    <th rowspan="1">Email</th>
                    {{-- <th colspan="3">Register</th> --}}
                </tr>
                {{-- <tr>
                    @php
                        $visitorProducts = \App\Models\VisitorProduct::VISITOR_PRODUCT;
                    @endphp
                    @foreach (array_keys($visitorProducts) as $visitorProduct)
                        <th>{{ $visitorProduct }}</th>
                    @endforeach
                </tr> --}}
            </thead>

            <tbody>
                @foreach ($visitors as $visitor)
                    <tr>
                        <td>{{ $number++ }}</td>
                        <td>{{ $visitor->name }}</td>
                        <td>({{ $visitor->country_code }}) {{ $visitor->phone }}</td>
                        {{-- <td>{{ $visitor->institution }}</td> --}}
                        <td>{{ $visitor->email }}</td>

                        {{-- @foreach ($visitorProducts as $label => $productId)
                            @php
                                $matchedQr = $visitor->visitorVisitorQrs->first(function ($qr) use ($productId) {
                                    return optional($qr->visitorOrderDetail)->visitor_product_id === $productId;
                                });
                            @endphp
                            <td>
                                @if ($matchedQr)
                                    <div class="col">
                                        <p>Email Sent at : {{ $matchedQr->email_sent_at ?? "-" }}</p>
                                        @if ($matchedQr->is_email_sending)
                                            <p class="text-info">Send Email In Process</p>
                                        @endif

                                        @if ($matchedQr->is_email_sending)
                                            <button class="btn btn-secondary" disabled>Sending...</button>
                                        @else
                                            @if ($matchedQr->email_sent_at)
                                                <button class="btn btn-warning" wire:click="resendMail({{$matchedQr}})">
                                                    Resend (Sent)
                                                </button>
                                            @else
                                                <button class="btn btn-primary" wire:click="resendMail({{$matchedQr}})">
                                                    Resend Email
                                                </button>
                                            @endif
                                        @endif
                                    </div>
                                @else
                                    -
                                @endif
                            </td>
                        @endforeach
                    </tr> --}}
                @endforeach
            </tbody>
        </table>
    </div>

<!-- Pagination -->
<div class="mt-3">
    @if ($visitors->hasPages())
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                {{-- First Page Link --}}
                @if ($visitors->currentPage() > 4)
                    <li class="page-item">
                        <button type="button" wire:click="gotoPage(1)" class="page-link" aria-label="First">
                            <span aria-hidden="true">&laquo;&laquo;</span>
                        </button>
                    </li>
                @endif

                {{-- Previous Page Link --}}
                <li class="page-item {{ $visitors->onFirstPage() ? 'disabled' : '' }}">
                    <button type="button" wire:click="previousPage"
                            class="page-link"
                            aria-label="Previous"
                            {{ $visitors->onFirstPage() ? 'disabled' : '' }}>
                        <span aria-hidden="true">&laquo;</span>
                    </button>
                </li>

                {{-- Page Numbers --}}
                @php
                    $currentPage = $visitors->currentPage();
                    $lastPage = $visitors->lastPage();
                    $start = max($currentPage - 3, 1);
                    $end = min($currentPage + 3, $lastPage);

                    // Adjust start if we're near the end
                    if ($end - $start < 6 && $start > 1) {
                        $start = max($end - 6, 1);
                    }
                @endphp

                @for ($page = $start; $page <= $end; $page++)
                    <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                        <button type="button" wire:click="gotoPage({{ $page }})" class="page-link">
                            {{ $page }}
                        </button>
                    </li>
                @endfor

                {{-- Next Page Link --}}
                <li class="page-item {{ $visitors->hasMorePages() ? '' : 'disabled' }}">
                    <button type="button" wire:click="nextPage"
                            class="page-link"
                            aria-label="Next"
                            {{ $visitors->hasMorePages() ? '' : 'disabled' }}>
                        <span aria-hidden="true">&raquo;</span>
                    </button>
                </li>

                {{-- Last Page Link --}}
                @if ($visitors->currentPage() < $lastPage - 3)
                    <li class="page-item">
                        <button type="button" wire:click="gotoPage({{ $lastPage }})" class="page-link" aria-label="Last">
                            <span aria-hidden="true">&raquo;&raquo;</span>
                        </button>
                    </li>
                @endif
            </ul>

            {{-- Page Info --}}
            <div class="text-center text-muted small mt-2">
                Showing {{ ($visitors->currentPage() - 1) * $visitors->perPage() + 1 }}
                to {{ min($visitors->currentPage() * $visitors->perPage(), $visitors->total()) }}
                of {{ $visitors->total() }} entries
            </div>
        </nav>
    @endif
</div>
<style>
    .page-link, .page-link:hover{
        color:#2BB0AE;
    }
    .page-item.active .page-link{
        border: 1px solid #2BB0AE;
        background-color: #2BB0AE;
    }
</style>

<script>
document.getElementById("sheetjsexport").addEventListener('click', function() {
    // For mobile view, we need to create a temporary table for export
    if (window.innerWidth < 768) {
        // Create a new table from the data for export
        var table = document.createElement('table');
        table.className = 'table';

        // Create header from desktop view structure
        var thead = document.createElement('thead');
        var headerRow1 = document.createElement('tr');
        var headerRow2 = document.createElement('tr');

        // Add headers
        ['NO', 'Name', 'Phone', 'Email', ...Object.keys(@json(\App\Models\VisitorProduct::VISITOR_PRODUCT))].forEach((header, index) => {
            if (index < 5) {
                var th = document.createElement('th');
                th.rowSpan = 2;
                th.textContent = header;
                headerRow1.appendChild(th);
            } else {
                var th = document.createElement('th');
                th.textContent = header;
                headerRow2.appendChild(th);
            }
        });

        thead.appendChild(headerRow1);
        thead.appendChild(headerRow2);
        table.appendChild(thead);

        // Create body
        var tbody = document.createElement('tbody');
        @php $exportNumber = 1; @endphp
        @foreach ($visitors as $visitor)
            var row = document.createElement('tr');

            // Add basic info cells
            [{{ $exportNumber++ }}, '{{ addslashes($visitor->name) }}', '({{ $visitor->country_code }}) {{ $visitor->phone }}',
            // '{{ addslashes($visitor->institution) }}'
            , '{{ $visitor->email }}'].forEach(text => {
                var td = document.createElement('td');
                td.textContent = text;
                row.appendChild(td);
            });

            // Add visitor product cells
            @foreach (\App\Models\VisitorProduct::VISITOR_PRODUCT as $label => $productId)
                @php
                    $matchedQr = $visitor->visitorVisitorQrs->first(function ($qr) use ($productId) {
                        return optional($qr->visitorOrderDetail)->visitor_product_id === $productId;
                    });
                @endphp
                var td = document.createElement('td');
                td.textContent = '{{ $matchedQr ? ($matchedQr->email_sent_at ?? "-") : "-" }}';
                row.appendChild(td);
            @endforeach

            tbody.appendChild(row);
        @endforeach
        table.appendChild(tbody);

        // Export the created table
        var wb = XLSX.utils.table_to_book(table);
        XLSX.writeFile(wb, "Visitors.xlsx");
    } else {
        // Use existing desktop table for export
        var wb = XLSX.utils.table_to_book(document.getElementById("TableToExport"));
        XLSX.writeFile(wb, "Visitors.xlsx");
    }
});
</script>
</div>
