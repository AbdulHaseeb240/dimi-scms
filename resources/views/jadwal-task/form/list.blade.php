@extends('layout.master')

@section('title', 'Task List')
@section('heading', 'Task List')
@section('css')
<!-- Data Table css-->
<link href="{{asset('assets/vendor/datatable/jquery.dataTables.min.css')}}" rel="stylesheet" type="text/css">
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
        @if(session('success'))
            <div class="alert alert-light-border-success d-flex align-items-center justify-content-between" role="alert">
                <p class="mb-0">
                    <i class="ti ti-circle-check f-s-18 me-2"></i>{{ session('success') }}
                </p>
                <i class="ti ti-x" data-bs-dismiss="alert"></i>
            </div>
        @endif

        <!-- Data Table start -->
        <div class="row">
            <!-- Default Datatable start -->
            <div class="col-12">
                <div class="card">
                    <div class="card-body p-0">
                        <div class="app-datatable-default overflow-auto">
                            <table class="display app-data-table default-data-table" id="task-table"
                                data-list-url="{{ route('jadwal-form.index') }}"
                                data-update-url="{{ route('jadwal-form.update-status', ':id') }}">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Heading</th>
                                        <th>Type of Work</th>
                                        <th>Time of work</th>
                                        <th>Enroller</th>
                                        <th>Status</th>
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
<script src="{{asset('assets/vendor/datatable/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('js/jadwal-task/list.js')}}"></script>
@endsection