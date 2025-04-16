@extends('layout.master')

@section('title', 'Permissions List')
@section('heading', 'Permission List')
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

        <!-- Data Table start -->
        <div class="row">
            <!-- Default Datatable start -->
            <div class="col-12">
                <div class="card">

                    <div class="card-body p-0">
                        <div class="app-datatable-default overflow-auto">
                            <table class="display app-data-table default-data-table" id="permission-table">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">#</th>
                                        <th style="width: 90%;">Name</th>
                                        <th style="width: 5%;">Action</th>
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
<script src="{{asset('assets/vendor/datatable/jquery.dataTables.min.js')}}"></script>

<script src="{{asset('js/permission/permission.js')}}"></script>
@endsection