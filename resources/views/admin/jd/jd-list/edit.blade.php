@extends('layout.master')

@section('title', 'JD Edit')
@section('heading', 'JD Edit')
@section('main-content')
    <main>
        <div class="container-fluid">
            @include('partials.breadcrumb')

            <div class="col-12">
                <div class="card">
                    <div class="card-header mb-3 d-flex justify-content-between align-items-center">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">JD Edit</h5>
                        </div>
                        <div id="validationError" class="alert alert-danger alert-dismissible fade show d-none" role="alert">
                            <span id="validationErrorMessage"></span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                    <div class="card-body">
                        <form class="app-form rounded-control row g-3" id="saveForm" method="POST"
                            action="{{ route('jadwal.store') }}">
                            @csrf
                            <div class="row mb-5">
                                <div class="col-md-4">
                                    <label class="form-label" for="jadwal_title">Jadwal Title</label>
                                    <input class="form-control" id="jadwal_title" name="jadwal_title" type="text"
                                        placeholder="Jadwal Title" value="{{ old('jadwal_title') }}" required>
                                    <span class="text-danger"></span>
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
                                        <select class="select-basic-multiple-four form-select" multiple name="jadwal[]"
                                       
                                            id="jadwal_work">
                                            @foreach ($jadwalTasks as $option)
                                                <option value="{{ $option->id }}"
                                                    data-number_obtain="{{ $option->max_number_obtain }}"
                                                    {{ in_array($option->id, $selectedWorks) ? 'selected' : '' }}>
                                                    {{ $option->heading }} ({{ $option->max_number_obtain }})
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
                            <div class="row">
                                <div class="col-md-4 offset-md-2">
                                    <div class="total-count" id="totalCount"
                                        style="display: {{ $jadwal->total_number > 0 ? 'block' : 'none' }};">
                                        Total Number: <span id="selectedSum">{{ $jadwal->total_number ?? 0 }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 offset-md-3 mt-4">
                                    @if (isset($jadwal) && $jadwal->id)
                                        <button class="btn btn-outline-primary" type="submit" name="action"
                                            value="update">Update</button>

                                        <a href="{{ route('jadwal.index') }}" class="btn btn-outline-primary">Cancel</a>
                                    @else
                                        <button class="btn btn-outline-primary" type="submit" name="action"
                                            value="save">Save</button>
                                        <button class="btn btn-outline-primary" type="submit" name="action"
                                            value="update">Update</button>
                                    @endif
                                </div>
                            </div>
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
    <script src="{{ asset('js/jd/edit.js') }}"></script>
@endsection
