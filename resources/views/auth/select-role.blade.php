{{-- resources/views/auth/select-role.blade.php --}}
@extends('layout.auth-layout')

@section('title')
    Select Role
@endsection

@section('login-section')
    {{-- Original Login Section (blurred background) --}}
    <div class="col-lg-6 form-contentbox blur-background">
        <div class="form-container">
            <form class="app-form rounded-control">
                <div class="row">
                    <div class="col-12">
                        <div class="mb-5 text-center text-lg-start">
                            <h2 class="text-primary-dark f-w-600">Welcome To axelit! </h2>
                            <p>Sign in with your data that you entered during your registration</p>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="mb-3">
                            <a class="btn btn-light-primary w-100" href="{{url('login')}}" role="button">Sign In</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Role Selection Modal --}}
    <div class="modal fade show d-block" id="roleModal" tabindex="-1" aria-labelledby="roleModalLabel" aria-modal="true"
        role="dialog" style="background-color: rgba(255,255,255,0.3);">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('store.role') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="roleModalLabel">Select Your Role</h5>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="role_id">Choose Role:</label>
                        <select name="role_id" id="role_id" class="form-control mt-2">
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Continue</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('css')

    <style>
        .blur-background {
            filter: blur(5px);
            pointer-events: none;
            user-select: none;
        }

        .modal-backdrop {
            display: none !important;
        }

        .modal {
            z-index: 1050;
        }
    </style>

@endsection