@extends('layout.master')

@section('title', 'Users Edit')
@section('heading', 'User Edit')
@section('css')
    <style>
        [dir="rtl"] .breadcrumb-button-row .text-md-end {
            text-align: end !important;
            /* Force left-align in RTL */
            justify-content: flex-start;
            /* Ensure flex content aligns left */
        }

        /* Responsive adjustments */
        @media (max-width: 767.98px) {
            .breadcrumb-button-row .col-12:not(:last-child) {
                margin-bottom: 0.5rem;
            }

            /* Ensure button alignment on mobile */
            .breadcrumb-button-row .text-md-end {
                text-align: end;
                /* Maintain alignment */
            }
        }
        /* Buttons group alignment */
        .d-flex.gap-2.flex-wrap button {
            min-width: 140px;
        }

        /* Mobile: stack buttons nicely */
        @media (max-width: 767.98px) {
            .d-flex.gap-2.flex-wrap {
                justify-content: center !important;
            }
            .d-flex.gap-2.flex-wrap button {
                width: 100%;
            }
        }
    </style>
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
                                <div class="row g-3 align-items-end">
                                    <!-- Username -->
                                    <div class="col-lg-3 col-md-4 col-sm-6">
                                        <label class="form-label" for="username">Username</label>
                                        <input class="form-control" value="{{ $data['user']->username }}" placeholder="Account Title" readonly disabled>
                                    </div>
                                    <!-- Account Title -->
                                    <div class="col-lg-3 col-md-4 col-sm-6">
                                        <label class="form-label" for="account_title">Account Title</label>
                                        <input class="form-control account_title" id="account_title" name="account_title" type="text"
                                            value="{{ $data['user']->account_title }}" placeholder="Account Title" required>
                                        <div class="invalid-feedback">Please Enter a Title.</div>
                                    </div>
                                    <!-- Buttons Group -->
                                    <div class="col-lg-6 col-md-12">
                                        <div class="d-flex flex-wrap gap-2 justify-content-lg-end justify-content-md-start justify-content-center">
                                            <button type="button" class="btn btn-outline-primary flex-fill" id="addPermission">
                                                Add Permission
                                            </button>

                                            @can('user-update')
                                                <button type="submit" class="btn btn-outline-primary b-r-22 flex-fill" id="update">
                                                    Update
                                                </button>
                                            @endcan
                                            @if(env('KEYCLOAK_ADMIN_ID') == Auth::user()->keycloak_id)
                                                <button type="button" class="btn btn-outline-primary flex-fill" id="add_rukne_shura">
                                                    Add Rukne Shura
                                                </button>
                                            @endcan
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive" id="permissionsContainer">
                                    <table class="table table-bordered table-striped align-middle mb-0 mt-4">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Country</th>
                                                <th>Client</th>
                                                <th>Role</th>
                                                <th>Responsibilities</th>
                                                <th>Department</th>
                                                <th>Hierarchy Details</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($data['authUserPerms'] as $index => $perm)
                                                <tr>
                                                    <!-- <input type="hidden"
                                                        value="{{ json_encode($perm->hierarchy_details ?? []) }}"> -->
                                                        <input type="hidden" value='{!! json_encode($perm->hierarchy_details ?? []) !!}'>

                                                    <td>{{ $index + 1 }}</td>

                                                 
                                                    <td>
                                                    @if(is_array($perm->country_id))
                                                        @php
                                                            $countryNames = collect($perm->country_id)
                                                                ->map(function($cId) use ($countries) {
                                                                    return collect($countries)->firstWhere('id', $cId)['name'] ?? $cId;
                                                                })
                                                                ->implode(', ');
                                                        @endphp
                                                        <span class="country-name" data-index="{{ $index }}" data-country-id="{{ implode(',', $perm->country_id) }}">
                                                            {{ $countryNames }}
                                                        </span>
                                                    @elseif(!empty($perm->country_id))
                                                        <span class="country-name" data-index="{{ $index }}" data-country-id="{{ $perm->country_id }}">
                                                            {{ collect($countries)->firstWhere('id', $perm->country_id)['name'] ?? $perm->country_id }}
                                                        </span>
                                                    @else
                                                        <span>N/A</span>
                                                    @endif
                                                   </td>
                                                   <td>
                                                    @if(is_array($perm->client_id))
                                                        {!! collect($perm->client_id)->map(function($cId) {
                                                            return '<span class="client-name" data-id="'.$cId.'">'.$cId.'</span>';
                                                        })->implode(', ') !!}
                                                    @elseif(!empty($perm->client_id))
                                                        <span class="client-name" data-index="{{ $index }}" data-id="{{ $perm->client_id }}">{{ $perm->client_id }}</span>
                                                    @else
                                                        N/A
                                                    @endif
                                                   </td>
                                                    
                                                    <td>
                                                    @if(is_array($perm->role_id))
                                                    {!! collect($perm->role_id)->map(function($cId) {
                                                        return '<span class="role-name" data-id="'.$cId.'">'.$cId.'</span>';
                                                    })->implode(', ') !!}
                                                    @elseif(!empty($perm->role_id))
                                                        <span class="role-name" data-id="{{ $perm->role_id }}">{{ $perm->role_id }}</span>
                                                    @else
                                                        N/A
                                                    @endif
                                                    </td>

                                                    <td class="hide" style="display: none;">
                                                        <span class="selection-name hide" data-id="{{ $perm->user_type }}"
                                                            data-index="{{ $index }}">{{ $perm->user_type }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="level-name" data-id="{{ $perm->org_hier_level_id }}"
                                                            data-index="{{ $index }}"> </span> <span>
                                                            ( {{ $perm->user_type }} )
                                                        </span>
                                                    </td>
                                                  
                                                    <td> 
                                                    @if(is_array($perm->user_dept_id))
                                                        {!! collect($perm->user_dept_id)->map(function($dId) {
                                                            return '<span class="department-name" data-index="{{ $index }}" data-id="'.$dId.'">'.$dId.'</span>';
                                                        })->implode(', ') !!}
                                                    @elseif(!empty($perm->user_dept_id))
                                                        <span class="department-name" data-index="{{ $index }}" data-id="{{ $perm->user_dept_id }}">{{ $perm->user_dept_id }}</span>
                                                    @else
                                                        N/A
                                                    @endif
                                                    </td>

                                                    <td>
                                                        {{ $perm->hierarchy_name ?? 'N/A' }}
                                                    </td>

                                                    <!-- Remove Button -->
                                                    <td>
                                                        <button type="button"
                                                            class="btn btn-light-danger icon-btn b-r-4 remove-permission"
                                                            data-user_id="{{ $userId }}" data-role_id="{{ $perm->role_id }}"
                                                            data-id="{{ $perm->id }}" data-index="{{ $index }}">
                                                            <i class="ti ti-trash text-danger"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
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
    <script>
        window.AppRoutes = {
            clients: "{{ route('clients') }}",
            clients_roles: "{{ route('roles.clients_roles') }}",
            clientDepartments: "{{ route('client.departments') }}",
            hierarchyLevels: "{{ route('hier.levels') }}",
            orgHierarchyDetail: "{{ route('org.hier.detail') }}",
            users_remove_permissions: "{{ route('users.users_remove_permissions') }}",
            multipleClientsDept : "{{ route('getMultipleClientsDepts') }}",

        };
        window.AppRoles = @json($data['roles']);
        window.AppSelections = @json($selections);
        window.AppCountries = @json($countries);
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            fetchAndReplaceNames();
        });

        function fetchAndReplaceNames() {
        const countryEls = document.querySelectorAll('.country-name');
        const clientEls = document.querySelectorAll('.client-name');
        const deptEls   = document.querySelectorAll('.department-name');
        const roleEls   = document.querySelectorAll('.role-name');
        const levelEls  = document.querySelectorAll('.level-name');

        // Collect IDs (may be single or multiple)
        const countryIds = [...countryEls].map(el => el.dataset.countryId);
        const clientIds  = [...clientEls].map(el => el.dataset.id);
        const deptIds    = [...deptEls].map(el => el.dataset.id);
        const roleIds    = [...roleEls].map(el => el.dataset.id);
        const levelIds   = [...levelEls].map(el => el.dataset.id);
    
        let params = new URLSearchParams();
        countryIds.forEach(id => params.append('countryId[]', id));
        params.append('isRukneShura', true);
        if (!countryIds.length && !clientIds.length && !deptIds.length) {
            console.error("No IDs found in DOM.");
            return;
        }
        Promise.all([
            // GET clients
            fetch(`{{ route('clients') }}?${params.toString()}`, {
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            }).then(res => res.json()),
            // POST roles
            fetch(`{{ route('roles.clients_roles') }}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ clientId: clientIds })
            }).then(res => res.json()),

            // GET departments
            fetch(`{{ route('client.departments') }}`).then(res => res.json()),

            // GET levels
            fetch(`{{ route('hier.levels') }}?clientId=${clientIds.join(',')}`, {
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            }).then(res => res.json())
        ])
        .then(([clients, roles, departments, levels]) => {
            console.log(roles,clientIds);
            // --- Clients ---
            let clientMap = clients?.data ?? '';
            document.querySelectorAll('.client-name').forEach(span => {
                const id = span.dataset.id;
                const name = clientMap[id] ?? '';
                span.textContent = name;
            });

            // --- Departments ---
            let deptMap = departments?.data ?? {};
            document.querySelectorAll('.department-name').forEach(span => {
                const id = span.dataset.id;
                const name = deptMap[id] ?? '';
                span.textContent = name;
            });

            // --- Roles ---
            let rolesList = Array.isArray(roles?.data) ? roles.data : [];
            document.querySelectorAll('.role-name').forEach(span => {
                const id = span.dataset.id;
                const found = rolesList.find(item => item.id == id);
                span.textContent = found ? found.name : '';
            });

            // --- Levels ---
            let levelsList = Array.isArray(levels?.data) ? levels.data : Object.values(levels?.data ?? {});
            document.querySelectorAll('.level-name').forEach(span => {
                const id = span.dataset.id;
                const found = levelsList.find(item => item.id == id);
                span.textContent = found ? found.hl_name : '';
            });
        })
        .catch(err => {
            console.error("Error in fetchAndReplaceNames:", err);
        });
        }
    </script>

    <script src="{{asset('js/users/edit.js')}}"></script>

@endsection