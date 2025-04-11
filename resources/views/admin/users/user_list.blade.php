@extends('layout.master')

@section('title', 'Users List')
@section('heading', 'User List')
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
                            <table id="users-table" class=" display app-data-table default-data-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Account Title</th>
                                        <th>Username</th>
                                        <th>Role</th>
                                        <th>Province</th>
                                        <th>Division</th>
                                        <th>District</th>
                                        <th>Tehsil</th>
                                        <th>City</th>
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
<script src="{{asset('assets/vendor/datatable/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('js/users/dataTable.js')}}"></script>

@endsection