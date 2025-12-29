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
    <h1>Customer</h1>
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
    <tbody>
        <tr>
            <th>Name</th>
            <td>{{ $customer->name }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $customer->email }}</td>
        </tr>
        <tr>
            <th>Phone Code</th>
            <td>{{ $customer->countryPhoneCode()->phone_code ?? '-' }}</td>
        </tr>
        <tr>
            <th>Phone</th>
            <td>{{ $customer->phone ?? '-'}}</td>
        </tr>
        <tr>
            <th>Company Name</th>
            <td>{{ $customer->company_name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Company Address</th>
            <td>{{ $customer->company_address ?? '-' }}</td>
        </tr>
        <tr>
            <th>Company Business Sector</th>
            <td>{{ $customer->businessSector->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Company Country</th>
            <td>{{ $customer->country()->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Company State</th>
            <td>{{ $customer->state()->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Company City</th>
            <td>{{ $customer->city()->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Company Social Media</th>
            <td>{{ $customer->company_social_media ?? '-' }}</td>
        </tr>
        <tr>
            <th>Company Website</th>
            <td>{{ $customer->company_website ?? '-' }}</td>
        </tr>
        <tr>
            <th>Company Product Catalog</th>
            <td>
              @php
                $productCatalog = null;
                if ($customer->product_catalog != null){
                  $productCatalog = $customer->product_catalog;
                }
              @endphp
              @if ($productCatalog !=null)
              <a href="{{ route('exhibitor.exhibitor-file', ['filename' => $productCatalog, 'folder' => 'product_catalogs']) }}" target="_blank">View File</a>
              @else
                -
              @endif
            </td>
        </tr>
        <tr>
            <th>Company Business Card</th>
            <td>
              @php
                $businessCard = null;
                if ($customer->business_card != null){
                  $businessCard = $customer->business_card;
                }
              @endphp
              @if ($businessCard !=null)
              <a href="{{ route('exhibitor.exhibitor-file', ['filename' => $businessCard, 'folder' => 'business_cards']) }}" target="_blank">View File</a>
              @else
                -
              @endif
            </td>
        </tr>
    </tbody>
</table>

    </div>
  </div>
@endsection