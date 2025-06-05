@extends('layout.master')

@section('title', 'Training Create')
@section('heading', 'Training Create')

@section('main-content')
    <main>
        <div class="container-fluid">
            @include('partials.breadcrumb')
            <div class="col-12">
                <div class="card">
                    <div class="card-header mt-10">
                        <div class="row">
                            <div class="col-md-4">
                                <h5>Training Create</h5>
                            </div>
                            @can('training-list')
                                <div class="col-md-8 text-end">
                                    <a href="{{ route('training.index') }}" class="btn btn-primary">List</a>

                                </div>
                            @endcan
                        </div>
                    </div>
                    <div class="card-body">
                        <form class="app-form rounded-control row g-3" action="{{ route('training.store') }}" method="POST"
                            id="trainingForm">
                            @csrf
                            <div id="language-message-container">
                                @php
                                    $index = 0;
                                @endphp
                                <div class="language-message-row row mt-5" data-index="0">
                                    <div class="col-md-3">
                                        <label class="form-label" for="language_selection_0">Language:</label>
                                        <select name="language[]" id="language_selection_0"
                                            class="form-select language-selection">
                                            <option value="">Select Language</option>
                                            <option value="en">English</option>
                                            <option value="ur">Urdu</option>
                                        </select>
                                        @error('messages.0.language')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <span class="text-danger error-message" id="language_error_0"></span>
                                    </div>
                                    <div class="col-md-8 message-inputs" style="display: none;">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label for="title_0" class="form-label">Title</label>
                                                <input type="text" class="form-control" id="title_0" name="title[]"
                                                    placeholder="Enter Title...">
                                                <span class="text-danger error-message" id="title_error_0"></span>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="link_0" class="form-label">Link</label>
                                                <input type="text" class="form-control" id="link_0" name="link"
                                                    placeholder="Enter Link (e.g., YouTube URL)...">
                                                <span class="text-danger error-message" id="link_error_0"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @php $index = 1; @endphp
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <button type="button" class="btn btn-primary add-more">Add More <i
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
                                <button type="submit" class="btn btn-outline-primary px-5">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('script')
    <script src="{{ asset('js/training/create.js') }}"></script>
@endsection