@extends('layout.master')

@section('title', 'Task List')
@section('heading', 'Task List')
@section('css')
<style>
    .form-check-size .form-check-inline .check-size {
        width: 50px;
        height: 25px;
        margin-top: 0;
    }
    [dir="rtl"] .breadcrumb-button-row .text-md-end {
            text-align: end !important;
            /* Force left-align in RTL */
            justify-content: flex-start;
            /* Ensure flex content aligns left */
        }

    /* Search bar alignment */
    [dir="rtl"] .input-group {
        flex-direction: row-reverse;
    }

    /* Responsive adjustments */
    @media (max-width: 767.98px) {
        .breadcrumb-button-row .col-12:not(:last-child) {
            margin-bottom: 0.5rem;
        }
        .breadcrumb-button-row .text-md-end,
        #role-table_filter {
            text-align: end;
        }
    }
</style>
@endsection
@section('main-content')
<main>
    <div class="container-fluid">
        <!-- Breadcrumb and Button Row -->
        <div class="row align-items-center mb-3 breadcrumb-button-row">
            <div class="col-12 col-md-auto">
                @include('partials.breadcrumb')
            </div>
            <div class="col-12 col-md text-md-end">
                <a href="{{ route('task.create') }}" class="btn btn-outline-primary b-r-22">Add New</a>
            </div>
        </div>
        <!-- Data Table start -->
        <div class="row">
            <!-- Default Datatable start -->
            <div class="col-12">
                <div class="card">
                    <div class="card-body p-0">
                        <div class="app-datatable-default overflow-auto">
                            <table class="display app-data-table default-data-table" id="task-table"
                            data-list-url="{{ route('task.index') }}"
                            data-update-url="{{ route('task.update-status', ':id') }}"
                            data-view-url="{{ route('task.show', ':id') }}">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Heading</th>
                                        <th>Type of Work</th>
                                        <th>Time of work</th>
                                        <th>Enroller</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                        <th>Created_at</th>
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

        <!-- Full Screen XXL Modal -->
        <div aria-hidden="true" aria-labelledby="showTaskDetail" class="modal fade" id="showTaskDetail" tabindex="-1">
            <div class="modal-dialog modal-fullscreen-xxl-down">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="showTaskDetail">Task Information</h6>
                        <button aria-label="Close" class="btn-close m-0 fs-5" data-bs-dismiss="modal" type="button"></button>
                    </div>
                    <div class="modal-body">
                        <div id="task-details">
                            <!-- Task Details Card -->
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <strong>Heading:</strong> <span id="heading" class="text-muted"></span>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <strong>Type of Work:</strong> <span id="work-type" class="text-muted"></span>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <strong>Level of Task:</strong> <span id="task-level" class="text-muted"></span>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <strong>Type of Meeting:</strong> <span id="meeting-type" class="text-muted"></span>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <strong>Time of Work:</strong> <span id="work-time" class="text-muted"></span>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <strong>Target:</strong> <span id="target" class="text-muted"></span>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <strong>Duration:</strong> <span id="duration" class="text-muted"></span>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <strong>Travel Expenses:</strong> <span id="travel-expense" class="text-muted"></span>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <strong>Numbering Formula:</strong> <span id="numbering-formula" class="text-muted"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Point Score</h5>
                                </div>
                                <div class="card-body">
                                    <div id="point-settings" class="list-group"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal" type="button">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@section('script')
<script src="{{asset('js/jadwal-task/list.js')}}"></script>
@endsection