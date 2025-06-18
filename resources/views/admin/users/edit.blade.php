    @extends('layout.master')

@section('title', 'Users List')
@section('heading', 'User Edit')
@section('css')
/* Responsive adjustments for breadcrumb and button */
@media (max-width: 767.98px) {
        .breadcrumb-button-row .col-12:not(:last-child) {
            margin-bottom: 0.5rem;
        }
    }
@endsection

@section('main-content')
    <main>
        <div class="container-fluid">
            <!-- Breadcrumb and Button Row -->
        <div class="row align-items-center mb-3 breadcrumb-button-row">
            <div class="col-12 col-md-auto">
                @include('partials.breadcrumb')
            </div>
            <div class="col-12 col-md text-md-end">
                <a href="{{ route('users.index') }}" class="btn btn-outline-primary b-r-22">List View</a>
            </div>
        </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <form id="userEditForm" method="POST" action="{{ route('users.update', $data['user']->id) }}"
                                class="app-form rounded-control row g-3 needs-validation" enctype="multipart/form-data"
                                novalidate>
                                @csrf
                                @method('PATCH')
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label" for="username">Username</label><br>
                                        <input class="form-control" value="{{ $data['user']->username }}"
                                            placeholder="Account Title" required readonly disabled>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="col-form-label pt-0" for="account_title">Account Title</label>
                                        <input class="form-control" id="account_title" name="account_title" type="text"
                                            value="{{ $data['user']->account_title }}" aria-describedby="account_titleHelp"
                                            placeholder="Account Title" required>
                                        <div class="valid-feedback">Looks good!</div>
                                        <div class="invalid-feedback">Please Enter a Title.</div>
                                    </div>
                                    <div class="col-md-4">
                                        <button type="button" class="btn btn-outline-primary mt-4" id="addPermission">Add Permission</button>
                                    </div>
                                </div>
                                <div id="permissionsContainer">
                                    @foreach($data['authUserPerms'] as $index => $perm)
                                        <div class="permission-set row g-3 mt-3" data-index="{{ $index }}">
                                            <input type="hidden" name="permissions[{{ $index }}][hierarchy_details]" class="hierarchy-details" value="{{ json_encode($perm->hierarchy_details ?? []) }}">
                                             <div class="col-md-3">
                                                <label for="pms_country_id_{{ $index }}" class="form-label">Country:</label>
                                                <select name="permissions[{{ $index }}][pms_country_id]" id="pms_country_id_{{ $index }}"
                                                    class="form-select select2-icons" onchange="loadClients({{$index}})" required>
                                                    <option value="" disabled {{ !$perm->country_id ? 'selected' : '' }}>Select Country</option>
                                                    @if (isset($countries) && is_array($countries))
                                                        @foreach ($countries as $country)
                                                            <option value="{{ $country['id'] }}"
                                                                {{ $perm->country_id == $country['id'] ? 'selected' : '' }}>
                                                                {{ $country['name'] }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                <div class="invalid-feedback">Please select a valid country.</div>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="client_id_{{ $index }}" class="form-label">Client:</label>
                                                <select name="permissions[{{ $index }}][client_id]" data-selected_id="{{ $perm->client_id }}" id="client_id_{{ $index }}"
                                                    class="form-select select2-icons" onchange="loadHierarchyLevels({{$index}})" required>
                                                    <option value="" disabled selected>Select Client</option>
                                                </select>
                                                <div class="invalid-feedback">Please select a valid client.</div>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label" for="role_{{ $index }}">Role</label>
                                                <select name="permissions[{{ $index }}][role]" data-selected_id="{{ $perm->role_id }}" id="role_{{ $index }}" class="form-select role">
                                                </select>
                                                <div class="valid-feedback">Looks good!</div>
                                                <div class="invalid-feedback">Please select a valid role.</div>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label" for="role_selection_{{ $index }}">Selection:</label>
                                                <select name="permissions[{{ $index }}][role_selection]" id="role_selection_{{ $index }}"
                                                    class="form-select" onchange="toggleDropdowns({{$index}})" required>
                                                    <option value="" disabled {{ !$perm->user_type ? 'selected' : '' }}>Select Role</option>
                                                    @if (isset($selections) && is_array($selections))
                                                        @foreach ($selections as $selection)
                                                            <option value="{{ $selection }}"
                                                                {{ $perm->user_type == $selection ? 'selected' : '' }}>
                                                                {{ $selection }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                <div class="invalid-feedback">Please select a valid role.</div>
                                            </div>
                                           
                                          
                                            <div class="col-md-3" id="department_container_{{ $index }}">
                                                <label for="department_id_{{ $index }}" class="form-label">Department:</label>
                                                <select name="permissions[{{ $index }}][department_id]" data-selected_id="{{ $perm->user_dept_id }}" id="department_id_{{ $index }}"
                                                    class="form-select select2-icons">
                                                    <option value="" disabled selected>Select Department</option>
                                                </select>
                                                <div class="invalid-feedback">Please select a valid department.</div>
                                            </div>
                                            <div class="row g-3" id="hierarchyRow_{{ $index }}">
                                                <div class="col-md-3" id="level_container_{{ $index }}">
                                                    <label class="form-label" for="level_{{ $index }}">Level:</label>
                                                    <select name="permissions[{{ $index }}][level]" id="level_{{ $index }}"
                                                        class="form-select select2-icons" data-selected_id="{{ $perm->org_hier_level_id }}" onchange="loadDependentHierarchies({{$index}})" required>
                                                        <option value="" disabled selected>Select Level</option>
                                                    </select>
                                                    <div class="invalid-feedback">Please select a valid level.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <button type="button" class="btn btn-outline-danger remove-permission" data-role_id="{{ $perm->role_id }}" data-id="{{ $perm->id }}" data-index="{{ $index }}">Remove</button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @can('user-update')
                                    <div class="col-12 text-center">
                                        <button class="btn btn-outline-primary b-r-22" type="submit">Update</button>
                                    </div>
                                @endcan
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('script')
    <script src="{{asset('assets/vendor/select/select2.min.js')}}"></script>
    <script src="{{asset('assets/js/select.js')}}"></script>
    <script src="{{asset('assets/js/formvalidation.js')}}"></script>
    <script src="{{asset('js/users/edit.js')}}"></script>
    <script>
        window.AppRoutes = {
            clients: "{{ route('clients') }}",
            clients_roles: "{{ route('roles.clients_roles') }}",
            clientDepartments: "{{ route('client.departments') }}",
            hierarchyLevels: "{{ route('hier.levels') }}",
            orgHierarchyDetail: "{{ route('org.hier.detail') }}",
            users_remove_permissions: "{{ route('users.users_remove_permissions') }}",
            
        };
        window.AppRoles = @json($data['roles']);
        window.AppSelections = @json($selections);
        window.AppCountries = @json($countries);
    </script>
@endsection
