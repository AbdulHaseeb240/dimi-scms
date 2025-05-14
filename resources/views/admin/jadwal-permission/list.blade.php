@extends('layout.master')

@section('title', 'Jadwal Permission List')
@section('heading', 'Jadwal Permission List')
@section('css')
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
        @include('partials.breadcrumb')
        @if(session('success'))
            <div class="alert alert-light-border-success d-flex align-items-center justify-content-between" role="alert">
                <p class="mb-0">
                    <i class="ti ti-circle-check f-18 me-2"></i>{{ session('success') }}
                </p>
                <i class="ti ti-x" data-bs-dismiss="alert"></i>
            </div>
        @endif

        <div class="row m-1">
            <div class="col-12">
                <div class="card">
                    <div class="card-body p-0">
                        <div class="app-datatable-default overflow-auto">
                            <table class="display app-data-table default-data-table" id="jadwal-permission-table"
                                data-list-url="{{ route('jadwal-permission.index') }}"
                                data-view-url="{{ route('jadwal-permission.show', ':id') }}">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Department</th>
                                        <th>Country</th>
                                        <th>Client</th>
                                        <th>Level</th>
                                        <th>AD Month</th>
                                        <th>AD Year</th>
                                        <th>Permission</th>
                                        <th>Action</th>
                                        <th>Created At</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div aria-hidden="true" aria-labelledby="showPermissionDetail" class="modal fade" id="showPermissionDetail" tabindex="-1">
            <div class="modal-dialog modal-fullscreen-xxl-down">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="showPermissionDetail">Jadwal Permission Information</h6>
                        <button aria-label="Close" class="btn-close m-0 fs-5" data-bs-dismiss="modal" type="button"></button>
                    </div>
                    <div class="modal-body">
                        <div id="permission-details">
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <strong>Hierarchy Details:</strong><br><span id="hierarchy" class="text-muted"></span>
                                        </div>
                                        <div class="col-md-12 mb-3 reason-section">
                                            <strong>Reason:</strong> <span id="reason" class="text-muted"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-light-secondary btn-sm" data-bs-dismiss="modal" type="button">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@section('script')
<script src="{{asset('js/jadwal-permission/list.js')}}"></script>
@endsection