<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>
    @if ($is_team)
      Incoming Order from {{$user->name}}
    @else
    Checkout Success!  
    @endif
  </title>
</head>
<body style="font-family: 'Arial', sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; color: #333;">

  <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; background-color: #fff; margin: auto; border-radius: 10px; padding: 30px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
    <tr>
      <td style="text-align: center;">
        @if ($is_team)
        <h2>Incoming Order</h2>
          <p>Exhibitor Name : {{$user->name}}</p>
          <p>Exhibitor Email : {{$user->email}}</p>
          <p>Exhibitor Phone : {{$user->customer->countryPhoneCode()->phone_code}}{{$user->customer->phone}}</p>
        @else
        <h2 style="margin-bottom: 0;">Order Success</h2>
        <p style="color: #666;">Thank you for your order</p>
        @endif
      </td>
    </tr>
    <tr>
      <td>
        <p style="font-size: 14px; color: #555; margin-top: 30px;">
          <strong>Order Number:</strong> {{ $order->order_number }} <br>
          <strong>Order Date:</strong> {{ date("d-m-Y \a\\t H:i:s", strtotime($order->created_at)) }}
        </p>
        <hr style="border: 0; border-top: 1px solid #ddd; margin: 20px 0;">
      </td>
    </tr>

    @foreach ($order->orderDetails as $orderDetail)
    <tr>
      <td>
        <h3 style="margin-bottom: 5px;">Booth : {{ ucfirst($orderDetail->booth->name ?? '')  }}</h3>
        <p style="margin: 0; font-size: 14px;">
          <strong>Booth Type:</strong> {{ $orderDetail->subproduct->name }} <br>
          <em style="color: #666;">{{ $orderDetail->booth->category->description ?? 'No description provided.' }}</em>
        </p>
        <p style="font-size: 14px; margin-top: 10px;">
          <strong>Notes:</strong> {{ $orderDetail->notes ?? '-' }}
        </p>
        <table width="100%" style="margin-top: 15px;">
          <tr>
            <td style="font-weight: bold; font-size: 14px;">Price:</td>
            <td style="text-align: right; font-size: 14px;">Rp. {{ number_format($orderDetail->subproduct->price, 0, ',', '.') }}</td>
          </tr>
          <tr>
            <td style="font-weight: bold; font-size: 14px;">Status:</td>
            <td style="text-align: right; font-weight: bold;">{{ucfirst(array_search( $orderDetail->order_detail_status_id, \App\Models\OrderDetailStatus::ORDER_DETAIL_STATUS,))}} </td>
          </tr>
        </table>
        <hr style="border: 0; border-top: 1px solid #ddd; margin: 20px 0;">
      </td>
    </tr>
    @endforeach

    <tr>
      <td>
        <table width="100%">
          <tr>
            <td style="font-weight: bold; font-size: 16px;">Total:</td>
            <td style="text-align: right; font-size: 16px;">Rp. {{ number_format($order->total_price, 0, ',', '.') }}</td>
          </tr>
        </table>
        @if (!$is_team)
        <p style="margin-top: 30px; font-size: 14px; line-height: 1.6;">
          <strong style="color: #333;">Your order is being processed.</strong> Our representative team will contact you via the registered <strong>phone number</strong>.
        </p>
        @endif
      </td>
    </tr>
  </table>

</body>
</html>
