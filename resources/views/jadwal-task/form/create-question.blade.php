@extends('layout.master')

@section('title', 'Question Entry Form')
@section('heading', 'Question Entry Form')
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
                    <a href="{{ route('question.index') }}" class="btn btn-outline-primary b-r-22">List View</a>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="{{ route('question.store') }}" id="questionForm" class="app-form rounded-control row g-3 needs-validation" novalidate>
                            @csrf
                            <div class="col-md-12">
                                <label class="form-label">Question</label>
                                <input class="form-control" id="validationCustom01" name="question" required type="text" value="{{ old('question') }}" placeholder="Question">
                                @error('question')
                                    <div class="invalid-feedback d-block">
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                                <div class="invalid-feedback client-error">Please enter the question.</div>
                                <div class="invalid-feedback server-error d-block"></div>
                            </div>
                            <div class="col-12 d-flex justify-content-center">
                                <button class="btn btn-outline-primary b-r-22" type="submit">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
@section('script')
    <script src="{{ asset('js/jadwal-task/create-question.js') }}"></script>
@endsection