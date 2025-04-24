@extends('layout.master')

@section('title', 'Keycloak Users List')
@section('heading', 'Keycloak User List')
@section('css')
    <!-- Data Table css-->
    <link href="{{asset('assets/vendor/datatable/jquery.dataTables.min.css')}}" rel="stylesheet" type="text/css">
    <link href="{{asset('assets/vendor/notifications/toastify.min.css')}}" rel="stylesheet">
    <style>
        .form-check-size .form-check-inline .check-size {
            width: 50px;
            height: 25px;
            margin-top: 0;
        }

        .search_record {
            width: 300px;
            margin: 10px;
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

                        <div class="card-head">
                            <div class="row">
                                <div class="col-3">
                                    <input type="text" class="form-control search_record" id="username-search"
                                        placeholder="Search by username">
                                </div>
                                <div class="col-2">
                                    <button class="btn btn-primary" id="add-user-btn" style="margin: 10px;">Search</button>
                                </div>
                            </div>

                            <div class="card-body p-0">
                                <div class="app-datatable-default overflow-auto">
                                    <table id="keycloak-users-table" class=" display app-data-table default-data-table">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Username</th>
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
    <script src="{{asset('js/users/list.js')}}"></script>
    <!-- animated icon js  -->
    <script src="{{asset('assets/vendor/animated_icon/iconify-icon.min.js')}}"></script>
    <!-- animated icon custom js-->
    <script src="{{asset('assets/js/animated_icon.js')}}"></script>

    <!-- sweetalert js-->
    <script src="{{asset('assets/vendor/sweetalert/sweetalert.js')}}"></script>
@endsection