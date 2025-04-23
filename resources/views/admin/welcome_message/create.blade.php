@extends('layout.master')

@section('title')
    Add Welcome Message
@endsection

@section('main-content')
    <main>
        <div class="container-fluid">
            <!-- Success Message -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Error Message -->
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex flex-column gap-2 mt-5">
                        <h5>Welcome Message</h5>
                    </div>
                    <div class="card-body">
                        <form class="app-form rounded-control row g-3" action="{{ route('welcome.message.store') }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Message Textarea -->
                            <div class="row mb-3 mt-5">
                                <div class="col-sm-8 col-lg-8">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea class="form-control" id="message" name="message" placeholder="Write Your Message..." rows="4"
                                        required>{{ old('message', $welcomeMessage->message) }}</textarea>
                                    @error('message')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Image Upload -->
                            <div class="row mb-3">
                                <div class="col-sm-8 col-lg-8">
                                    <label for="image" class="form-label">Image Upload</label>
                                    <input class="form-control" type="file" id="image" name="image" required
                                        accept="image/*">
                                    @error('image')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                    @if ($welcomeMessage && $welcomeMessage->image_path)
                                        <p class="mt-2">Current Image:
                                            <img src="{{ asset('storage/' . $welcomeMessage->image_path) }}"
                                                alt="Current Image" width="100">
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="card-body main-switch main-switch-color switch-unchecked switch_border">
                                <div class="switch-info switch-unchecked-info switch-border-info my-3">
                                    <input type="hidden" name="is_enable" value="0">
                                    <input class="toggle m-3" id="is_enable" type="checkbox" name="is_enable" value="1"
                                        {{ old('is_enable', $welcomeMessage->is_enable ?? 1) == 1 ? 'checked' : '' }}>
                                    <label for="is_enable" style="font-size: 15px;">Enable</label>
                                    @error('is_enable')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-flex justify-content-center mb-3">
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
