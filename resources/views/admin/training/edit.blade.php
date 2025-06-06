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

                            <div id="language-message-container">
                                @php
                                $index = 0;
                                @endphp
                                @foreach ($training->translations as $index => $translation)
                                <div class="language-message-row row mt-5" data-index="0">
                                    <div class="col-md-3">
                                        <label class="form-label" for="language_{{ $index }}">Language:</label>
                                        <select readonly  name="language[]"
                                            id="language_{{ $index }}" class="form-select language-selection">
                                            <option value="en" {{ $translation->language == 'en' ? 'selected' : ''
                                                }}>English</option>
                                            <option value="ur" {{ $translation->language == 'ur' ? 'selected' : ''
                                                }}>Urdu</option>
                                            <!-- Add more language options here -->
                                        </select>
                                        @error('translations.' . $index . '.language')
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
                                @endforeach
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <button type="button" class="btn btn-primary add-more">Add More <i
                                            class="ti ti-plus"></i></button>
                                </div>
                            </div>
                            <div class="col-sm-6 col-xxl-4 mt-3">
                                <div class="card equal-card">
                                    <div class="card-body main-switch main-switch-color switch-unchecked switch_border">
                                        <div class="switch-primary switch-unchecked-primary switch-border-primary my-3">
                                            <input type="hidden" name="is_enable" value="0">
                                            <input class="toggle" id="is_enable" name="is_enable" value="1" {{
                                                $training->is_enable == 1 ? 'checked' : '' }} type="checkbox">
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
<script src="{{ asset('js/training/edit.js') }}"></script>
@endsection