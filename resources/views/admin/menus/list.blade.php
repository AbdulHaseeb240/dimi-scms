@extends('layout.master')

@section('title', 'Menus List')
@section('heading', 'Menu List')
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
                                <table class="display app-data-table default-data-table" id="menu-table">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Url</th>
                                            <th>Permission</th>
                                            <th>Parent</th>
                                            <th>Icon</th>
                                            <th>Actions</th>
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

    <script src="{{asset('js/menus/list.js')}}"></script>
@endsection