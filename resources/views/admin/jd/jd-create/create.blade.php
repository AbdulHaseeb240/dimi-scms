@extends('layout.master')

@section('title', 'JD Create')
@section('heading', 'JD Create')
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
                                    <label class="form-label" for="jadwal_title">JD Title</label>
                                    <input class="form-control max-length-255" maxlength="255" id="jadwal_title" name="jadwal_title" type="text"
                                        required placeholder="Jadwal Title" value="{{ old('jadwal_title') }}">
                                    <small class="char-count text-muted">255 characters remaining</small>
                                    <span class="text-danger error-message" id="jadwalTitleError"></span>
                                    @error('jadwal_title')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <div class="select_info">
                                        <label class="form-label">JD task</label>
                                        @php
                                            $oldJadwal = old('jadwal');
                                        @endphp

                                        <select class="select-basic-multiple-four form-select" multiple name="jadwal[]"
                                            required>
                                        </select>


                                        <span class="text-danger error-message" id="jadwalWorkError"></span>
                                        @error('jadwal')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-8 offset-md-2 mt-5 mb-3">

                                    <div class="total-count" id="totalCount" style="display: none;">Total Number: <span
                                            id="selectedSum">0</span></div>
                                </div>
                            </div>
                            <input type="hidden" id="oldJadwalValues" value="{{ json_encode(old('jadwal', [])) }}">
                            <div class="card-footer text-center mt-3">
                                <button class="btn btn-outline-primary b-r-22" type="submit" id="saveButton">Save</button>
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
