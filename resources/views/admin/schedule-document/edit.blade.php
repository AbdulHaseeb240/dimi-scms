@extends('layout.master')

@section('title', 'Schedule Document Form')
@section('heading', 'Schedule Document Edit')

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
                <a href="{{ route('schedule-document.index') }}" class="btn btn-outline-primary b-r-22">List View</a>
            </div>
        </div>
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if ($documents)
                    <form action="{{ route('schedule-document.update', $documents->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div id="language-message-container">
                            @php $index = 0; @endphp
                            @foreach ($documents->translations as $translation)
                            <div class="language-message-row row mt-3" data-index="{{ $index }}" data-translation-id="{{ $translation->id }}">
                                <div class="col-md-3">
                                    <label class="form-label" for="language_{{ $index }}">Language:</label>
                                    <select name="language[]" id="language_{{ $index }}" class="form-select language-selection">
                                        <option value="">Select Language</option>
                                        @foreach($languages as $k => $lang)
                                        <option value="{{$lang['lang']}}" {{ $lang['lang'] == $translation->language ? 'selected' : '' }}>{{$lang['name']}}</option>
                                        @endforeach
                                    </select>
                                    <!-- Language Error -->
                                    <span class="text-danger error-message" id="language_error_{{ $index }}">
                                        @error('language.' . $index) {{ $message }} @enderror
                                    </span>
                                </div>
                                <div class="col-md-8 message-inputs" style="display: {{ $translation->language ? 'block' : 'none' }};">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="title_{{ $index }}" class="form-label">Title</label>
                                            <input type="text" class="form-control max-length-255" maxlength="255" id="title_{{ $index }}" name="title[]" placeholder="Enter Title..." value="{{ old('title.' . $index, $translation->title) }}">
                                            <small class="char-count text-muted">255 characters remaining</small>
                                            <!-- Title Error -->
                                            <span class="text-danger error-message" id="title_error_{{ $index }}">
                                                @error('title.' . $index) {{ $message }} @enderror
                                            </span>
                                        </div>
                                        @if ($loop->first)
                                        <div class="col-md-6">
                                            <label for="file_{{ $index }}" class="form-label">File</label>
                                            <input type="file" class="form-control" id="file_{{ $index }}" name="file" placeholder="Enter file..." value="{{ old( $documents->file) }}">
                                            <!-- File Error -->
                                            <span class="text-danger error-message" id="file_error_{{ $index }}">
                                                @error('file') {{ $message }} @enderror
                                            </span>
                                            <!-- Image Preview -->
                                            <div class="mt-2">
                                                <img src="{{ asset( $documents->file) }}"
                                                    alt="Document Image"
                                                    style="max-width: 150px; border: 1px solid #ddd; padding: 4px; border-radius: 6px;">
                                            </div>
                                        </div>

                                        @endif
                                    </div>
                                </div>
                                @if (!$loop->first)
                                <div class="col-md-1 align-self-end">
                                    <span class="btn btn-sm btn-outline-danger remove-row" data-id="{{ $translation->id }}">
                                        <i class="ti ti-trash"></i>
                                    </span>
                                </div>
                                @endif
                            </div>
                            @php $index++; @endphp
                            @endforeach
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-12">
                                <button type="button" class="btn btn-outline-primary add-more">Add More <i class="ti ti-plus"></i></button>
                            </div>
                        </div>

                        <div class="card-body main-switch main-switch-color switch-unchecked switch_border">
                            <div class="switch-primary switch-unchecked-primary switch-border-primary my-3">
                                <input type="hidden" name="is_enable" value="0">
                                <input class="toggle m-3" id="is_enable" type="checkbox" name="is_enable" value="1" {{ $documents->is_enable ? 'checked' : '' }}>
                                <label for="is_enable" style="font-size: 15px;">Enable</label>
                                @error('is_enable')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-center mb-3">
                            <button type="submit" id="updateButton" class="btn btn-outline-primary">Update</button>
                        </div>
                    </form>
                    @else
                    <div class="alert alert-danger">Training record not found.</div>
                    @endif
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
<script src="{{ asset('js/schedule-document/edit.js') }}"></script>
@endsection