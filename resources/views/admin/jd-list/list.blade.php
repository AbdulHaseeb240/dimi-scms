@extends('layout.master')

@section('title', 'Jadwal List')
@section('heading', 'Jadwal List')

@section('main-content')
    <main>
        <div class="container-fluid">
            @include('partials.breadcrumb')
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body p-0">
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif
                            @if (session('error') || isset($error))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error') ?? $error }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif
                            <div id="validationError" class="alert alert-danger alert-dismissible fade show d-none"
                                role="alert">
                                <span id="validationErrorMessage"></span>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        </div>
                        <div class="app-datatable-default overflow-auto">
                            <table class="display app-data-table default-data-table" id="jadwal-table">
                                <a href="{{ route('jadwal.create') }}" class="btn btn-success new-button">Add New</a>

                                <thead>
                                    <tr>
                                        <th style="width: 15%;">Jadwal Title</th>
                                        <th style="width: 10%;">User Name</th>
                                        <th style="width: 15%;">Entry Date</th>
                                        <th style="width: 15%;">Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="jadwalModal" tabindex="-1" role="dialog" aria-labelledby="jadwalModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="jadwalModalLabel">Jadwal Work Details</h5>
                        <button type="button" class="close cross-button" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        {{-- <h5 class="mt-3">Jadwal Works</h5> --}}
                        <table id="modal-jadwal-works-table">
                            <thead>
                                <tr>
                                    <th style="width: 2%;">Sr No</th>
                                    <th style="width: 5%;">Jadwal Work</th>
                                    <th style="width: 2%;">Number</th>
                                </tr>
                            </thead>
                            <tbody id="modal-jadwal-works"></tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
@section('script')
    <script>
        window.AppRoutes = {
            jadwalIndex: "{{ route('jadwal.index') }}",
            jadwalView: "{{ route('jadwal.view', ['id' => ':id']) }}"
        };
    </script>
    <script src="{{ asset('js/jd/jd-list.js') }}"></script>
@endsection
 