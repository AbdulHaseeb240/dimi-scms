<<<<<<< HEAD
    @extends('layout.master')
=======
        @extends('layout.master')
>>>>>>> 7e49159 (set user hierarchy and role  hierarchy)

@section('title', 'Users List')
@section('heading', 'User Edit')
@section('css')
    <link href="{{asset('assets/vendor/select/select2.min.css')}}" rel="stylesheet" type="text/css">
@endsection

@section('main-content')
    <main>
        <div class="container-fluid">
            @include('partials.breadcrumb')
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <form id="userEditForm" method="POST" action="{{ route('users.update', $data['user']->id) }}"
                                class="app-form rounded-control row g-3 needs-validation" enctype="multipart/form-data"
                                novalidate>
                                @csrf
                                @method('PATCH')
                                <div class="row">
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
<<<<<<< HEAD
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
=======
                                            <div class="col-md-3">
                                                <label class="form-label" for="role_{{ $index }}">Role</label>
                                                <select name="permissions[{{ $index }}][role]" id="role_{{ $index }}" class="form-select role">
                                                    @foreach($data['roles'] as $key => $val)
                                                        <option value="{{ $key }}" {{ $role->id == $key ? 'selected' : '' }}>
                                                            {{ $val }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <div class="valid-feedback">Looks good!</div>
                                                <div class="invalid-feedback">Please select a valid role.</div>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label" for="role_selection_{{ $index }}">Selection:</label>
                                                <select name="permissions[{{ $index }}][role_selection]" id="role_selection_{{ $index }}"
                                                    class="form-select" onchange="toggleDropdowns({{$index}})" required>
                                                    <option value="" disabled selected>Select Role</option>
                                                    @if (isset($selections) && is_array($selections))
                                                        @foreach ($selections as $selection)
                                                            <option value="{{ $selection }}"
                                                                {{ old("permissions.$index.role_selection", $data['authUserPerms'][$index]['user_type'] ?? '') == $selection ? 'selected' : '' }}>
                                                                {{ $selection }}
                                                            </option>

                                                        @endforeach
                                                    @endif
                                                </select>
                                                <div class="invalid-feedback">Please select a valid role.</div>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="pms_country_id_{{ $index }}" class="form-label">Country:</label>
                                                <select name="permissions[{{ $index }}][pms_country_id]" id="pms_country_id_{{ $index }}"
                                                    class="form-select select2-icons" onchange="loadClients({{$index}})" required>
                                                    <option value="" disabled selected>Select Country</option>
                                                    @if (isset($countries) && is_array($countries))
                                                        @foreach ($countries as $country)
                                                            <option value="{{ $country['id'] }}"
                                                                {{ old("permissions.$index.pms_country_id", $data['authUserPerms'][$index]['country_id'] ?? '') == $country['id'] ? 'selected' : '' }}>
>>>>>>> 7e49159 (set user hierarchy and role  hierarchy)
                                                                {{ $country['name'] }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                <div class="invalid-feedback">Please select a valid country.</div>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="client_id_{{ $index }}" class="form-label">Client:</label>
<<<<<<< HEAD
                                                <select name="permissions[{{ $index }}][client_id]" data-selected_id="{{ $perm->client_id }}" id="client_id_{{ $index }}"
=======
                                                <select name="permissions[{{ $index }}][client_id]" data-selected_id="{{  @$data['authUserPerms'][$index]['client_id'] }}" id="client_id_{{ $index }}"
>>>>>>> 7e49159 (set user hierarchy and role  hierarchy)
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
<<<<<<< HEAD
                                                <select name="permissions[{{ $index }}][department_id]" data-selected_id="{{ $perm->user_dept_id }}" id="department_id_{{ $index }}"
=======
                                                <select name="permissions[{{ $index }}][department_id]"  data-selected_id="{{  @$data['authUserPerms'][$index]['user_dept_id'] }}" id="department_id_{{ $index }}"
>>>>>>> 7e49159 (set user hierarchy and role  hierarchy)
                                                    class="form-select select2-icons">
                                                    <option value="" disabled selected>Select Department</option>
                                                </select>
                                                <div class="invalid-feedback">Please select a valid department.</div>
                                            </div>
                                            <div class="row g-3" id="hierarchyRow_{{ $index }}">
                                                <div class="col-md-3" id="level_container_{{ $index }}">
                                                    <label class="form-label" for="level_{{ $index }}">Level:</label>
                                                    <select name="permissions[{{ $index }}][level]" id="level_{{ $index }}"
<<<<<<< HEAD
                                                        class="form-select select2-icons" data-selected_id="{{ $perm->org_hier_level_id }}" onchange="loadDependentHierarchies({{$index}})" required>
=======
                                                        class="form-select select2-icons"  data-selected_id="{{  @$data['authUserPerms'][$index]['org_hier_level_id'] }}" onchange="loadDependentHierarchies({{$index}})" required>
>>>>>>> 7e49159 (set user hierarchy and role  hierarchy)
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
        window.Selectedhierarchy = @json($data['userRoleLevelDetail']);
    </script>
@endsection