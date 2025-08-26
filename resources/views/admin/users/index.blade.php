@extends('layout.master')

@section('title', 'Users List')
@section('heading', 'User List')
@section('css')
    <style>
        .form-check-size .form-check-inline .check-size {
            width: 50px;
            height: 25px;
            margin-top: 0;
        }

        /* Search bar alignment */
        [dir="rtl"] .input-group {
            flex-direction: row-reverse;
        }

        /* Responsive adjustments */
        @media (max-width: 767.98px) {
            #role-table_filter {
                text-align: end;
            }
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
                                            <th>Delay in schedule</th>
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
    <div class="modal fade" id="dateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Select Date/Time</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="date" id="chosenDate" class="form-control">
                </div>
                <div class="modal-footer">
                    <button type="button" id="saveDateBtn" class="btn btn-primary">Save</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script src="{{asset('js/users/list.js')}}"></script>
@endsection