@extends('layouts.app')
@section('title')
  Admin - Customer Page
@endsection


@section('styles')
  <link href={{asset('css/admin/visitor.css')}} rel="stylesheet" />
@endsection


@section('content')
  <!-- ===============  FAQ wrapper start =============== -->
  <div class="bg-container">
    <div class="main-container container d-flex flex-column" style="margin-top: 150px; padding:20px;">
    <h1>All Visitor</h1>
    </p>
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
    @livewire('admin.visitor')
    @livewireScripts
    </div>
  </div>
@endsection


@section('scripts')
<script src="https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js"></script>
@endsection