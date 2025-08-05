@extends('layout.master')

@section('title', 'Training Create')
@section('heading', 'Training Create')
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
                <a href="{{ route('training.index') }}" class="btn btn-outline-primary b-r-22">List View</a>
            </div>
        </div>
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form class="app-form rounded-control row g-3" action="{{ route('training.store') }}" method="POST"
                        id="trainingForm" onsubmit="return true;">
                        @csrf
                        <div id="language-message-container">
                            @php
                            $index = 0;
                            @endphp

                            <div class="language-message-row row" data-index="0">
                                <div class="col-md-3">
                                    <label class="form-label" for="language_selection_0">Language:</label>
                                    <select name="language[]" id="language_selection_0"
                                        class="form-select language-selection">
                                        <option value="">Select Language</option>
                                        @foreach($languages as $k => $lang)
                                        <option value="{{$lang['lang']}}" {{ old('language.0') == $lang['lang'] ? 'selected' : '' }}>{{$lang['name']}}</option>
                                        @endforeach
                                    </select>
                                    @error('messages.0.language')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                    <span class="text-danger error-message"></span> <!-- language -->
                                </div>
                                <div class="col-md-8 message-inputs" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="title_0" class="form-label">Title</label>
                                            <input type="text" class="form-control max-length-255" id="title_0" maxlength="255" name="title[]"
                                                placeholder="Enter Title..." value="{{ old('title.0') }}">
                                            <small class="char-count text-muted">255 characters remaining</small>
                                            <span class="text-danger error-message"></span> <!-- title -->

                                        </div>
                                        <div class="col-md-6">
                                            <label for="link_0" class="form-label">Link</label>
                                            <input type="text" class="form-control" id="link_0" name="link"
                                                placeholder="Enter Link (e.g., YouTube URL)..." value="{{ old('link') }}">
                                            <span class="text-danger error-message"></span> <!-- link -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @php $index = 1; @endphp
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <button type="button" class="btn btn-outline-primary add-more">Add More <i
                                        class="ti ti-plus"></i></button>
                            </div>
                        </div>
                        <div class="card-body main-switch main-switch-color switch-unchecked switch_border">
                            <div class="switch-primary switch-unchecked-primary switch-border-primary my-3">
                                <input type="hidden" name="is_enable" value="0">
                                <input class="toggle m-3" id="is_enable" type="checkbox" name="is_enable" value="1"
                                    checked>
                                <label for="is_enable" style="font-size: 15px;">Enable</label>
                                @error('is_enable')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="d-flex justify-content-center mb-3">
                            <button type="submit" id="submitBtn" class="btn btn-outline-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@section('script')

<script>
    window.AppRoutes = {
        getLanguages: "{{ route('getLanguages') }}",
    };
</script>
<script src="{{ asset('js/training/create.js') }}"></script>
@endsection