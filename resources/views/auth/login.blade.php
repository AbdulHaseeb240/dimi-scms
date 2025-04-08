@extends('layout.auth-layout')

@section('title')
Login
@endsection
@section('login-section')
<div class="col-lg-6 form-contentbox">
    <div class="form-container">
        <form class="app-form rounded-control">
            <div class="row">
                <div class="col-12">
                    <div class="mb-5 text-center text-lg-start">
                        <h2 class="text-primary-dark f-w-600">Welcome To axelit! </h2>
                        <p>Sign in with your data that you enterd during your registration</p>
                    </div>
                </div>

                <div class="col-12">
                    <div class="mb-3">
                        <a class="btn btn-light-primary w-100" href="{{url('login')}}" role="button">Sign
                            In</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection