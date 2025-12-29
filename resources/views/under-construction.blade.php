@extends('layouts.app')

@section('title')
Under Construction
@endsection

@section('content')

<div class="error-wrapper mt-120">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="error-content text-center">
                    <div class="error-illustration">
                        <img src={{asset('images/under-construction.jpg')}} alt="" class="img-fluid" style="max-height: 300px">
                    </div>
                    <h3>Under Construction</h3>
                    <p class="mt-5">Registration will open in approximately 1–2 hours. Please check back soon.</p>
                    <div class="error-back-btn">
                        <a href={{route('home')}} class="primary-btn-fill">GO TO HOME</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
