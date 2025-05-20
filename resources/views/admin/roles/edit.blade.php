@extends('layout.master')

@section('title', 'Role Form')
@section('heading', 'Role Create')
@section('css')
@endsection

@section('main-content')
    <main>
        <div class="container-fluid">
            <!-- Breadcrumb start -->
            @include('partials.breadcrumb')
            <!-- Breadcrumb end -->

            <!-- Data Table start -->
            <div class="row">
                <!-- Default Datatable start -->
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                        <form id="form" method="POST" action="{{ route('roles.update', $role->id) }}" class="needs-validation">
                                @csrf
                                @method('PATCH')
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label" for="role_name">Role Name</label>
                                        <input class="form-control" id="role_name" name="role_name" type="text"
                                            placeholder="Role Name" required readonly value="{{ $role->name }}">
                                        <div class="valid-feedback">Looks good!</div>
                                        <div class="invalid-feedback">Please enter a role name.</div>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="client_id" class="form-label">Client:</label>
                                        <select name="client_id" disabled id="client_id" class="form-select"
                                            onchange="loadHierarchyLevels()">
                                            <option value="">Select Client</option>
                                        </select>
                                        <span class="text-danger error-message" id="client_id_error"></span>
                                        @error('client_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-md-4" id="department_container">
                                        <label for="department_id" class="form-label">Department:</label>
                                        <select name="department_id" disabled id="department_id" class="form-select"
                                            onchange="clearSearchResults()">
                                            <option value="">Select Department</option>
                                        </select>
                                        <span class="text-danger error-message" id="department_id_error"></span>
                                        @error('department_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="accordion app-accordion accordion-secondary mt-3" id="permissionAccordion">
                                    @foreach($permission as $parent)
                                        <div class="accordion-item mb-2">
                                            <div class="accordion-header d-flex align-items-center justify-content-between px-3 py-2">
                                                <div class="form-check m-0">
                                                    <input type="checkbox"
                                                        class="form-check-input parent-checkbox"
                                                        value="{{ $parent->id }}"
                                                        data-parent="{{ $parent->id }}"
                                                        name="permission[]"
                                                        {{ in_array($parent->id, $rolePermissions) ? 'checked' : '' }}>
                                                    <label class="form-check-label fw-semibold">{{ $parent->name }}</label>
                                                </div>

                                                @if($parent->children->count())
                                                    <button class="btn btn-sm btn-light" type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#collapse{{ $parent->id }}"
                                                        aria-expanded="false"
                                                        aria-controls="collapse{{ $parent->id }}">
                                                        <i class="fa-solid fa-angle-down fa-fw"></i>
                                                    </button>
                                                @endif
                                            </div>

                                            @if($parent->children->count())
                                                <div id="collapse{{ $parent->id }}" class="accordion-collapse collapse"
                                                    data-bs-parent="#permissionAccordion">
                                                    <div class="accordion-body">
                                                        @foreach ($parent->children as $child)
                                                            <div class="form-check ms-3">
                                                                <input class="form-check-input child-checkbox"
                                                                    type="checkbox"
                                                                    name="permission[]"
                                                                    value="{{ $child->id }}"
                                                                    data-parent="{{ $parent->id }}"
                                                                    {{ in_array($child->id, $rolePermissions) ? 'checked' : '' }}>
                                                                <label class="form-check-label">{{ $child->name }}</label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>

                                @can('role-update')
                                    <div class="card-footer text-center mt-3">
                                        <button class="btn btn-light-primary b-r-22" type="submit">Update <i class="ti ti-chevrons-right animate__animated animate__fadeOutRight  animate__infinite animate__fast"></i></button>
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
    <script src="{{ asset('assets/js/formvalidation.js') }}"></script>
   <script>
    window.AppRoutes = {
        client_id: <?php echo json_encode($role['client_id']); ?>,
        department_id: <?php echo json_encode($role['department_id']); ?>
    };
</script>
    <script src="{{ asset('js/roles/edit.js') }}"></script>

@endsection