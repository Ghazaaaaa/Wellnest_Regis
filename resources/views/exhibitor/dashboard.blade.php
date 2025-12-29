@extends('layouts.app')
@section('title')
  Exhibitor - Indonesia International Halal Festival
@endsection


@section('styles')
  <link href={{asset('css/exhibitor/dashboard.css')}} rel="stylesheet" />
  <link rel="stylesheet" href={{asset('css/exhibitor/booth-component.css')}}>
  <link rel="stylesheet" href={{asset('css/style.css')}}>
  <link rel="stylesheet" href={{asset('css/exhibitor/booth.css')}}>
  <link rel="stylesheet" href={{asset('css/exhibitor/order-navigation.css')}}>
  <link rel="stylesheet" href={{asset('css/exhibitor/order.css')}}>
  <link rel="stylesheet" href={{asset('css/exhibitor/profile.css')}}>


  @section('content')
  <div class="bg-container">
    <div class="main-container container d-flex flex-column justify-content-center align-items-center mt-110">
      @livewire('exhibitor.exhibitor-navigation', ['page' => request()->route('page')], key('nav'))
      @livewireScripts
      <script>
          window.addEventListener('update-url', event => {
              history.pushState(null, '', event.detail.url);
          });
    </script>
    </div>
  </div>
@endsection


@section('scripts')
<script src={{asset('js/exhibitor/booth.js')}} ></script>
@endsection