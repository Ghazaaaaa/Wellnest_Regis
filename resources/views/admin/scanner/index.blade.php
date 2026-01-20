@extends('layouts.app')
@section('title')
  Admin Scanner Page -Wellnest Festival 2026
@endsection


@section('styles')
  <link href={{asset('css/admin/scanner.css')}} rel="stylesheet" />
@endsection


@section('content')
  <!-- ===============  FAQ wrapper start =============== -->
  <div class="bg-container">
    <div class="main-container container d-flex flex-wrap" style="margin-top: 170px; padding:20px; justify-content: center;">
    <div class="scanner-container">
      @livewire('admin.scanner')
    </div>
    <div class="visitor-container">

    </div>
  @livewireScripts
    </div>
  </div>
@endsection

@section('scripts')
  <script src="{{ asset('js/html5-qrcode.min.js') }}"></script>
@endsection
