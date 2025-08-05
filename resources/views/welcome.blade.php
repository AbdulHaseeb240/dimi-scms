@extends('layout.master')

@section('title', 'Welcome Message Create')
@section('heading', 'Welcome Message Create')

@section('main-content')
    <main>
        <div class="container-fluid">
            @include('partials.breadcrumb')
            <div class="col-12">
                <div class="card">
                    <div class="card-header mb-3 d-flex justify-content-between align-items-center">
                        <h5>Welcome Message Create</h5>
                    </div>
                    <div class="card-body">
                        <form class="app-form rounded-control row g-3" action="{{ route('welcome-message.store') }}"
                            method="POST" enctype="multipart/form-data" id="welcomeMessageForm">
                            @csrf
                            <div id="language-message-container">
                                @php
                                    $index = 0;
                                @endphp

                                @forelse($existingMessages as $key => $detail)
                                    <div class="language-message-row row mt-5" data-index="{{ $index }}">
                                        <div class="col-md-3">
                                            <label class="form-label">Language:</label>
                                            <select name="messages[{{ $index }}][language]"
                                                class="form-select language-selection">
                                                <option value="">Select Language</option>
                                                @foreach ($languages as $language)
                                                    <option value="{{ $language['code'] }}" @selected($detail->language == $language['code'])>
                                                        {{ $language['name'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('messages.' . $index . '.language')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="col-md-8 message-textarea">
                                            <label class="form-label">Message</label>
                                            <textarea class="form-control" name="messages[{{ $index }}][message]" rows="4">{{ $detail->message }}</textarea>
                                            @error('messages.' . $index . '.message')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        @if ($index > 0)
                                            <div class="col-md-1 align-self-end">
                                                <button type="button" class="btn btn-sm btn-outline-danger remove-row">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                    @php $index++; @endphp
                                @empty
                                    <div class="language-message-row row mt-5" data-index="0">
                                        <div class="col-md-3">
                                            <label class="form-label">Language:</label>
                                            <select name="messages[0][language]" class="form-select language-selection">
                                                <option value="">Select Language</option>
                                                @foreach ($languages as $language)
                                                    <option value="{{ $language['code'] }}">
                                                        {{ $language['name'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-8 message-textarea" style="display: none;">
                                            <label class="form-label">Message</label>
                                            <textarea class="form-control" name="messages[0][message]" rows="4"></textarea>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <button type="button" class="btn btn-outline-primary add-more">Add More <i
                                            class="ti ti-plus"></i></button>
                                </div>
                            </div>
                            <div class="row mb-3 mt-5">
                                <div class="col-sm-8 col-lg-8">
                                    <label for="image" class="form-label">Image Upload</label>
                                    <input class="form-control" type="file" id="image" name="image"
                                        accept="image/*">
                                    @error('image')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                    @if ($welcomeMessages->isNotEmpty() && $welcomeMessages->first()->image_path)
                                        <p class="mt-2">Current Image:
                                            <img src="{{ asset($welcomeMessages->first()->image_path) }}"
                                                alt="Current Image" width="100">
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <div class="card-body main-switch main-switch-color switch-unchecked switch_border">
                                <div class="switch-primary switch-unchecked-primary switch-border-primary my-3">
                                    <input type="hidden" name="is_enable" value="0">
                                    <input class="toggle m-3" id="is_enable" type="checkbox" name="is_enable" value="1"
                                        {{ old('is_enable', $welcomeMessages->isNotEmpty() ? $welcomeMessages->first()->is_enable : 0) == 1 ? 'checked' : '' }}>
                                    <label for="is_enable" style="font-size: 15px;">Enable</label>
                                    @error('is_enable')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="d-flex justify-content-center">
                                <button type="submit" class="btn btn-outline-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
<script>
    const availableLanguages = @json($languages);
</script>

@section('script')
    <script src="{{ asset('js/welcome-message/create.js') }}"></script>
@endsection
