@extends('layouts.app')

@section('title')
Event Closed
@endsection

@section('content')

<div class="error-wrapper mt-120">
    <div class="container" style="min-height: 600px">
        <div class="row">
            <div class="col-lg-12">
                <div class="error-content text-center">
                    <div class="error-illustration">
                        <img src={{asset('images/thank-you.jpg')}} alt="" class="img-fluid" style="max-height: 300px">
                    </div>
                    <h3>Event Closed</h3>
                    <p class="mt-2">This event has officially concluded. We sincerely appreciate your participation and support.</p>
                    <div class="error-back-btn">
                        <a href={{route('home')}} class="primary-btn-fill">GO TO HOME</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
