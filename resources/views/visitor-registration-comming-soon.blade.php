@extends('layouts.app')

@section('title')
Visitor Registration - Coming Soon
@endsection

@section('content')

<div class="error-wrapper mt-120" style="margin-bottom: 100px">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="error-content text-center">
                    <div class="error-illustration">
                        <img src={{asset('images/icons/coming-soon.png')}} alt="" class="img-fluid" style="max-height: 300px">
                    </div>
                    <h4>Visitor registration will open soon</h4>

                    <div class="error-back-btn">
                        <a href={{route('home')}} class="primary-btn-fill">GO TO HOME</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
