@extends('layout.master')

@section('title', 'JD Create')
@section('heading', 'JD Create')
@section('main-content')
    <main>
        <div class="container-fluid">
            @include('partials.breadcrumb')

            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex flex-column gap-2 mt-5">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">JD Create</h5>
                            <a href="{{ route('jadwal.index') }}" class="btn btn-outline-primary btn-sm b-r-22">JD List</a>
                        </div>

                        <div id="validationError" class="alert alert-danger alert-dismissible fade show d-none"
                            role="alert">
                            <span id="validationErrorMessage"></span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                    <div class="card-body">
                        <form class="app-form rounded-control row g-3" id="saveForm" method="POST"
                            action="{{ route('jadwal.store') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label" for="jadwal_title">Jadwal Title</label>
                                    <input class="form-control" id="jadwal_title" name="jadwal_title" type="text"
                                        required placeholder="Jadwal Title" value="{{ old('jadwal_title') }}">
                                    <span class="text-danger error-message" id="jadwalTitleError"></span>
                                    @error('jadwal_title')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <div class="select_info">
                                        <label class="form-label">Jadwal Work</label>
                                        @php
                                            $oldJadwal = old('jadwal');
                                        @endphp

                                        <select class="select-basic-multiple-four form-select" multiple
                                            name="jadwal[]"></select>
                                        </select>

                                        <span class="text-danger error-message" id="jadwalWorkError"></span>
                                        @error('jadwal')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 offset-md-2 mt-5 mb-3">

                                    <div class="total-count" id="totalCount" style="display: none;">Total Number: <span
                                            id="selectedSum">0</span></div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 offset-md-4">
                                    <button class="btn btn-outline-primary" type="submit" id="saveButton">Save</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('script')
    <script src="{{ asset('js/jd/create.js') }}"></script>
@endsection
