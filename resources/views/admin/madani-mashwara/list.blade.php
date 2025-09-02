@extends('layout.master')

@section('title', 'Madani Mashwara List')
@section('heading', 'Madani Mashwara List')
@section('css')
    <style>
        table.dataTable thead>tr>th.sorting_asc:before,
        table.dataTable thead>tr>th.sorting_desc:after,
        table.dataTable thead>tr>td.sorting_asc:before,
        table.dataTable thead>tr>td.sorting_desc:after {
            display: none !important;
            background-image: none !important;
            pointer-events: none !important;
        }

        table.dataTable thead>tr>th.sorting:after,
        table.dataTable thead>tr>th.sorting_asc:after,
        table.dataTable thead>tr>th.sorting_desc:after,
        table.dataTable thead>tr>th.sorting_asc_disabled:after,
        table.dataTable thead>tr>th.sorting_desc_disabled:after,
        table.dataTable thead>tr>td.sorting:after,
        table.dataTable thead>tr>td.sorting_asc:after,
        table.dataTable thead>tr>td.sorting_desc:after,
        table.dataTable thead>tr>td.sorting_asc_disabled:after,
        table.dataTable thead>tr>td.sorting_desc_disabled:after {
            display: none !important;
            background-image: none !important;
            pointer-events: none !important;
        }

        [dir="rtl"] .breadcrumb-button-row .text-md-end {
            text-align: end !important;
            /* Force left-align in RTL */
            justify-content: flex-start;
            /* Ensure flex content aligns left */
        }

        /* Search bar alignment */
        [dir="rtl"] .input-group {
            flex-direction: row-reverse;
        }

        /* Responsive adjustments */
        @media (max-width: 767.98px) {
            .breadcrumb-button-row .col-12:not(:last-child) {
                margin-bottom: 0.5rem;
            }

            .breadcrumb-button-row .text-md-end,
            #role-table_filter {
                text-align: end;
            }
        }
    </style>
@endsection

@section('main-content')
    <main>
        <div class="container-fluid">
            <!-- Breadcrumb and Button Row -->
            <div class="row align-items-center mb-3 breadcrumb-button-row">
                <div class="col-12 col-md-auto">
                    @include('partials.breadcrumb')
                </div>
                <div class="col-12 col-md text-md-end">
                    <a href="{{ route('madani-mashwara.create') }}" class="btn btn-outline-primary b-r-22">Add New</a>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body p-0">
                            <div id="validationError" class="alert alert-danger alert-dismissible fade show d-none"
                                role="alert">
                                <span id="validationErrorMessage"></span>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        </div>
                        <div class="app-datatable-default overflow-auto">
                            <table class="display app-data-table default-data-table" id="madanimashwara-table">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">Sr No</th>
                                        <th style="width: 15%;">Subject</th>
                                        <th style="width: 15%;">Location</th>
                                        <th style="width: 10%;">User Name</th>
                                        <th style="width: 15%;">Date & Time</th>
                                        <th style="width: 15%;">Status</th>
                                        <th style="width: 15%;">Action</th>
                                    </tr>
                                </thead>
                            </table>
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
        window.AppRoutes = {
            "madaniMashwaraIndex": "{{ route('madani-mashwara.index') }}",

        };
    </script>

    <script>
        window.csrfToken = "{{ csrf_token() }}";
    </script>



    <script src="{{ asset('js/madani-mashwara/mm-list.js') }}"></script>
@endsection
