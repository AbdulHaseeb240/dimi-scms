@extends('layout.master')


@section('title', 'Petrol Price')
@section('heading', 'Petrol Price')
@section('css')
@endsection


@section('main-content')
    <main>
        <div class="container-fluid">
            <!-- Breadcrumb start -->
            @include('partials.breadcrumb')
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <!-- Breadcrumb end -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header mb-3 d-flex justify-content-between align-items-center">
                            <h5>Enter Petrol Price</h5>
                            <div class="app-form rounded-control">
                                <select class="form-select" id="month-select">
                                    <option disabled>Select Month</option>
                                    @foreach ($month_options as $key => $label)
                                        <option value="{{ $key }}" {{ $selected_month == $key ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="app-form">
                                <form method="POST" action="{{ route('petrol-price.store') }}">
                                    @csrf
                                    <input type="hidden" name="selected_month" value="{{ $selected_month }}">
                                    <div class="row" id="price-form-content">
                                        @include('petrol-price.create-petrol-price-partial')
                                    </div>
                                    @can('petrol-price-store')
                                        <div class="d-flex justify-content-center">
                                            <button class="btn btn-primary b-r-22" type="submit">Save</button>
                                        </div>
                                    @endcan
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('script')
    <script src="{{asset('js/petrol-price/create.js')}}"></script>
@endsection