@extends('layouts.app')
@section('title')
  Admin - Booths Page
@endsection


@section('styles')
  <link href={{asset('css/admin/booth.css')}} rel="stylesheet" />
@endsection


@section('content')
  <!-- ===============  FAQ wrapper start =============== -->
  <div class="bg-container">
    @livewire('admin.booth')
    @livewireScripts
  </div>
@endsection