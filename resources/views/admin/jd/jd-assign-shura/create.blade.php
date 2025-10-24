@extends('layout.master')

@section('title', 'JD Assign Rukne Shura')
@section('heading', 'JD Assign Rukhne Shura')
@section('css')
<style>
    /* Responsive adjustments for breadcrumb and button */
    @media (max-width: 767.98px) {
        .breadcrumb-button-row .col-12:not(:last-child) {
            margin-bottom: 0.5rem;
        }
    }
</style>
@endsection
@section('main-content')
<main>
    <div class="container-fluid">
        <div id="validationError" class="alert alert-danger alert-dismissible fade show d-none mt-2" role="alert">
            <span id="validationErrorMessage"></span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <!-- Breadcrumb and Button Row -->
        <div class="row align-items-center mb-3 breadcrumb-button-row">
            <div class="col-12 col-md-auto">
                @include('partials.breadcrumb')
                @if ($errors->any())
                <div class="alert alert-danger dark alert-dismissible fade show" role="alert" id="flashmessage">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
            </div>
        </div>
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if (session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <div class="d-flex justify-content-between">
                            <p class="mb-0">
                                {{Auth::user()->account_title }} Your Jadwal has been set
                            </p>
                            <button aria-label="Close" class="btn-close" data-bs-dismiss="alert" type="button"></button>
                        </div>
                    </div>
                    @endif
                    <form class="app-form rounded-control row g-3" id="searchForm" method="POST"
                        action="{{ route('jd-assign.shura.store') }}">
                        @csrf
                        <input type="hidden" name="rukny_shura" value="true">
                        <div class="row g-3 first-row">
                            <div class="col-md-6">
                                <label class="form-label" for="year">Year:</label>
                                <select class="form-select " id="year" name="year">
                                    <option value="" disabled>Select Year</option>
                                </select>
                                <span class="text-danger error-message" id="year_error"></span>
                                @error('year')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="month">Month:</label>
                                <select class="form-select select2-icons" id="month" name="month">
                                    <option value="" disabled>Select Month</option>
                                </select>
                                <span class="text-danger error-message" id="month_error"></span>
                                @error('month')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="jadwal_id">Jadwal List:</label>
                                <select name="jadwal_id" id="jadwal_id" class="form-select select2-icons">
                                    <option value="">Select Jadwal</option>
                                    @if (isset($jadwal_list) && $jadwal_list->isNotEmpty())

                                    @foreach ($jadwal_list as $jadwal)
                                    <option value="{{ $jadwal->id }}">{{ $jadwal->jadwal_title }}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <span class="text-danger error-message" id="jadwal_id_error"></span>
                                @error('jadwal_id')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="button-container">
                                <button class="btn btn-outline-primary me-3" type="submit"
                                    id="saveButton">Save</button>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
@section('script')
<script>
    window.years = @json($years);
    window.months = @json($months);
</script>
<script src="{{ asset('js/jd/jd-assign-create.js') }}"></script>
@endsection