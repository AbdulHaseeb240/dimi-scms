        @extends('layout.master')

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
                                        <button type="button" class="btn btn-primary mt-4" id="addPermission">Add Permission</button>
                                    </div>
                                </div>
                                <div id="permissionsContainer">
                                    @foreach($data['user']->roles as $index => $role)
                                        <div class="permission-set row g-3 mt-3" data-index="{{ $index }}">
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
                                                                {{ $country['name'] }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                <div class="invalid-feedback">Please select a valid country.</div>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="client_id_{{ $index }}" class="form-label">Client:</label>
                                                <select name="permissions[{{ $index }}][client_id]" data-selected_id="{{  @$data['authUserPerms'][$index]['client_id'] }}" id="client_id_{{ $index }}"
                                                    class="form-select select2-icons" onchange="loadHierarchyLevels({{$index}})" required>
                                                    <option value="" disabled selected>Select Client</option>
                                                </select>
                                                <div class="invalid-feedback">Please select a valid client.</div>
                                            </div>
                                            <div class="col-md-3" id="department_container_{{ $index }}">
                                                <label for="department_id_{{ $index }}" class="form-label">Department:</label>
                                                <select name="permissions[{{ $index }}][department_id]"  data-selected_id="{{  @$data['authUserPerms'][$index]['user_dept_id'] }}" id="department_id_{{ $index }}"
                                                    class="form-select select2-icons">
                                                    <option value="" disabled selected>Select Department</option>
                                                </select>
                                                <div class="invalid-feedback">Please select a valid department.</div>
                                            </div>
                                            <div class="row g-3" id="hierarchyRow_{{ $index }}">
                                                <div class="col-md-3" id="level_container_{{ $index }}">
                                                    <label class="form-label" for="level_{{ $index }}">Level:</label>
                                                    <select name="permissions[{{ $index }}][level]" id="level_{{ $index }}"
                                                        class="form-select select2-icons"  data-selected_id="{{  @$data['authUserPerms'][$index]['org_hier_level_id'] }}" onchange="loadDependentHierarchies({{$index}})" required>
                                                        <option value="" disabled selected>Select Level</option>
                                                    </select>
                                                    <div class="invalid-feedback">Please select a valid level.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <button type="button" class="btn btn-danger remove-permission" data-index="{{ $index }}">Remove</button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @can('user-update')
                                    <div class="col-12 text-center">
                                        <button class="btn btn-light-primary b-r-22" type="submit">Update <i
                                            class="ti ti-chevrons-right animate__animated animate__fadeOutRight animate__infinite animate__fast"></i>
                                        </button>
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
            clientDepartments: "{{ route('client.departments') }}",
            hierarchyLevels: "{{ route('hier.levels') }}",
            orgHierarchyDetail: "{{ route('org.hier.detail') }}"
        };
        window.AppRoles = @json($data['roles']);
        window.AppSelections = @json($selections);
        window.AppCountries = @json($countries);
        window.Selectedhierarchy = @json($data['userRoleLevelDetail']);
    </script>
@endsection