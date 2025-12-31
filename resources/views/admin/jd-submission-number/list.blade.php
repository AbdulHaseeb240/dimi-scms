@extends('layout.master')

@section('title', 'Schedule Permission Number List')
@section('heading', 'Schedule Permission Number List')
@section('css')
<style>
    #submission-table th:first-child,
    #submission-table td:first-child {
        width: 25px;
        min-width: 25px;
        max-width: 25px;
    }
    #submission-table th:nth-child(7),
    #submission-table td:nth-child(7){
        width: 80px;
        min-width: 80px;
        max-width: 80px;
    }
</style>
@endsection

@section('main-content')
<main>
    <div class="container-fluid">
        <div class="row align-items-center mb-3 breadcrumb-button-row">
            <div class="col-12 col-md-auto">
                @include('partials.breadcrumb')
            </div>
            <div class="col-12 col-md text-md-end">
                <a href="{{ route('jd.submission.no') }}" class="btn btn-outline-primary b-r-22">Add New</a>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body p-0">
                        <div class="app-datatable-default overflow-auto">
                            <table class="display app-data-table default-data-table" id="submission-table"
                                   data-list-url="{{ route('list.submission.no') }}"
                                   data-view-url="{{ route('submission.point.settings', ['id' => '__ID__']) }}" >
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Year-Month</th>
                                        <th>Role</th>
                                        <th>Country</th>
                                        <th>Client</th>
                                        <th>Department</th>
                                        <th>Level</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Created At</th>
                                        <th>Created By</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal for Submission Detail -->
        <div class="modal fade" id="submissionDetailModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-fullscreen-xxl-down">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Submission Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" id="submission-details">
                        <!-- Details via AJAX -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@section('script')
<script src="{{ asset('js/jd-submission-number/list.js') }}"></script>
@endsection
