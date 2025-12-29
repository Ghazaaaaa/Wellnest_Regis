@extends('layouts.app')
@section('title')
  Admin - Customer Page
@endsection


@section('styles')
  <link href={{asset('css/admin/customer.css')}} rel="stylesheet" />
@endsection


@section('content')
  <!-- ===============  FAQ wrapper start =============== -->
  <div class="bg-container">
    <div class="main-container container d-flex flex-column" style="margin-top: 150px; padding:20px;">
    <h1>All Customer</h1>
    @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show mt-3 mb-3" role="alert">
      {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3 mb-3" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif
  <table class="table table-bordered">
    @php
      $number = 1
    @endphp
    <thead>
      <tr>
        <th>No</th>
        <th>Name</th>
        <th>Join at</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($customers as $customer)
          <tr>
            <td>
              {{ $number++ }}
            </td>
            <td>
              <a target="_blank" href={{ route('admin.dashboard.customer', ['id' => $customer->id]) }}>
                {{ $customer->name }}
              </a>
            </td>
            <td>
              {{ date("d-m-Y \a\t H:i:s", strtotime($customer->created_at)) }}
            </td>
          </tr>
      @endforeach
    </tbody>

</table>

    </div>
  </div>
@endsection