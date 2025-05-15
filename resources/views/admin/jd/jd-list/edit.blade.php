@extends('layout.master')

@section('title', 'Edit Jadwal')
@section('heading', 'Edit Jadwal')
@section('main-content')
    <main>
        <div class="container-fluid">
            @include('partials.breadcrumb')

            <div class="col-12">
                <div class="card mystyle">
                    <div class="card-header d-flex flex-column gap-2 mt-5">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Edit Jadwal</h5>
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
                                        placeholder="Jadwal Title" value="{{ old('jadwal_title', $jadwal->jadwal_title) }}">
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
                                            $selectedWorks = $oldJadwal ?: $jadwal->works->pluck('id')->toArray();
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
                                                    {{ in_array($option->id, $selectedWorks) ? 'selected' : '' }}>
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

                            <div class="total-count" id="totalCount"
                                style="display: {{ $jadwal->total_number > 0 ? 'block' : 'none' }};">
                                Total Number: <span id="selectedSum">{{ $jadwal->total_number ?? 0 }}</span>
                            </div>
                            <div class="button-container custom-button">
                                @if (isset($jadwal) && $jadwal->id)
                                    <button class="btn btn-light-primary text-center ps-5 pe-5" type="submit" name="action"
                                        value="update">Update <i class="ti ti-chevrons-right animate__animated animate__fadeOutRight  animate__infinite animate__fast"></i></button>
                                @else
                                    <button class="btn btn-light-primary text-center ps-5 pe-5 me-2" type="submit" name="action"
                                        value="save">Save <i class="ti ti-chevrons-right animate__animated animate__fadeOutRight  animate__infinite animate__fast"></i></button>
                                    <button class="btn btn-light-primary text-center ps-5 pe-5" type="submit" name="action"
                                        value="update">Update <i class="ti ti-chevrons-right animate__animated animate__fadeOutRight  animate__infinite animate__fast"></i></button>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('script')
    <script src="{{ asset('js/jd/edit.js') }}"></script>
@endsection
