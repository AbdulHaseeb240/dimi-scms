@extends('layout.master')

@section('title', 'Training List')
@section('heading', 'Training List')
@section('css')
    <!-- Data Table css-->
    <link href="{{ asset('assets/vendor/datatable/jquery.dataTables.min.css') }}" rel="stylesheet" type="text/css">
    <style>
        .form-check-size .form-check-inline .check-size {
            width: 50px;
            height: 25px;
            margin-top: 0;
        }
    </style>
@endsection
@section('main-content')
    <main>
        <div class="container-fluid">
            <!-- Breadcrumb start -->
            @include('partials.breadcrumb')
            <!-- Breadcrumb end -->

            <!-- Data Table start -->
            <div class="row">
                <!-- Default Datatable start -->
                <div class="col-12">
                    <div class="card">
                        @can('training-create')
                            <div class="card-body mt-10">
                                <div class="row">
                                    <div class="col-md-12 text-end">
                                        <a href="{{ route('training.create') }}" class="btn btn-primary">Create</a>
                                    </div>
                                </div>
                        @endcan

                        </div>
                        <div class="card-body p-0">
                            <div class="app-datatable-default overflow-auto">
                                <table class="display app-data-table default-data-table" id="training-table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Title (EN)</th>
                                            <th>Title (UR)</th>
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

    <!-- latest jquery-->
    <script src="{{ asset('assets/vendor/datatable/jquery.dataTables.min.js') }}"></script>

    <script src="{{ asset('js/training/list.js') }}"></script>
@endsection