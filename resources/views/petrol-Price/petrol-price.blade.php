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
                                    <i class="ph-duotone ph-cardholder f-s-16"></i> other pages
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
                                    <input type="hidden" name="selected_month" value="{{ $selected_month }}">
                                    <div class="row" id="price-form-content">
                                        @include('petrol-price.petrol-price-partial')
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
$(document).ready(function() {
    // CSRF token setup
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#month-select').on('change', function() {
        const selectedMonth = $(this).val();
        
        $.ajax({
            url: "{{ route('petrol-price.list') }}",
            type: 'GET',
            data: {
                selected_month: selectedMonth,
                ajax: true
            },
            success: function(response) {
                // Update form content
                $('#price-form-content').html(response.html);
                // Update hidden input for selected_month
                $('input[name="selected_month"]').val(selectedMonth);
            },
            error: function(xhr) {
                console.error('Error:', xhr.responseText);
                alert('something went wrong');
            }
        });
    });
});
</script>
@endsection