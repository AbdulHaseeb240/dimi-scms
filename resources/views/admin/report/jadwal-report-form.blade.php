@extends('layout.master')

@section('title', 'Schedule Form')
@section('heading', 'Schedule Form')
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
                                    <select class="form-select select2-icons" id="month" name="month">
                                        <option value="" disabled>Select Month</option>
                                    </select>
                                    <span class="text-danger error-message" id="month_error"></span>
                                    @error('month')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            @include('admin.custom.get_user_wise_hierarchy_data')

                            <div class="button-container">
                                <button type="button" class="btn btn-outline-primary px-4" onclick="viewReport()">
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
                            <input type="hidden" name="displayHierarchyLevels" id="pdf_displayHierarchyLevels">
                            <input type="hidden" name="departmentName" id="pdf_departmentName">
                            <input type="hidden" name="clientName" id="pdf_clientName">
                            <input type="hidden" name="levelName" id="pdf_levelName">
                            <input type="hidden" name="role_selection" id="pdf_role_selection">
                            <input type="hidden" name="monthName" id="pdf_monthName">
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
                            <input type="hidden" name="displayHierarchyLevels" id="excel_displayHierarchyLevels">
                            <input type="hidden" name="departmentName" id="excel_departmentName">
                            <input type="hidden" name="clientName" id="excel_clientName">
                            <input type="hidden" name="levelName" id="excel_levelName">
                            <input type="hidden" name="role_selection" id="excel_role_selection">
                            <input type="hidden" name="monthName" id="excel_monthName">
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
        
        // Function to handle PDF download
        function downloadPdf() {
            // Get form values
            const year = document.getElementById('year').value;
            const month = document.getElementById('month').value;
            const pms_country_id = document.querySelector('[name="pms_country_id"]').value;
            const client_id = document.querySelector('[name="client_id"]').value;
            const level = document.querySelector('[name="level"]').value;
            
            // Get all hierarchy level values as array
            const hierarchyElements = document.querySelectorAll('[name="hierarchy_levels[]"]');
            const hierarchy_levels = Array.from(hierarchyElements).map(el => el.value).filter(val => val !== '');
            
            const department_id = document.querySelector('[name="department_id"]').value;
            
            // Collect display hierarchy levels
            let displayHierarchyLevels = [];
            $('select[name="hierarchy_levels[]"]').each(function() {
                let val = $(this).val();
                let label = $(this).find("option:selected").text();  
                let fieldLabel = $(this).prev('label').text().replace(/:$/, '').trim();
                if (val && label) {
                    displayHierarchyLevels.push({
                        herLevel: fieldLabel,
                        herLevelName: label           
                    });
                }
            });
            
            // Get department name
            let departmentName = '';
            if (department_id) {
                departmentName = $('#department_id option:selected').text();
            }
            
            // Get client name
            let clientName = $('#client_id option:selected').text();
            
            // Get level name
            let levelName = $('#level option:selected').text();
            
            // Get role selection
            let role_selection = $('#role_selection').val() || 'Shuba Zimadar';

            // Set values in hidden form
            document.getElementById('pdf_year').value = year;
            document.getElementById('pdf_month').value = month;
            document.getElementById('pdf_pms_country_id').value = pms_country_id;
            document.getElementById('pdf_client_id').value = client_id;
            document.getElementById('pdf_level').value = level;
            
            // Handle hierarchy_levels as array
            document.getElementById('pdf_hierarchy_levels').value = JSON.stringify(hierarchy_levels);
            
            document.getElementById('pdf_department_id').value = department_id;
            
            // Add new fields
            document.getElementById('pdf_displayHierarchyLevels').value = JSON.stringify(displayHierarchyLevels);
            document.getElementById('pdf_departmentName').value = departmentName;
            document.getElementById('pdf_clientName').value = clientName;
            document.getElementById('pdf_levelName').value = levelName;
            document.getElementById('pdf_role_selection').value = role_selection;
            document.getElementById('pdf_monthName').value = $('#month option:selected').text();
            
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
            
            // Get all hierarchy level values as array
            const hierarchyElements = document.querySelectorAll('[name="hierarchy_levels[]"]');
            const hierarchy_levels = Array.from(hierarchyElements).map(el => el.value).filter(val => val !== '');
            
            const department_id = document.querySelector('[name="department_id"]').value;
            
            // Collect display hierarchy levels
            let displayHierarchyLevels = [];
            $('select[name="hierarchy_levels[]"]').each(function() {
                let val = $(this).val();
                let label = $(this).find("option:selected").text();  
                let fieldLabel = $(this).prev('label').text().replace(/:$/, '').trim();
                if (val && label) {
                    displayHierarchyLevels.push({
                        herLevel: fieldLabel,
                        herLevelName: label           
                    });
                }
            });
            
            // Get department name
            let departmentName = '';
            if (department_id) {
                departmentName = $('#department_id option:selected').text();
            }
            
            // Get client name
            let clientName = $('#client_id option:selected').text();
            
            // Get level name
            let levelName = $('#level option:selected').text();
            
            // Get role selection
            let role_selection = $('#role_selection').val() || 'Shuba Zimadar';

            // Set values in hidden form
            document.getElementById('excel_year').value = year;
            document.getElementById('excel_month').value = month;
            document.getElementById('excel_pms_country_id').value = pms_country_id;
            document.getElementById('excel_client_id').value = client_id;
            document.getElementById('excel_level').value = level;
            
            // Handle hierarchy_levels as array
            document.getElementById('excel_hierarchy_levels').value = JSON.stringify(hierarchy_levels);
            
            document.getElementById('excel_department_id').value = department_id;
            
            // Add new fields
            document.getElementById('excel_displayHierarchyLevels').value = JSON.stringify(displayHierarchyLevels);
            document.getElementById('excel_departmentName').value = departmentName;
            document.getElementById('excel_clientName').value = clientName;
            document.getElementById('excel_levelName').value = levelName;
            document.getElementById('excel_role_selection').value = role_selection;
            document.getElementById('excel_monthName').value = $('#month option:selected').text();
            
            // Submit the form
            document.getElementById('excelDownloadForm').submit();
        }
        
        // Function to handle Report view
        function viewReport() {
            let csrf = $('meta[name="csrf-token"]').attr('content');

            // collect hierarchy levels dynamically
            let hierarchyLevels = [];
            let displayHierarchyLevels = [];
            $('select[name="hierarchy_levels[]"]').each(function() {
                let val = $(this).val();
                let label = $(this).find("option:selected").text();  
                let fieldLabel = $(this).prev('label').text().replace(/:$/, '').trim();
                if (val) hierarchyLevels.push(val);
                if (label) {
                    displayHierarchyLevels.push({
                        herLevel: fieldLabel,
                        herLevelName: label           
                    });
                }
            });
            
            let data = {
                _token: csrf,
                year: $('#year').val(),
                month: $('#month').val(),
                monthName : $('#month option:selected').text(),
                pms_country_id: $('#pms_country_id').val(),
                client_id: $('#client_id').val(),
                clientName: $('#client_id option:selected').text(),
                level: $('#level').val(),
                levelName: $('#level option:selected').text(),
                // role_selection: $('#role_selection').val() ?? 'Shuba Zimadar', 
                department_id: $('#department_id').val(),
                departmentName: $('#department_id').val() ? $('#department_id option:selected').text() : '',
                hierarchy_levels: hierarchyLevels,
                displayHierarchyLevels:JSON.stringify(displayHierarchyLevels),
            };

            let form = $('<form>', {
                action: '{{ route('monthly-get.jadwal-report') }}',
                method: 'POST',
                target: '_blank'
            });

            $.each(data, function (key, value) {
                if (Array.isArray(value)) {
                    value.forEach(v => {
                        form.append($('<input>', {
                            type: 'hidden',
                            name: key + '[]',
                            value: v
                        }));
                    });
                } else {
                    form.append($('<input>', {
                        type: 'hidden',
                        name: key,
                        value: value
                    }));
                }
            });

            $('body').append(form);
            form.submit();
            form.remove();
        }
    </script>
    <script src="{{ asset('js/report/jadwal-report-form.js') }}"></script>
    <script src="{{ asset('js/custom/hierarchy_wise_data.js') }}"></script>
@endsection