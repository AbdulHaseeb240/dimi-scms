@extends('layout.master')

@section('title', 'Schedule Document List')
@section('heading', 'Schedule Document List')
@section('css')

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
                <a href="{{ route('schedule-document.create') }}" class="btn btn-outline-primary b-r-22">Add New</a>
            </div>
        </div>
        <!-- Data Table start -->
        <div class="row">
            <!-- Default Datatable start -->
            <div class="col-12">
                <div class="card">
                    <div class="card-body p-0">
                        <div class="app-datatable-default overflow-auto">
                            <table class="display app-data-table default-data-table" id="schedule-document-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>File</th>
                                        <th>Languages</th>
                                        <th>Created By</th>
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
<script src="{{ asset('js/schedule-document/list.js') }}"></script>
@endsection