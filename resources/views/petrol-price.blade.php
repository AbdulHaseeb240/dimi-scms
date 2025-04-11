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
                                                        <input class="form-control" @error("price.$dateKey") is-invalid @enderror" name="price[{{ $dateKey }}]" placeholder="none"
                                                            type="number" value="{{ old("price.$dateKey", $petrol_prices->firstWhere('date', $dateKey)->price ?? '') }}">
                                                        <label class="form-label">{{ $dateLabel }}</label>
                                                        @error("price.$dateKey")
                                                            <div class="invalid-feedback d-block">
                                                                <span style="font-size: small;">{{ $errors->first("price.$dateKey") }}</span>
                                                            </div>
                                                        @enderror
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

@section('script')
<script>
    $('#month-select').on('change', function () {
    const selectedMonth = $(this).val();
    const url = new URL("{{ route('petrol-price.index') }}", window.location.origin);
    url.searchParams.set('selected_month', selectedMonth);
    window.location.href = url.toString();
});
</script>
@endsection