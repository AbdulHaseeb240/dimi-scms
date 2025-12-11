@extends('layout.master')

@section('title', 'Department Summary Report')
@section('heading', 'Department Summary Report')
<style>
    /* Responsive adjustments for breadcrumb and button */
    @media (max-width: 767.98px) {
        .breadcrumb-button-row .col-12:not(:last-child) {
            margin-bottom: 0.5rem;
        }
    }
    .select2-results__option.hide-above-level {
        display: none !important;
    }
</style>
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
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form class="app-form rounded-control row g-3" method="POST"
                            action="{{ route('monthly-get-summary.jadwal-report') }}">
                            @csrf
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
                            </div>

                            @include('admin.custom.get_shura_wise_hierarchy_data')

                            <div class="button-container">
                                <button id="openReport" type="button" class="btn btn-outline-primary px-4">  <i class="fas fa-eye"></i> Report</button>
                                <button id="downloadPdf" type="button" class="btn btn-outline-primary px-4"> <i class="fas fa-download"></i> PDF</button>
                                <button id="downloadExcel" type="button" class="btn btn-outline-primary px-4"><i class="fas fa-download"></i>  Excel</button>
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
        window.years = JSON.parse('{!! json_encode($years) !!}');
        window.monthNames = JSON.parse('{!! json_encode($months) !!}');
        window.hierarchyDetails = @json($hierarchyDetails);
        window.routes = {
            report: "{{ route('monthly-get-summary.jadwal-report') }}",
            excel: "{{ route('monthly-summary.excel') }}",
            pdf : "{{ route('monthly-summary.pdf') }}"
        };
        window.sessionData = {
            country_id: @json(session('user_role_levels.country_id')),
            client_id: @json(session('user_role_levels.client_id')),
            user_dept_id: @json(session('user_role_levels.user_dept_id')),
            role_id: @json(session('user_role_levels.role_id')),
        };
    </script>
     <script src="{{ asset('js/report/montlySummary-jadwalReport.js') }}"></script>
    <script src="{{ asset('js/custom/shura_wise_data.js') }}"></script>

@endsection
