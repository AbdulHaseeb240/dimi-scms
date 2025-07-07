    @extends('layout.master')

    @section('title', 'Users Edit')
    @section('heading', 'User Edit')
    @section('css')
    <style>
        @media (max-width: 767.98px) {
            .breadcrumb-button-row .col-12:not(:last-child) {
                margin-bottom: 0.5rem;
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
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label" for="username">Username</label><br>
                                        <input class="form-control" value="{{ $data['user']->username }}"
                                            placeholder="Account Title" required readonly disabled>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="col-form-label pt-0" for="account_title">Account Title</label>
                                        <input class="form-control" id="account_title" class="table table-bordered mt-4 account_title" type="text"
                                            value="{{ $data['user']->account_title }}" aria-describedby="account_title Help"
                                            placeholder="Account Title" required>
                                        <div class="valid-feedback">Looks good!</div>
                                        <div class="invalid-feedback">Please Enter a Title.</div>
                                    </div>
                                    <div class="col-md-4">
                                        <button type="button" class="btn btn-outline-primary mt-4" id="addPermission">Add Permission</button>
                                    </div>
                                </div>
                                <div id="permissionsContainer">
                                    <table class="table table-bordered mt-4">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Country</th>
                                                <th>Client</th>
                                                <th>Role</th>
                                                <th>Department</th>
                                                <th>Responsibilities</th>
                                                <th>details</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($data['authUserPerms'] as $index => $perm)
                                            <tr>
                                                <input type="hidden" value="{{ json_encode($perm->hierarchy_details ?? []) }}">
                                                <td>{{ $index + 1 }}</td>

                                                <td>
                                                    <span class="country-name" data-id="{{ $perm->country_id }}" data-index="{{ $index }}">{{ collect($countries)->firstWhere('id', $perm->country_id)['name'] ?? '' }}</span>
                                                </td>

                                                <td>
                                                    <span class="client-name" data-id="{{ $perm->client_id }}" data-index="{{ $index }}"></span>
                                                </td>

                                                <td>
                                                    <span class="role-name" data-id="{{ $perm->role_id }}" data-index="{{ $index }}">

                                                    </span>
                                                </td>

                                                <td class="hide" style="display: none;">
                                                    <span class="selection-name hide" data-id="{{ $perm->user_type }}" data-index="{{ $index }}">{{ $perm->user_type }}</span>
                                                </td>
                                                <td>
                                                    <span class="department-name" data-id="{{ $perm->user_dept_id }}" data-index="{{ $index }}"></span>
                                                </td>
                                                <td>
                                                    <span class="level-name" data-id="{{ $perm->org_hier_level_id }}" data-index="{{ $index }}"> </span> <span>
                                                        ( {{ $perm->user_type }} )
                                                    </span>
                                                </td>
                                                <td>
                                                    {{ $perm->hierarchy_name ?? 'N/A' }}
                                                </td>

                                                <!-- Remove Button -->
                                                <td>
                                                    <!-- Modal Trigger Button -->
                                                    <button type="button" class="btn btn-outline-primary view-permission"
                                                        data-id="{{ $perm->id }}"
                                                        data-user='@json($perm)'>
                                                        View
                                                    </button>

                                                    <button type="button" class="btn btn-outline-danger remove-permission"
                                                        data-user_id="{{ $userId }}"
                                                        data-role_id="{{ $perm->role_id }}"
                                                        data-id="{{ $perm->id }}"
                                                        data-index="{{ $index }}">
                                                        Remove
                                                    </button>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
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

    <!-- Modal -->
    <div class="modal fade" id="viewHierarchyModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Hierarchy Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive mt-3">
                        <table class="table table-bordered" id="hierarchyTable">
                            <thead>
                                <tr>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Rows will be inserted here dynamically -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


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

        };
        window.AppRoles = @json($data['roles']);
        window.AppSelections = @json($selections);
        window.AppCountries = @json($countries);
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            fetchAndReplaceNames();
        });

        function fetchAndReplaceNames() {
            const countryElement = document.querySelector('.country-name');
            const clientElement = document.querySelector('.client-name');
            const roleElement = document.querySelector('.role-name');
            const departmentElement = document.querySelector('.department-name');
            const levelElement = document.querySelector('.level-name');

            const countryId = countryElement ? countryElement.dataset.id : null;
            const clientId = clientElement ? clientElement.dataset.id : null;
            const roleId = roleElement ? roleElement.dataset.id : null;
            const departmentId = departmentElement ? departmentElement.dataset.id : null;

            const levelId = levelElement ? levelElement.dataset.id : null;


            if (!countryId) {
                console.error("No country ID found.");
                return;
            }

            Promise.all([
                    // GET clients
                    fetch(`{{ route('clients') }}?countryId=${countryId}`, {
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    }).then(res => res.json()),

                    // POST roles
                    fetch(`{{ route('roles.clients_roles') }}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            clientId: clientId,
                        })
                    }).then(res => res.json()),

                    // GET departments
                    fetch(`{{ route('client.departments') }}`)
                    .then(res => res.json()),

                    // GET levels
                    fetch(`{{ route('hier.levels') }}?clientId=${clientId}`, {
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    }).then(res => res.json()),

                    fetch(`{{ route('users.fetchHierarchyName') }}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            id: "{{ $perm->id }}",
                            users: @json($perm) // ✅ No quotes here!
                        })
                    })
                    .then(res => res.json())
                    .then(res => {
                        console.log('res:', res);
                        // Handle response here
                    })
                    .catch(err => console.error('Fetch error:', err))


                ])
                .then(([clients, roles, departments, levels, fetchHierarchyName]) => {
                    console.log(fetchHierarchyName);

                    // --- Clients ---
                    let clientsList = [];
                    if (Array.isArray(clients)) {
                        clientsList = clients;
                    } else if (Array.isArray(clients.data)) {
                        clientsList = clients.data;
                    } else if (typeof clients === 'object') {
                        clientsList = Object.values(clients);
                    }

                    document.querySelectorAll('.client-name').forEach(span => {
                        const id = span.dataset.id;
                        const name = clientsList[1][id] ?? '';
                        span.textContent = name;
                    });

                    // --- Roles ---
                    const rolesList = Array.isArray(roles.data) ? roles.data : [];

                    document.querySelectorAll('.role-name').forEach(span => {
                        const id = span.dataset.id;
                        const role = rolesList.find(r => r.id == id);
                        span.textContent = role ? role.name : '';
                    });


                    // --- Departments ---

                    const departmentsArray = Array.isArray(departments.data) ? departments.data : Object.values(departments.data ?? {});
                    document.querySelectorAll('.department-name').forEach(span => {
                        const id = span.dataset.id;
                        const name = departmentsArray[id] ?? '';
                        span.textContent = name;
                    });

                    // --- Levels ---
                    const levelsArray = Array.isArray(levels.data) ? levels.data : Object.values(levels.data ?? {});

                    document.querySelectorAll('.level-name').forEach(span => {
                        const id = span.dataset.id;
                        const name = levelsArray.find(item => item.id == id)?.hl_name ?? '';
                        span.textContent = name;
                    });


                })
                .catch(err => {
                    console.error('Error fetching entity names:', err);
                });
        }
    </script>

    <script>
        $(document).on("click", ".view-permission", function() {
            var id = $(this).data('id');
            var users = $(this).data('user');

            $.post("{{ route('users.fetchHierarchyName') }}", {
                id: id,
                users: users,
            }, function(res) {
                if (res.success) {
                    const hierarchyName = res.hierarchy_names || res.data?.hierarchy || '';
                    $(".hierarchy-details").hierarchyName;
                    let tableRow = `<tr><td>${hierarchyName}</td></tr>`;

                    // Clear previous rows if needed
                    $('#hierarchyTable tbody').html(tableRow);
                } else {
                    $('#hierarchyTable tbody').html('<tr><td colspan="2">No data found</td></tr>');
                }

            })
            $('#viewHierarchyModal').modal('show');
        });
    </script>


    <script src="{{asset('js/users/edit.js')}}"></script>

    @endsection