@extends('layout.auth-layout')

@section('title')
    Login
@endsection
@section('login-section')
    <div class="row sign-in-content-bg">
        <div class="col-lg-6 image-contentbox d-none d-lg-block">
            <div class="signup-bg-img">
                <img alt="" class="img-fluid" src="../assets/images/06.jpg">
            </div>
            {{-- <div class="form-container "> --}}
                {{-- <div class="signup-content mt-4">
                    <span>
                        <img alt="" class="img-fluid " src="../assets/images/logo/1.png">
                    </span>
                </div> --}}

            {{-- </div> --}}

        </div>
        <div class="col-lg-6 form-contentbox">
            <div class="form-container">
                <form class="app-form rounded-control">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-5 text-center text-lg-start">
                                <h2 class="text-primary-dark f-w-600 text-uppercase">Schedule management system</h2>
                                {{-- <p>Sign in with your data that you enterd during your registration</p> --}}
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mb-3">
                                <a class="btn btn-light-primary w-100" href="{{route('login')}}" role="button">Sign
                                    In</a>
                            </div>
                            <div class="mb-3">
                                <a class="btn btn-light-primary w-100" href="{{route( 'forgot_password')}}" role="button">Forgot
                                    Password</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection