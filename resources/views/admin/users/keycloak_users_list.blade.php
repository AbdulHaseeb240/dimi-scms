@extends('layout.master')

@section('title', 'Keycloak Users List')
@section('heading', 'Keycloak User List')
@section('css')
    <link href="{{asset('assets/vendor/notifications/toastify.min.css')}}" rel="stylesheet">
    <style>
        @media (max-width: 576px) {
            .input-group {
                max-width: 100% !important;
            }
        }
        #username-search:focus {
            outline: none !important;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.3) !important;
        }
        [dir="rtl"] .input-group {
            flex-direction: row-reverse;
        }
    </style>
@endsection

@section('main-content')
    <main>
        <div class="container-fluid">
            @include('partials.breadcrumb')
            <div class="row mb-3">
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="input-group" style="max-width: 300px;">
                        <input style="outline: none" type="search" class="form-control search_record" id="username-search" placeholder="Search usersname" >
                        <button id="add-user-btn" class="btn btn-outline-primary" style="margin-left:3px;">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body p-0">
                            <div class="app-datatable-default overflow-auto">
                                <table id="keycloak-users-table" class="display app-data-table default-data-table">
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
            </div>
        </div>
    </main>
@endsection

@section('script')
    <script src="{{asset('assets/vendor/datatable/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('js/users/list.js')}}"></script>
    <script src="{{asset('assets/vendor/animated_icon/iconify-icon.min.js')}}"></script>
    <script src="{{asset('assets/js/animated_icon.js')}}"></script>
    <script src="{{asset('assets/vendor/sweetalert/sweetalert.js')}}"></script>
@endsection