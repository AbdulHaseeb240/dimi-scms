@extends('layout.master')

@section('title', 'Training List')
@section('heading', 'Training List')
@section('css')
    <style>
        .form-check-size .form-check-inline .check-size {
            width: 50px;
            height: 25px;
            margin-top: 0;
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
                    <a href="{{ route('training.create') }}" class="btn btn-outline-primary b-r-22">Add New</a>
                </div>
            </div>
            <!-- Data Table start -->
            <div class="row">
                <!-- Default Datatable start -->
                <div class="col-12">
                    <div class="card">
                        <div class="card-body p-0">
                            <div class="app-datatable-default overflow-auto">
                                <table class="display app-data-table default-data-table" id="training-table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Titles</th>
                                            <th>Languages</th>
                                            <th>Link</th>
                                            <th>Created Date</th>
                                            <th>Created By</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Default Datatable end -->
            </div>
            <!-- Data Table end -->
        </div>
    </main>

@endsection

@section('script')
    <script src="{{ asset('js/training/list.js') }}"></script>
@endsection