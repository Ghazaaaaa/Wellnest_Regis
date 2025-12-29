@extends('layouts.app')
@section('title')
  Admin - Order Page
@endsection

@section('styles')
  <link href={{ asset('css/admin/order.css') }} rel="stylesheet" />
@endsection

@section('content')
  <!-- ===============  FAQ wrapper start =============== -->
  <div class="bg-container">
    <div class="main-container container d-flex flex-column" style="margin-top: 150px; padding:20px;">
      <h1>Order</h1>
      @php
          $role = auth()->user()->getRoleNames()->first();
      @endphp
      <h5>Role : {{$role}}</h5>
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
      @livewire('admin.order')
      @livewireScripts
    </div>
  </div>
@endsection
