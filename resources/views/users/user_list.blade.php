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
                            <table class="display app-data-table default-data-table" id="example">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>Title</th>
                                        <th>Name</th>
                                        <th>Role</th>
                                        <th>State</th>
                                        <th>Division</th>
                                        <th>District</th>
                                        <th>Tehsil/Town</th>
                                        <th>City</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $k => $value )
                                    <tr>
                                        <td>{{$value->id}}</td>
                                        <td>{{$value->account_title}}</td>
                                        <td>{{$value->username}}</td>
                                        <td>{{$value->role_name}}</td>
                                        <td>{{$value->province_title}}</td>
                                        <td>{{$value->division_title}}</td>
                                        <td>{{$value->district_title}}</td>
                                        <td>{{$value->tehsil_title}}</td>
                                        <td>{{$value->city_title}}</td>
                                        <td>
                                            <a href='user_edit/{{ base64_encode($value->id) }}' class="btn btn-light-success icon-btn b-r-4">
                                                <i class="ti ti-edit text-success"></i>
                                            </a>

                                            <button class="btn btn-light-danger icon-btn b-r-4 delete-btn"
                                                type="button">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach

                                </tbody>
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
<script src="{{asset('assets/vendor/datatable/jquery-3.5.1.js')}}"></script>
<!-- latest jquery-->
<script src="{{asset('assets/vendor/datatable/jquery.dataTables.min.js')}}"></script>

<script src="{{asset('assets/js/data_table.js')}}"></script>


@endsection