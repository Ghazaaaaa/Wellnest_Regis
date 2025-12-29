<div>
    <p>
        Email Not Sent : {{$totalMailNotSend}}
    </p>
    <button id="sheetjsexport"><b>Export as XLSX</b></button>
    <p class="mt-2 mb-2">
        <button class="btn btn-warning" wire:click="resendAllMail"
            onclick="return confirm('Yakin ingin mengirim ulang semua email yang gagal?')">RESEND ALL FAILED
            MAIL</button>
        @if ($successMessage)
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ $successMessage }}
                <button type="button" wire:click="dismissSuccessMessage" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    <table class="table table-bordered" id="TableToExport" wire:poll.5s>
        @php $number = 1; @endphp

        <thead>
            <tr>
                <th rowspan="2">NO</th>
                <th rowspan="2">Name</th>
                <th rowspan="2">Phone</th>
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
                    <td>{{ $visitor->email }}</td>

                    @foreach ($visitorProducts as $label => $productId)
                        @php
                            $matchedQr = $visitor->visitorVisitorQrs->first(function ($qr) use ($productId) {
                                return optional($qr->visitorOrderDetail)->visitor_product_id === $productId;
                            });
                        @endphp
                        <td>
                            @if ($matchedQr)
                                <!-- <p class="text-muted fs-6">Register at : {{$matchedQr->created_at}}</p>
                                <p>
                                    Email sent at:
                                    @if ($matchedQr->email_sent_at)
                                        {{ $matchedQr->email_sent_at }}
                                    @else
                                        <span class="text-danger fw-bold">NOT SENT YET</span>
                                    @endif
                                </p>
                                <hr>
                                <p>Checkin at : {{$matchedQr->checkin_at ?? "-"}}</p> -->
                                {{$matchedQr->is_ots == 1 ? "OTS" : "Online" }}
                            @else
                                -
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<script>
document.getElementById("sheetjsexport").addEventListener('click', function() {
  /* Create worksheet from HTML DOM TABLE */
  var wb = XLSX.utils.table_to_book(document.getElementById("TableToExport"));
  /* Export to file (start a download) */
  XLSX.writeFile(wb, "SheetJSTable.xlsx");
});
</script>