@extends('layout.master')
@section('title')
    Petrol Price
@endsection

@section('main-content')
    <main>
        <div class="container-fluid">
            <!-- Breadcrumb start -->
            <div class="row m-1">
                <div class="col-12 ">
                    <h4 class="main-title">Petrol Price</h4>
                    <ul class="app-line-breadcrumbs mb-3">
                        <li class="">
                            <a class="f-s-14 f-w-500" href="#">
                                <span>
                                    <i class="ph-duotone  ph-cardholder f-s-16"></i> other pages
                                </span>
                            </a>
                        </li>
                        <li class="active">
                            <a class="f-s-14 f-w-500" href="#">Petrol Price</a>
                        </li>
                    </ul>
                </div>
            </div>
            <!-- Breadcrumb end -->

            <!-- Floating Labels start -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header mb-3">
                            <h5>Enter Petrol Price</h5>
                        </div>
                        <div class="card-body">
                            <div class="app-form">
                                <form method="POST" action="{{ route('petrol-price.store') }}">
                                    @csrf
                                    <div class="row">

                                        @php
                                            $today = \Carbon\Carbon::today()->format('Y-m-d');
                                        @endphp

                                        @foreach ($dates as $dateKey => $dateLabel)

                                            @php
                                                $price = $petrol_prices->firstWhere('date', $dateKey)->price ?? null;
                                                $hideInput = false;
                                        
                                                if ($price !== null) {
                                                    if ($dateKey <= $today) {
                                                        $hideInput = true;
                                                    }
                                                }
                                            @endphp

                                            @if (!$hideInput)
                                                <div class="col-12 col-md-6 col-lg-2">
                                                    <div class="floating-form mb-3">
                                                        <input class="form-control" name="price[{{ $dateKey }}]" placeholder="none"
                                                            type="number" value="{{ $petrol_prices->firstWhere('date', $dateKey)->price ?? '' }}">
                                                        <label class="form-label">{{ $dateLabel }}</label>
                                                    </div>
                                                </div>
                                            @endif

                                        @endforeach 
                                        
                                    </div>
                                    <div class="d-flex justify-content-center">
                                        <button class="btn btn-primary b-r-22" type="submit">Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection