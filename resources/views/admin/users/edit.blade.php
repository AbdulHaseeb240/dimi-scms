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
                                <div class="row">
                                    <!-- Username -->
                                    <div class="col-md-3">
                                        <label class="form-label" for="username">Username</label><br>
                                        <input class="form-control" value="{{ $data['user']->username }}"
                                            placeholder="Account Title" readonly disabled>
                                    </div>

                                    <!-- Account Title -->
                                    <div class="col-md-3">
                                        <label class="col-form-label pt-0" for="account_title">Account Title</label>
                                        <input class="form-control account_title" id="account_title" name="account_title"
                                            type="text" value="{{ $data['user']->account_title }}"
                                            aria-describedby="account_title Help" placeholder="Account Title" required>
                                        <div class="invalid-feedback">Please Enter a Title.</div>
                                    </div>

                                    <!-- Buttons -->
                                    <div class="col-md-6 d-flex align-items-end">
                                        <div class="w-100">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <button type="button" class="btn btn-outline-primary btn-sm w-100"
                                                        id="addPermission">Add Permission</button>
                                                </div>
                                                @can('user-update')
                                                    <div class="col-md-4">
                                                        <button type="button" class="btn btn-outline-primary btn-sm w-100"
                                                            id="add_rukne_shura">Add Rukne Shura</button>
                                                    </div>
                                                @endcan
                                                @can('user-update')
                                                    <div class="col-md-4">
                                                        <button type="submit" class="btn btn-outline-primary btn-sm b-r-22 w-100"
                                                            id="update">Update</button>
                                                    </div>
                                                @endcan
                                            </div>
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
                                                        @foreach($perm->country_id as $cId)
                                                            <span class="badge bg-primary">{{ collect($countries)->firstWhere('id', $cId)['name'] ?? $cId }}</span>
                                                        @endforeach
                                                    @elseif(!empty($perm->country_id))
                                                        <span>{{ collect($countries)->firstWhere('id', $perm->country_id)['name'] ?? $perm->country_id }}</span>
                                                    @else
                                                        <span>N/A</span>
                                                    @endif
                                                   </td>
                                                   <td><span class="client-name" data-id='@json($perm->client_id)' data-index="{{ $index }}"></span></td>
                                                    
                                                    <td>
                                                        <span class="role-name" data-id="{{ $perm->role_id }}"
                                                            data-index="{{ $index }}">

                                                        </span>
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
                                                    <td><span class="department-name" data-id='@json($perm->user_dept_id)' data-index="{{ $index }}"></span></td>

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

        // function fetchAndReplaceNames() {
        //     const countryElement = document.querySelector('.country-name');
        //     const clientElement = document.querySelector('.client-name');
        //     const roleElement = document.querySelector('.role-name');
        //     const departmentElement = document.querySelector('.department-name');
        //     const levelElement = document.querySelector('.level-name');

        //     const countryId = countryElement ? countryElement.dataset.id : null;
        //     const clientId = clientElement ? clientElement.dataset.id : null;
        //     const roleId = roleElement ? roleElement.dataset.id : null;
        //     const departmentId = departmentElement ? departmentElement.dataset.id : null;

        //     const levelId = levelElement ? levelElement.dataset.id : null;


        //     if (!countryId) {
        //         console.error("No country ID found.");
        //         return;
        //     }

        //     Promise.all([
        //         // GET clients
        //         fetch(`{{ route('clients') }}?countryId=${countryId}`, {
        //             headers: {
        //                 'Content-Type': 'application/json',
        //                 'X-CSRF-TOKEN': '{{ csrf_token() }}'
        //             }
        //         }).then(res => res.json()),

        //         // POST roles
        //         fetch(`{{ route('roles.clients_roles') }}`, {
        //             method: 'POST',
        //             headers: {
        //                 'Content-Type': 'application/json',
        //                 'X-CSRF-TOKEN': '{{ csrf_token() }}'
        //             },
        //             body: JSON.stringify({
        //                 clientId: clientId,
        //             })
        //         }).then(res => res.json()),

        //         // GET departments
        //         fetch(`{{ route('client.departments') }}`)
        //             .then(res => res.json()),

        //         // GET levels
        //         fetch(`{{ route('hier.levels') }}?clientId=${clientId}`, {
        //             headers: {
        //                 'Content-Type': 'application/json',
        //                 'X-CSRF-TOKEN': '{{ csrf_token() }}'
        //             }
        //         }).then(res => res.json()),

        //         fetch(`{{ route('users.fetchHierarchyName') }}`, {
        //             method: 'POST',
        //             headers: {
        //                 'Content-Type': 'application/json',
        //                 'X-CSRF-TOKEN': '{{ csrf_token() }}'
        //             },
        //             body: JSON.stringify({
        //                 id: "{{ @$perm->id }}",
        //                 users: @json(@$perm) // ✅ No quotes here!
        //             })
        //         })
        //             .then(res => res.json())
        //             .then(res => {
        //                 console.log('res:', res);
        //                 // Handle response here
        //             })
        //             .catch(err => console.error('Fetch error:', err))


        //     ])
        //         .then(([clients, roles, departments, levels, fetchHierarchyName]) => {
        //             console.log(fetchHierarchyName);

        //             // --- Clients ---
        //             let clientsList = [];
        //             if (Array.isArray(clients)) {
        //                 clientsList = clients;
        //             } else if (Array.isArray(clients.data)) {
        //                 clientsList = clients.data;
        //             } else if (typeof clients === 'object') {
        //                 clientsList = Object.values(clients);
        //             }

        //             document.querySelectorAll('.client-name').forEach(span => {
        //                 const id = span.dataset.id;
        //                 const name = clientsList[1][id] ?? '';
        //                 span.textContent = name;
        //             });

        //             // --- Roles ---
        //             const rolesList = Array.isArray(roles.data) ? roles.data : [];

        //             document.querySelectorAll('.role-name').forEach(span => {
        //                 const id = span.dataset.id;
        //                 const role = rolesList.find(r => r.id == id);
        //                 span.textContent = role ? role.name : '';
        //             });


        //             // --- Departments ---

        //             const departmentsArray = Array.isArray(departments.data) ? departments.data : Object.values(departments.data ?? {});
        //             document.querySelectorAll('.department-name').forEach(span => {
        //                 const id = span.dataset.id;
        //                 const name = departmentsArray[id] ?? '';
        //                 span.textContent = name;
        //             });

        //             // --- Levels ---
        //             const levelsArray = Array.isArray(levels.data) ? levels.data : Object.values(levels.data ?? {});

        //             document.querySelectorAll('.level-name').forEach(span => {
        //                 const id = span.dataset.id;
        //                 const name = levelsArray.find(item => item.id == id)?.hl_name ?? '';
        //                 span.textContent = name;
        //             });


        //         })
        //         .catch(err => {
        //             console.error('Error fetching entity names:', err);
        //         });
        // }
               
        function fetchAndReplaceNames() {
    // --- Collect all spans ---
    const countryElements = document.querySelectorAll('.country-name');
    const clientElements = document.querySelectorAll('.client-name');
    const roleElements = document.querySelectorAll('.role-name');
    const departmentElements = document.querySelectorAll('.department-name');
    const levelElements = document.querySelectorAll('.level-name');

    // --- Collect all IDs ---
    let countryIds = Array.from(countryElements).map(e => e.dataset.id).filter(Boolean);
    let clientIds = Array.from(clientElements).map(e => e.dataset.id).filter(Boolean);
    let departmentIds = Array.from(departmentElements).map(e => e.dataset.id).filter(Boolean);
    let levelIds = Array.from(levelElements).map(e => e.dataset.id).filter(Boolean);
    console.log(clientIds);
    if (countryIds.length === 0) {
        console.error("No country IDs found.");
        return;
    }

    Promise.all([
        // GET clients by country
        fetch(`{{ route('clients') }}?countryId=${countryIds.join(',')}`, {
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        }).then(res => res.json()),

        // POST roles
        fetch(`{{ route('roles.clients_roles') }}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ clientId: clientIds })
        }).then(res => res.json()),

        // GET departments
        fetch(`{{ route('client.departments') }}`, {
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        }).then(res => res.json()),

        // GET levels
        fetch(`{{ route('hier.levels') }}?clientId=${clientIds.join(',')}`, {
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        }).then(res => res.json()),

    ])
    .then(([clients, roles, departments, levels]) => {
        // --- Clients ---
        const clientsList = Array.isArray(clients.data) ? clients.data : Object.values(clients.data ?? {});
        clientElements.forEach(span => {
            let ids = JSON.parse(span.dataset.id);
            if (!Array.isArray(ids)) ids = [ids];
            span.innerHTML = ids.map(id => {
                const client = clientsList.find(c => c.id == id);
                return `<span class="badge bg-info">${client ? client.name : id}</span>`;
            }).join(' ');
        });

        // --- Departments ---
        const departmentsList = Array.isArray(departments.data) ? departments.data : Object.values(departments.data ?? {});
        departmentElements.forEach(span => {
            let ids = JSON.parse(span.dataset.id);
            if (!Array.isArray(ids)) ids = [ids];
            span.innerHTML = ids.map(id => {
                const dept = departmentsList.find(d => d.id == id);
                return `<span class="badge bg-success">${dept ? dept.dept_name : id}</span>`;
            }).join(' ');
        });

        // --- Roles ---
        const rolesList = Array.isArray(roles.data) ? roles.data : [];
        roleElements.forEach(span => {
            const id = span.dataset.id;
            const role = rolesList.find(r => r.id == id);
            span.textContent = role ? role.name : '';
        });

        // --- Levels ---
        const levelsList = Array.isArray(levels.data) ? levels.data : Object.values(levels.data ?? {});
        levelElements.forEach(span => {
            const id = span.dataset.id;
            const level = levelsList.find(l => l.id == id);
            span.textContent = level ? level.hl_name : '';
        });
    })
    .catch(err => console.error('Error fetching entity names:', err));
}
    </script>

    <script src="{{asset('js/users/edit.js')}}"></script>

@endsection