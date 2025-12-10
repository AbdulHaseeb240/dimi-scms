@extends('layout.master')

@section('title', 'Rukne Shura Schedule Form')
@section('heading', 'Rukne Shura Schedule Form')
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
                        action="{{ route('monthly-get.jadwal-report') }}" target="_blank">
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
                                    <select class="form-select" id="month" name="month">
                                        <option value="" disabled>Select Month</option>
                                    </select>
                                    <span class="text-danger error-message" id="month_error"></span>
                                    @error('month')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        @if (in_array(session('user_role_levels.role_id'), [44, 45,111]))
                        @include('admin.custom.get_shura_wise_hierarchy_data')
                        @endif

                        <div class="button-container">
                                <button class="btn btn-outline-primary px-4" type="submit">
                                    <i class="fas fa-eye"></i> Report
                                </button>
                                <button type="button" class="btn btn-outline-primary px-4" onclick="downloadPdf()">
                                    <i class="fas fa-download"></i> PDF
                                </button>
                                <button type="button" class="btn btn-outline-primary px-4" onclick="downloadExcel()">
                                    <i class="fas fa-download"></i> Excel
                                </button>
                            </div>
                        </form>
                        <!-- Hidden form for PDF download -->
                        <form id="pdfDownloadForm" method="POST" action="{{ route('download.jadwal.report.pdf') }}" style="display: none;">
                            @csrf
                            <input type="hidden" name="year" id="pdf_year">
                            <input type="hidden" name="month" id="pdf_month">
                            <input type="hidden" name="pms_country_id" id="pdf_pms_country_id">
                            <input type="hidden" name="client_id" id="pdf_client_id">
                            <input type="hidden" name="level" id="pdf_level">
                            <input type="hidden" name="hierarchy_levels" id="pdf_hierarchy_levels">
                            <input type="hidden" name="department_id" id="pdf_department_id">
                        </form>

                        <!-- Hidden form for Excel download -->
                        <form id="excelDownloadForm" method="POST" action="{{ route('download.jadwal.report.excel') }}" style="display: none;">
                            @csrf
                            <input type="hidden" name="year" id="excel_year">
                            <input type="hidden" name="month" id="excel_month">
                            <input type="hidden" name="pms_country_id" id="excel_pms_country_id">
                            <input type="hidden" name="client_id" id="excel_client_id">
                            <input type="hidden" name="level" id="excel_level">
                            <input type="hidden" name="hierarchy_levels" id="excel_hierarchy_levels">
                            <input type="hidden" name="department_id" id="excel_department_id">
                        </form>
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
    window.sessionData = {
        country_id: @json(session('user_role_levels.country_id')),
        client_id: @json(session('user_role_levels.client_id')),
        user_dept_id: @json(session('user_role_levels.user_dept_id')),
        role_id: @json(session('user_role_levels.role_id')),
    };
    // Function to handle PDF download
    function downloadPdf() {
        // Get form values
        const year = document.getElementById('year').value;
        const month = document.getElementById('month').value;
        const pms_country_id = document.querySelector('[name="pms_country_id"]').value;
        const client_id = document.querySelector('[name="client_id"]').value;
        const level = document.querySelector('[name="level"]').value;
        const hierarchy_levels = document.querySelector('[name="hierarchy_levels"]').value;
        const department_id = document.querySelector('[name="department_id"]').value;
        
        // Set values in hidden form
        document.getElementById('pdf_year').value = year;
        document.getElementById('pdf_month').value = month;
        document.getElementById('pdf_pms_country_id').value = pms_country_id;
        document.getElementById('pdf_client_id').value = client_id;
        document.getElementById('pdf_level').value = level;
        
        // Handle hierarchy_levels as array or string
        try {
            const parsed = JSON.parse(hierarchy_levels);
            document.getElementById('pdf_hierarchy_levels').value = Array.isArray(parsed) ? JSON.stringify(parsed) : hierarchy_levels;
        } catch (e) {
            document.getElementById('pdf_hierarchy_levels').value = hierarchy_levels;
        }
        
        document.getElementById('pdf_department_id').value = department_id;
        
        // Submit the form
        document.getElementById('pdfDownloadForm').submit();
    }

    // Function to handle Excel download
    function downloadExcel() {
        // Get form values
        const year = document.getElementById('year').value;
        const month = document.getElementById('month').value;
        const pms_country_id = document.querySelector('[name="pms_country_id"]').value;
        const client_id = document.querySelector('[name="client_id"]').value;
        const level = document.querySelector('[name="level"]').value;
        const hierarchy_levels = document.querySelector('[name="hierarchy_levels"]').value;
        const department_id = document.querySelector('[name="department_id"]').value;
        
        // Set values in hidden form
        document.getElementById('excel_year').value = year;
        document.getElementById('excel_month').value = month;
        document.getElementById('excel_pms_country_id').value = pms_country_id;
        document.getElementById('excel_client_id').value = client_id;
        document.getElementById('excel_level').value = level;
        
        // Handle hierarchy_levels as array or string
        try {
            const parsed = JSON.parse(hierarchy_levels);
            document.getElementById('excel_hierarchy_levels').value = Array.isArray(parsed) ? JSON.stringify(parsed) : hierarchy_levels;
        } catch (e) {
            document.getElementById('excel_hierarchy_levels').value = hierarchy_levels;
        }
        
        document.getElementById('excel_department_id').value = department_id;
        
        // Submit the form
        document.getElementById('excelDownloadForm').submit();
    }
</script>
<script src="{{ asset('js/report/jadwal-report-form.js') }}"></script>
<script src="{{ asset('js/custom/shura_wise_data.js') }}"></script>

@endsection