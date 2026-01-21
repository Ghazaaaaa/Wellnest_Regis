<div>
    <div class="mb-3">
        <div wire:poll.5s>
          <table class="mt-3">
            <thead class="table-light" >
                <tr>
                    <th>Category</th>
                    <th>Book Data</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($boothSummary as $category => $data)
                    <tr>
                        <td>{{ ucfirst(str_replace('-', ' ', $category)) }}</td>
                        {{-- <td>{{ $data['booked'] }} / {{ $data['total'] }}</td> --}}
                        <td>
                            <p class="fw-bold">Total : <span>{{$data['total']}}</span></p>
                            <p>Booked Paid : <span>{{$data['booked_paid']}}</span></p>
                            <p>Booked Unpaid : <span>{{$data['booked_unpaid']}}</span></p>
                            <p>Available : <span>{{$data['available']}}</span></p>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
      </div>
</div>
