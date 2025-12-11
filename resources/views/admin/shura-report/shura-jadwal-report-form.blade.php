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
                        action="{{ route('generate.shura.jadwal.report') }}" target="_blank">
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
                        <form id="pdfDownloadForm" method="POST" action="{{ route('download.shura.jadwal.report.pdf') }}" style="display: none;">
                            @csrf
                            <input type="hidden" name="year" id="pdf_year">
                            <input type="hidden" name="month" id="pdf_month">
                        </form>

                        <!-- Hidden form for Excel download -->
                        <form id="excelDownloadForm" method="POST" action="{{ route('download.jadwal.report.excel') }}" style="display: none;">
                            @csrf
                            <input type="hidden" name="year" id="excel_year">
                            <input type="hidden" name="month" id="excel_month">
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
    // Function to handle PDF download
    function downloadPdf() {
        // Get form values
        const year = document.getElementById('year').value;
        const month = document.getElementById('month').value;
        
        document.getElementById('pdf_year').value = year;
        document.getElementById('pdf_month').value = month;
        document.getElementById('pdfDownloadForm').submit();
    }

    // // Function to handle Excel download
    function downloadExcel() {
        const year = document.getElementById('year').value;
        const month = document.getElementById('month').value;
        
        document.getElementById('excel_year').value = year;
        document.getElementById('excel_month').value = month;
        document.getElementById('excelDownloadForm').submit();
    }
</script>
<script src="{{ asset('js/report/jadwal-report-form.js') }}"></script>
@endsection