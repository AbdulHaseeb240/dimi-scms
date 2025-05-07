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
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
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
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                            <div class="app-datatable-default overflow-auto">
                                <table class="display app-data-table default-data-table" id="jadwal-table">
                                 <a href="{{ route('jd.create') }}" class="btn btn-success new-button">Add New</a>

                                    <thead>
                                        <tr>
                                            <th style="width: 5%;">#</th>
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
        </div>

        <!-- Modal -->
        <div class="modal fade" id="jadwalModal" tabindex="-1" role="dialog" aria-labelledby="jadwalModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="jadwalModalLabel">Jadwal Work Details</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">x</span>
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
        $(document).ready(function() {
            $('#jadwal-table').DataTable({
                processing: true,
                serverSide: true,
                bDestroy: true,
                ajax: '{{ route('jadwal.index') }}',
                columns: [{
                        data: 'id',
                        name: 'id',
                        width: '5%'
                    },
                    {
                        data: 'jadwal_title',
                        name: 'jadwal_title',
                        width: '15%'
                    },
                    {
                        data: 'user_name',
                        name: 'user_name',
                        width: '10%'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                        width: '15%'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        width: '15%'
                    }
                ]
            });

            // View Button Click Handler
            $(document).on('click', '.view-jadwal', function() {
                var jadwalId = $(this).data('id');
                $.ajax({
                    url: '/jadwal/' + jadwalId + '/view',
                    method: 'GET',
                    success: function(response) {
                        if (response.error) {
                            alert(response.error);
                            return;
                        }

                        console.log('Backend Response:', response);

                        var worksList = $('#modal-jadwal-works');
                        worksList.empty();
                        if (response.jadwal.works && response.jadwal.works.length > 0) {
                            let totalNumber = 0;
                            response.jadwal.works.forEach(function(work, index) {
                                var srNo = index + 1;
                                var jadwalWork = work.heading ? work.heading : 'N/A';
                                var number = work.point_settings && work.point_settings
                                    .hasOwnProperty('number_obtain') && work
                                    .point_settings.number_obtain !== null ?
                                    parseInt(work.point_settings.number_obtain) :
                                    'N/A';
                                var rowTotal = (typeof number === 'number' && !isNaN(
                                    number)) ? number : 0;
                                totalNumber += rowTotal;

                                worksList.append(`
                                    <tr>
                                        <td>${srNo}</td>
                                        <td>${jadwalWork}</td>
                                        <td>${number}</td>
                                    </tr>
                                `);
                            });
                            worksList.append(`
                                <tr>
                                    <td></td>
                                    <td><strong>Total</strong></td>
                                    <td><strong>${totalNumber}</strong></td>
                                </tr>
                            `);
                        } else {
                            worksList.append(`
                                <tr>
                                    <td colspan="3">No jadwal works found.</td>
                                </tr>
                            `);
                        }

                        $('#jadwalModal').modal('show');
                    },
                    error: function(xhr) {
                        console.error('AJAX Error:', xhr);
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.error ? xhr
                            .responseJSON.error : 'Unknown error';
                        alert('Error loading jadwal details: ' + errorMessage);
                    }
                });
            });

            $('.btn-secondary, .close').on('click', function() {
                $('#jadwalModal').modal('hide');
            });

            $('#jadwalModal').on('hidden.bs.modal', function() {
                $('#modal-jadwal-works').empty();
            });
        });
    </script>
@endsection
