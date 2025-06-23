@extends('layout.master')

@section('title', 'JD Edit')
@section('heading', 'JD Edit')
@section('css')
<style>
    [dir="rtl"] .breadcrumb-button-row .text-md-end {
            text-align: end !important;
            /* Force left-align in RTL */
            justify-content: flex-start;
            /* Ensure flex content aligns left */
        }

        /* Responsive adjustments */
        @media (max-width: 767.98px) {
            .breadcrumb-button-row .col-12:not(:last-child) {
                margin-bottom: 0.5rem;
            }

            /* Ensure button alignment on mobile */
            .breadcrumb-button-row .text-md-end {
                text-align: end;
                /* Maintain alignment */
            }
        }
</style>
@endsection
@section('main-content')
        <main>
            <div class="container-fluid">
                <div id="validationError" class="alert alert-danger alert-dismissible fade show d-none mt-2" role="alert">
                    <span id="validationErrorMessage"></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <!-- Breadcrumb and Button Row -->
                <div class="row align-items-center mb-3 breadcrumb-button-row">
                    <div class="col-12 col-md-auto">
                        @include('partials.breadcrumb')
                    </div>
                    <div class="col-12 col-md text-md-end">
                        <a href="{{ route('jadwal.index') }}" class="btn btn-outline-primary b-r-22">List View</a>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <form class="app-form rounded-control row g-3" id="saveForm" method="POST"
                                action="{{ route('jadwal.store') }}">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="jadwal_title">Jadwal Title</label>
                                        <input class="form-control" id="jadwal_title" name="jadwal_title" type="text"
                                            placeholder="Jadwal Title" value="{{ old('jadwal_title') }}" required>
                                        <span class="text-danger"></span>
                                        @error('jadwal_title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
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
                                    <div class="col-12 d-flex justify-content-center mt-5 mb-3">
                                        <div class="total-count" id="totalCount"
                                            style="display: {{ $jadwal->total_number > 0 ? 'block' : 'none' }};">
                                            Total Number: <span id="selectedSum">{{ $jadwal->total_number ?? 0 }}</span>
                                        </div>
                                    </div>
                                </div>                                
                                <div class="card-footer text-center mt-3">
                                    @if (isset($jadwal) && $jadwal->id)
                                        <button class="btn btn-outline-primary" type="submit" name="action" value="update">Update</button>
                                    @else
                                        <button class="btn btn-outline-primary" type="submit" name="action" value="save">Save</button>
                                        <button class="btn btn-outline-primary" type="submit" name="action" value="update">Update</button>
                                    @endif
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
