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
                        @php
                        $activeRoleId = session('active_role_id');
                        $userRoleLevel = session('user_role_levels') ?? [];
                        $roleSelection = $userRoleLevel['user_type'] ?? '';
                        $lastHierarchyId = null;
                        if (!empty($userRoleLevel['hierarchy_details'])) {
                            $lastHierarchy = $userRoleLevel['hierarchy_details'][count($userRoleLevel['hierarchy_details']) - 1];
                            $lastHierarchyId = $lastHierarchy['org_hier_id'] ?? null;
                        }
                        @endphp
                        <select name="role_id" id="role_id" class="form-control mt-2" required>
                            @foreach($data['authUserPerms'] as $perm)
                                @php
                                    $permHierarchy = $perm->hierarchy_details ? json_decode(json_encode($perm->hierarchy_details), true) : [];
                                    $permLastId = !empty($permHierarchy) ? $permHierarchy[count($permHierarchy) - 1]['org_hier_id'] : null;
                        
                                    $isSelected = (
                                        $perm->role_id == $activeRoleId &&
                                        $perm->user_type == $roleSelection &&
                                        $permLastId == $lastHierarchyId
                                    );
                        
                                    // Safe fallback for orgHierId attribute
                                    $orgHierId = null;
                                    if (!empty($perm->hierarchy_details)) {
                                        foreach ($perm->hierarchy_details as $detail) {
                                            if (isset($detail['org_hier_level_id']) && $detail['org_hier_level_id'] == $perm->org_hier_level_id) {
                                                $orgHierId = $detail['org_hier_id'];
                                                break;
                                            }
                                        }
                                    }
                                @endphp
                        
                                <option value="{{ $perm->role_id }}"
                                        data-org-hier-level-id="{{ $perm->org_hier_level_id }}"
                                        data-client-id="{{ $perm->client_id }}"
                                        data-country-id="{{ $perm->country_id }}"
                                        data-user-type="{{ $perm->user_type }}"
                                        data-user-dept-id="{{ $perm->user_dept_id }}"
                                        data-org-hd-id="{{ $orgHierId }}"
                                        {{ $isSelected ? 'selected' : '' }}>
                                    {{ $perm->role->role_name }}
                                    @if(!empty($perm->user_type))
                                        ({{ $perm->user_type }})
                                    @endif
                                    @if(!empty($perm->user_type) && !empty($perm->hierarchy_name))
                                        -
                                    @endif
                                    @if(!empty($perm->hierarchy_name))
                                        ({{ $perm->hierarchy_name }})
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
            user_dept_id: selected.data('user-dept-id'),
            org_hd_id : selected.data('org-hd-id'),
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
