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
                                    $existingMessages = App\Models\WelcomeMessage::all();
                                    $index = 0;
                                @endphp
                                @if ($existingMessages->isNotEmpty())
                                    @foreach ($existingMessages as $key => $message)
                                        <div class="language-message-row row mt-5" data-index="{{ $key }}">
                                            <div class="col-md-3">
                                                <label class="form-label"
                                                    for="language_selection_{{ $key }}">Language:</label>
                                                <select name="messages[{{ $key }}][language]"
                                                    id="language_selection_{{ $key }}"
                                                    class="form-select language-selection">
                                                    <option value="">Select Language</option>
                                                    <option value="en"
                                                        {{ old('messages.' . $key . '.language', $message->language) == 'en' ? 'selected' : '' }}>
                                                        English</option>
                                                    <option value="ur"
                                                        {{ old('messages.' . $key . '.language', $message->language) == 'ur' ? 'selected' : '' }}>
                                                        Urdu</option>
                                                </select>
                                                @error('messages.' . $key . '.language')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                                <span class="text-danger error-message"
                                                    id="language_error_{{ $key }}"></span>
                                            </div>
                                            <div class="col-md-8 message-textarea"
                                                style="{{ old('messages.' . $key . '.language', $message->language) ? '' : 'display: none;' }}">
                                                <label for="message_{{ $key }}" class="form-label">Message</label>
                                                <textarea class="form-control" id="message_{{ $key }}" name="messages[{{ $key }}][message]"
                                                    placeholder="Write Your Message..." rows="4">{{ old('messages.' . $key . '.message', $message->message) }}</textarea>
                                                @error('messages.' . $key . '.message')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                                <span class="text-danger error-message"
                                                    id="message_error_{{ $key }}"></span>
                                            </div>
                                            @if ($key > 0)
                                                <div class="col-md-1 align-self-end">
                                                    <span class="btn btn-sm btn-danger remove-row"
                                                        style="{{ old('messages.' . $key . '.language', $message->language) ? '' : 'display: none;' }}">
                                                        <i class="ti ti-trash"></i>
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                    @php $index = $existingMessages->count(); @endphp
                                @else
                                    <div class="language-message-row row mt-5" data-index="0">
                                        <div class="col-md-3">
                                            <label class="form-label" for="language_selection_0">Language:</label>
                                            <select name="messages[0][language]" id="language_selection_0"
                                                class="form-select language-selection">
                                                <option value="">Select Language</option>
                                                <option value="en"
                                                    {{ old('messages.0.language') == 'en' ? 'selected' : '' }}>English
                                                </option>
                                                <option value="ur"
                                                    {{ old('messages.0.language') == 'ur' ? 'selected' : '' }}>Urdu
                                                </option>
                                            </select>
                                            @error('messages.0.language')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            <span class="text-danger error-message" id="language_error_0"></span>
                                        </div>
                                        <div class="col-md-8 message-textarea"
                                            style="{{ old('messages.0.language') ? '' : 'display: none;' }}">
                                            <label for="message_0" class="form-label">Message</label>
                                            <textarea class="form-control" id="message_0" name="messages[0][message]" placeholder="Write Your Message..."
                                                rows="4">{{ old('messages.0.message') }}</textarea>
                                            @error('messages.0.message')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                            <span class="text-danger error-message" id="message_error_0"></span>
                                        </div>
                                    </div>
                                    @php $index = 1; @endphp
                                @endif
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <button type="button" class="btn btn-primary add-more">Add More <i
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
                                    @if ($existingMessages->isNotEmpty() && $existingMessages->first()->image_path)
                                        <p class="mt-2">Current Image:
                                            <img src="{{ asset($existingMessages->first()->image_path) }}"
                                                alt="Current Image" width="100">
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <div class="card-body main-switch main-switch-color switch-unchecked switch_border">
                                <div class="switch-primary switch-unchecked-primary switch-border-primary my-3">
                                    <input type="hidden" name="is_enable" value="0">
                                    <input class="toggle m-3" id="is_enable" type="checkbox" name="is_enable" value="1"
                                        {{ old('is_enable', $existingMessages->isNotEmpty() ? $existingMessages->first()->is_enable : 1) == 1 ? 'checked' : '' }}>
                                    <label for="is_enable" style="font-size: 15px;">Enable</label>
                                    @error('is_enable')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="d-flex justify-content-center mb-3">
                                <button type="submit" class="btn btn-light-primary b-r-22 px-4">Save <i
                                        class="ti ti-chevrons-right animate__animated animate__fadeOutRight animate__infinite animate===_fast"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('script')
    <script src="{{ asset('js/welcome-message/create.js') }}"></script>
@endsection
