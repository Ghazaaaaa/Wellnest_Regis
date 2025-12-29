<div>
    <p>
        Email Sent : {{$totalMailSend}}
    </p>
    <button id="sheetjsexport" class="btn btn-info"><b>Export as XLSX</b></button>
    <p class="mt-2 mb-2">
        {{-- <button class="btn btn-warning" wire:click="resendAllMail"
            onclick="return confirm('Yakin ingin mengirim ulang semua email yang gagal?')">RESEND ALL FAILED
            MAIL</button> --}}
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

    <table class="table table-bordered" id="TableToExport" wire:poll.5s>
        @php $number = 1; @endphp

        <thead>
            <tr>
                <th rowspan="2">NO</th>
                <th rowspan="2">Name</th>
                <th rowspan="2">Phone</th>
                <th rowspan="2">Instituiton</th>
                <th rowspan="2">Email</th>
                <th colspan="3">Register</th>
            </tr>
            <tr>
                @php
                    $visitorProducts = \App\Models\VisitorProduct::VISITOR_PRODUCT;
                @endphp
                @foreach (array_keys($visitorProducts) as $visitorProduct)
                    <th>{{ $visitorProduct }}</th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            @foreach ($visitors as $visitor)
                <tr>
                    <td>{{ $number++ }}</td>
                    <td>{{ $visitor->name }}</td>
                    <td>({{ $visitor->country_code }}) {{ $visitor->phone }}</td>
                    <td>{{ $visitor->institution }}</td>
                    <td>{{ $visitor->email }}</td>

                    @foreach ($visitorProducts as $label => $productId)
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

                                    {{-- Button/text difference when already sent --}}
                                    @if ($matchedQr->is_email_sending)
                                        <button class="btn btn-secondary" disabled>Sending...</button>
                                    @else
                                        @if ($matchedQr->email_sent_at)
                                            {{-- Email already sent: show different label/style but still allow resend --}}
                                            <button class="btn btn-warning" wire:click="resendMail({{$matchedQr}})">
                                                Resend (Sent)
                                            </button>
                                        @else
                                            {{-- Not sent yet --}}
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
                </tr>
            @endforeach
        </tbody>
    </table>
    <script>
    document.getElementById("sheetjsexport").addEventListener('click', function() {
      /* Create worksheet from HTML DOM TABLE */
      var wb = XLSX.utils.table_to_book(document.getElementById("TableToExport"));
      /* Export to file (start a download) */
      XLSX.writeFile(wb, "SheetJSTable.xlsx");
    });
    </script>
</div>