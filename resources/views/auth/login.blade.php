@extends('layout.auth-layout')

@section('title')
    Login
@endsection

@section('login-section')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-6 form-contentbox">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <form class="app-form rounded-control row g-3">
                        <div class="col-12">
                            <div class="mb-5 text-center">
                                <h2 class="text-primary-dark fw-semibold text-uppercase">Schedule Management System</h2>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <a class="btn btn-outline-primary w-100 b-r-22" href="{{ route('login') }}" role="button">Sign In</a>
                            </div>
                            <div class="mb-3">
                                <a class="btn btn-outline-primary w-100 b-r-22" href="{{ route('forgot_password') }}" role="button">Forgot Password</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection