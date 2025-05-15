@extends('layout.master')

@section('title', 'Add Jadwal')
@section('heading', 'Add Jadwal')
@section('main-content')
    <main>
        <div class="container-fluid">
            @include('partials.breadcrumb')

            <div class="col-12">
                <div class="card mystyle">
                    <div class="card-header d-flex flex-column gap-2 mt-5">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Add Jadwal</h5>
                            <a href="{{ route('jadwal.index') }}" class="btn btn-outline-primary btn-sm b-r-22">List View</a>
                        </div>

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
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                    <div class="card-body">
                        <form class="app-form rounded-control row g-3" id="saveForm" method="POST"
                            action="{{ route('jadwal.store') }}">
                            @csrf
                            <div class="row g-3 first-row myrow">
                                <div class="col-md-4">
                                    <label class="form-label" for="jadwal_title">Jadwal Title</label>
                                    <input class="form-control" id="jadwal_title" name="jadwal_title" type="text"
                                        placeholder="Jadwal Title" value="{{ old('jadwal_title') }}">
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

                                        <select class="select-basic-multiple-four w-100 select_primary" multiple
                                            name="jadwal[]">
                                            @foreach ($jadwalTask as $option)
                                                @php
                                                    $max =
                                                        DB::table('task_point_settings')
                                                            ->where('jadwal_task_id', $option->id)
                                                            ->max('number_obtain') ?? 0;
                                                @endphp

                                                <option value="{{ $option->id }}" data-value="{{ $max }}"
                                                    {{ is_array($oldJadwal) && in_array((string) $option->id, array_map('strval', $oldJadwal)) ? 'selected' : '' }}>
                                                    {{ $option->heading }} ({{ $max }})
                                                </option>
                                            @endforeach
                                        </select>

                                        <span class="text-danger error-message" id="jadwalWorkError"></span>
                                        @error('jadwal')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="total-count" id="totalCount" style="display: none;">Total Number: <span
                                    id="selectedSum">0</span></div>
                            <div class="button-container custom-button">
                                <button class="btn btn-light-primary text-center ps-5 pe-5" type="submit"
                                    id="saveButton">Save <i class="ti ti-chevrons-right animate__animated animate__fadeOutRight  animate__infinite animate__fast"></i></button>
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
