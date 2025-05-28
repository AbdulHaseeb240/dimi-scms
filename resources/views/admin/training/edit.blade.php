@extends('layout.master')

@section('title', 'Training Form')
@section('heading', 'Training Edit')
@section('css')
@endsection

@section('main-content')
    <main>
        <div class="container-fluid">
            @include('partials.breadcrumb')
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            @if ($training)
                                <form id="trainingForm" method="POST" action="{{ route('training.update', $training->id) }}"
                                    class="needs-validation" accept-charset="UTF-8">
                                    @csrf
                                    @method('PUT')

                                    <div class="row mt-5">
                                        <div class="col-md-3">
                                            <label class="form-label" for="language_selection">Language:</label>
                                            <input type="hidden" name="language" value="{{ $training->language }}">
                                            <select id="language_selection" class="form-select language-selection" disabled>
                                                <option value="{{ $training->language }}" selected>
                                                    {{ $training->language == 'en' ? 'English' : 'Urdu' }}</option>
                                            </select>
                                            @error('language')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            <span class="text-danger error-message" id="language_error"></span>
                                        </div>
                                        <div class="col-md-9">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label for="title" class="form-label">Title</label>
                                                    <input type="text" class="form-control" id="title" name="title"
                                                        placeholder="Enter Title..." value="{{ $training->title ?? '' }}">
                                                    @error('title')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                    <span class="text-danger error-message" id="title_error"></span>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="link" class="form-label">Link</label>
                                                    <input type="text" class="form-control" id="link" name="link"
                                                        placeholder="Enter Link (e.g., YouTube URL)..."
                                                        value="{{ $training->link ?? '' }}">
                                                    @error('link')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                    <span class="text-danger error-message" id="link_error"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-xxl-4 mt-3">
                                        <div class="card equal-card">
                                            <div
                                                class="card-body main-switch main-switch-color switch-unchecked switch_border">
                                                <div
                                                    class="switch-primary switch-unchecked-primary switch-border-primary my-3">
                                                    <input type="hidden" name="is_enable" value="0">
                                                    <input class="toggle" id="is_enable" name="is_enable" value="1"
                                                        {{ $training->is_enable == 1 ? 'checked' : '' }} type="checkbox">
                                                    <label class="text-dark" for="is_enable">Status</label>
                                                    @error('is_enable')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-footer text-center mt-3">
                                        <button class="btn btn-outline-primary b-r-22" type="submit">Update</button>
                                    </div>
                                </form>
                            @else
                                <div class="alert alert-danger">Training record not found.</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('script')
    {{-- <script src="{{ asset('js/training/edit.js') }}"></script> --}}
@endsection
