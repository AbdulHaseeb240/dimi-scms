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
        <form method="POST" action="{{ route('store.role') }}" id="roleSelectionForm" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="roleModalLabel">Select Your Role</h5>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="role_id">Choose Role:</label>
                    <div style="position: relative;">
                        <i class="ti ti-user user-icon"></i>

                        <select name="role_id" id="role_id" class="form-control mt-2" required>
                            @php
                            // Get the active role from session
                            $activeRoleId = session('active_role_id');
                            $userRoleLevel = session('user_role_levels') ?? [];
                            $roleSelection = $userRoleLevel['user_type'] ?? '';
                            @endphp
                            
                            @foreach($data['header_roles'] as $role)
                            @php
                            $pivot = $role->pivot;
                            $org_hier_level_id = $pivot->org_hier_level_id ?? '';
                            $client_id = $pivot->client_id ?? '';
                            $country_id = $pivot->country_id ?? '';
                            $user_type = $pivot->role_selection ?? '';
	                    
			                $user_dept_id = $pivot->user_dept_id ?? '';
                            @endphp
                            @php
                            $org_hier_level_id = $role->pivot->org_hier_level_id;
                            $role_id = $role->id;

                            $matchedPerm = collect($data['authUserPerms'])->first(function($perm) use ($org_hier_level_id, $role_id) {
                            return $perm->org_hier_level_id == $org_hier_level_id && $perm->role_id == $role_id;
                            });

                            $hierarchy = $matchedPerm->hierarchy_name ?? '';
                            $client_id = $matchedPerm->client_id ?? '';
                            $country_id = $matchedPerm->country_id ?? '';
                            $user_type = $user_type ?? '';
                            
                            // Check if this is the currently active role
                            $isSelected = ($role_id == $activeRoleId && $user_type == $roleSelection);
                            @endphp

                            <option value="{{ $role->id }}"
                                data-org-hier-level-id="{{ $org_hier_level_id }}"
                                data-client-id="{{ $client_id }}"
                                data-country-id="{{ $country_id }}"
                                data-user-type="{{ $user_type }}"
                                data-user-dept-id="{{ $user_dept_id }}"
                                {{ $isSelected ? 'selected' : '' }}>
                                {{ $role->name }} 
                                @if(!empty($pivot->role_selection) || !empty($hierarchy))
                                    @if(!empty($pivot->role_selection))
                                        ({{ $pivot->role_selection }})
                                    @endif
                                    @if(!empty($pivot->role_selection) && !empty($hierarchy))
                                        -
                                    @endif
                                    @if(!empty($hierarchy))
                                        ({{ $hierarchy }})
                                    @endif
                                @endif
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
@section('auth-scripts')

<script>
    $('#roleSelectionForm').on('submit', function(e) {
        e.preventDefault();

        const selected = $('#role_id option:selected');

        const formData = {
            _token: '{{ csrf_token() }}',
            role_id: $('#role_id').val(),
            org_hier_level_id: selected.data('org-hier-level-id'),
            client_id: selected.data('client-id'),
            country_id: selected.data('country-id'),
            user_type: selected.data('user-type'),
            user_dept_id: selected.data('user-dept-id')
        };
        $.ajax({
            url: '{{ route("store.role") }}',
            type: 'POST',
            data: formData,
            success: function(response) {
                // ✅ Success — you can redirect or show a message
                console.log(response);
                window.location.href = response.redirect_url ?? '/dashboard'; // optional
            },
            error: function(xhr) {
                console.error(xhr.responseText);
            }
        });
    });
    
    // Auto-focus on the select dropdown when modal opens
    $(document).ready(function() {
        $('#role_id').focus();
    });
</script>
@endsection

@endsection
