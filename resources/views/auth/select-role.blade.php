@extends('layout.auth-layout')

@section('title', 'Select Role')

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

        .img-fluid {
            height: 565px;
        }

        .modal-dialog {
            max-width: 700px;
            /* ya 80%, jo chahiye */
        }
    </style>

@endsection

@section('login-section')
    {{-- Original Login Section (blurred background) --}}
    <div class="row sign-in-content-bg blur-background">
        <div class="col-lg-12 image-contentbox d-none d-lg-block">
            <div class="form-container ">
                <div class="signup-bg-img">
                    <img alt="" class="img-fluid" src="{{ asset('images/01.jpg') }}">
                </div>
            </div>
        </div>

    </div>

    {{-- Role Selection Modal --}}
    <div class="modal fade show d-block" id="roleModal" tabindex="-1" aria-labelledby="roleModalLabel" aria-modal="true"
        role="dialog" style="background-color: rgba(255,255,255,0.3);">
        <div class="modal-dialog modal-dialog-centered modal-lg"> <!-- 👈 Added modal-lg here -->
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
                    <button type="submit" class="btn btn-light-primary b-r-22">Continue <i class="ti ti-chevrons-right animate__animated animate__fadeOutRight  animate__infinite animate__fast"></i></button>
                </div>
            </form>
        </div>
    </div>

@endsection