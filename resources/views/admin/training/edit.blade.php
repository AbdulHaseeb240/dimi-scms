@extends('layout.master')

@section('title', 'Training Form')
@section('heading', 'Training Edit')

@section('css')
<style>
    /* Responsive adjustments for breadcrumb and button */
    @media (max-width: 767.98px) {
        .breadcrumb-button-row .col-12:not(:last-child) {
            margin-bottom: 0.5rem;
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
                    @if ($training)
                    <form id="trainingForm" method="POST" action="{{ route('training.update', $training->id) }}" class="app-form rounded-control row g-3" accept-charset="UTF-8">
                        @csrf
                        @method('PUT')

                        <div id="language-message-container">
                            @php $index = 0; @endphp
                            @foreach ($training->translations as $translation)
                            <div class="language-message-row row" data-index="{{ $index }}" data-translation-id="{{ $translation->id }}">
                                <div class="col-md-3">
                                    <label class="form-label" for="language_{{ $index }}">Language:</label>
                                    <select name="language[]" id="language_{{ $index }}" class="form-select language-selection" readonly>
                                        <option value="">Select Language</option>
                                        <option value="en" {{ $translation->language == 'en' ? 'selected' : '' }}>English</option>
                                        <option value="ur" {{ $translation->language == 'ur' ? 'selected' : '' }}>Urdu</option>
                                    </select>
                                    @error('language.' . $index)
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-5">
                                        <label for="title_{{ $index }}" class="form-label">Title</label>
                                        <input type="text" class="form-control" id="title_{{ $index }}"   name="title[]"
                                            placeholder="Enter Title..."
                                            value="{{ old('translations.' . $index . '.title', $translation->title) }}">
                                        @error('translations.' . $index . '.title')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    @if ($loop->first)
                                        <div class="col-md-3">
                                            <label for="link_{{ $index }}" class="form-label">Link</label>
                                            <input type="text" class="form-control" id="link_{{ $index }}"   name="link"
                                            placeholder="Enter Link..." value="{{ old('translations.' . $index . '.link', $training->link) }}">
                                            @error('translations.' . $index . '.link')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    @endif
                                    @if (!$loop->first)
                                        <div class="col-md-1 align-self-end">
                                            <span class="btn btn-sm btn-danger remove-row" data-id="{{ $translation->id }}"
                                                style="display: none;">
                                                <i class="ti ti-trash"></i>
                                            </span>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-8 message-inputs" style="display: {{ $translation->language ? 'block' : 'none' }};">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="title_{{ $index }}" class="form-label">Title</label>
                                            <input type="text" class="form-control" id="title_{{ $index }}" name="title[]" placeholder="Enter Title..." value="{{ old('title.' . $index, $translation->title) }}" readonly>
                                            <span class="text-danger error-message" id="title_error_{{ $index }}"></span>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="link_{{ $index }}" class="form-label">Link</label>
                                            <input type="text" class="form-control" id="link_{{ $index }}" name="link[]" placeholder="Enter Link (e.g., YouTube URL)..." value="{{ old('link.' . $index, $translation->link ?? $training->link) }}" readonly>
                                            <span class="text-danger error-message" id="link_error_{{ $index }}"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-1 align-self-end">
                                    <span class="btn btn-sm btn-outline-danger remove-row" data-id="{{ $translation->id }}">
                                        <i class="ti ti-trash"></i>
                                    </span>
                                </div>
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
                                <input class="toggle m-3" id="is_enable" type="checkbox" name="is_enable" value="1" {{ $training->is_enable ? 'checked' : '' }}>
                                <label for="is_enable" style="font-size: 15px;">Enable</label>
                                @error('is_enable')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-center mb-3">
                            <button type="submit" class="btn btn-outline-primary">Update</button>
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
<script src="{{ asset('js/training/edit.js') }}"></script>
@endsection
