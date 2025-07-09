@extends('layout.auth-layout')

@section('title', 'Select Role')

@section('css')
<style>
    body {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.3), rgba(200, 200, 200, 0.2));
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .modal-backdrop {
        display: none !important;
    }

    .modal {
        z-index: 1050;
    }

    .modal-dialog {
        max-width: 450px;
        /* Smaller modal for sleek look */
        margin: 1.75rem auto;
    }

    .modal-content {
        background: rgba(255, 255, 255, 0.15);
        /* Semi-transparent background */
        backdrop-filter: blur(12px);
        /* Frosted glass effect */
        border: none;
        border-radius: 12px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: transform 0.3s ease;
    }

    .modal-content:hover {
        transform: scale(1.02);
        /* Subtle hover effect */
    }

    .modal-header {
        background: transparent;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        padding: 1.5rem;
        display: flex;
        justify-content: center;
        /* Center the heading */
    }

    .modal-title {
        font-weight: 600;
        color: #333;
        font-size: 1.5rem;
    }

    .modal-body {
        padding: 1.5rem;
    }

    .form-group {
        position: relative;
        /* For icon positioning */
    }

    .form-group label {
        font-weight: 500;
        color: #444;
    }

    .form-control {
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 8px;
        color: #333;
        transition: border-color 0.3s ease;
        padding-left: 2.5rem;
        /* Space for icon */
    }

    .form-control:focus {
        border-color: #241185;
        box-shadow: 0 0 8px rgba(0, 123, 255, 0.2);
        background: rgba(255, 255, 255, 0.3);
    }

    .user-icon {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #444;
        font-size: 1.2rem;
    }

    .modal-footer {
        border-top: none;
        padding: 1rem 1.5rem;
        display: flex;
        justify-content: center;
        /* Center the button */
    }
</style>
@endsection

@section('login-section')
<div class="modal fade show d-block" id="roleModal" tabindex="-1" aria-labelledby="roleModalLabel" aria-modal="true"
    role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('store.role') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="roleModalLabel">Select Your Role</h5>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="role_id">Choose Role:</label>
                    <div style="position: relative;">
                        <i class="ti ti-user user-icon"></i>
                        <select name="role_id" id="role_id" class="form-control mt-2">
                            @foreach($data['roles'] as $role)
                            @php
                            $org_hier_level_id = $role->pivot->org_hier_level_id;

                            // Match from authUserPerms by org_hier_level_id
                            $matchedPerm = collect($data['authUserPerms'])->first(function($perm) use ($org_hier_level_id) {
                            return $perm->org_hier_level_id == $org_hier_level_id;
                            });

                            $hierarchy = $matchedPerm->hierarchy_name ?? 'N/A';
                            @endphp
                            <option value="{{ $role->id }}" data-id="{{ $hierarchy }}">
                                {{ $role->name }} ({{ $role->pivot->role_selection }}) - ({{ $hierarchy }})
                            </option>
                            @endforeach
                        </select>


                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-outline-primary b-r-22">Continue</button>
            </div>
        </form>
    </div>
</div>
@endsection