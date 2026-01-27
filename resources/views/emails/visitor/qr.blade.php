<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>QR Code - Wellnest Festival Event Registration</title>
</head>
<body style="font-family: Arial, sans-serif; text-align: center; padding: 20px;">
    <div>
        <h2 style="margin-block:0px">Thank you for registering as a participant.</h2>
        {{-- @if(isset($qrCid)) --}}
            <p>
                <img src="{{ route('email.qr', ['id' => $visitorVisitorQr->id]) }}" alt="QR Code Embed" style="width:300px">
            </p>
        {{-- @endif --}}
        <!-- Download Button -->
        {{-- <a href={{ route('visitor.getVisitorQr', ['registrationNumber'=>
            $visitorVisitorQr->visitorOrder->registration_number, 'visitorOrderDetailId' =>
            $visitorVisitorQr->visitor_order_detail_id, 'download' => 1]) }} style="
            display: inline-block;
            background-color: #ffffff;
            color: #007bff;
            padding: 10px 20px;
            text-decoration: none;
            border: 1px solid #007bff;
            border-radius: 6px;
            font-weight: bold;
            margin: 10px 0;
            ">Download QR</a> --}}

        <!-- Ticket Details -->
        <h2 style="margin-block:0px">{{$visitorVisitorQr->visitorOrderDetail->visitorProduct->name}}</h2>
        <p style="font-size: 16px;">{{$visitorVisitorQr->visitorOrderDetail->visitorProduct->description}}</p>
        <p style="font-size: 18px; font-weight: bold;">{{$visitorVisitorQr->visitor->name}}</p>

        <p style="font-size: 14px; margin-top: 10px;">
            Reg. Number: <strong>{{$visitorVisitorQr->visitorOrder->registration_number}}</strong><br>
            QR Number: <strong><span style="text-transform: uppercase;">{{$visitorVisitorQr->visitorQr->unique_code}}</span></strong>
        </p>

        <p style="font-size: 14px; margin-top: 10px;">The QR code can be used to participate in the following activities:</p>
        <ul class="mx-auto mb-3 text-start" style="text-wrap: wrap; list-style-type: none;">
            {{-- <li>1. COLOR ANALYSIS BOOTH</li>
            <li>2. WELLNESS MASSAGE</li>
            <li>3. PHOTO BOOTH</li>
            <li>4. FREE MEDICAL CHECK-UP</li>
            <li>5. PHYSIOTHERAPY</li>
            <li>6. CONCERT</li> --}}
            {{-- <li>7. DOORPRIZE</li> --}}
            @foreach(\App\Models\Activity::all() as $activity)
                <li value="{{ $activity->id }}">{{ $activity->name }}</li>
            @endforeach
        </ul>

        {{-- Auto-login Link --}}
        {{-- <p style="font-size: 18px; margin-top: 10px;">
            You can login via
            <a href="{{ $loginLink }}" style="color: #007bff; text-decoration: none; font-weight: bold;">this link</a>.
        </p> --}}
        <p style="margin-bottom: 10px">📍{!! str_replace('\n', '<br>',$visitorVisitorQr->visitorOrderDetail->visitorProduct->location)  !!}</p>
        <p style="margin-top: 10px">🕒 Open Gate :
            {{ \Carbon\Carbon::createFromFormat('H:i:s', $visitorVisitorQr->visitorOrderDetail->visitorProduct->open_gate_time)->format('h:i A') }}
            (WIB – Western Indonesian Time)</p>
        <p style="margin-top: 0px">Contact Us : wellnestfestival@cnn.id</p>

    </div>
</body>

</html>
