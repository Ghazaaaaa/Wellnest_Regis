@extends('layouts.app')
@section('title')
  Speaker- Halal Expo Indonesia
@endsection


@section('styles')

@endsection


@section('content')
  <!-- ===============  FAQ wrapper start =============== -->
  <div class="form-container">
  <x-auth-session-status class="mb-4" :status="session('status')" />
    <div >
        <section class="bg mt-110">
            <div class="container d-flex flex-column justify-content-center align-items-center">
                Ini halaman Speaker
            </div>
        </section>
    </div>
</div>


@endsection