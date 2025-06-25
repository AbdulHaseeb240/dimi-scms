@extends('layout.master')

@section('title', 'Role Form')
@section('heading', 'Role Create')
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
                    <a href="{{ route('roles.index') }}" class="btn btn-outline-primary b-r-22">List View</a>
                </div>
            </div>

            <!-- Data Table start -->
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <form id="form" method="post" action="{{ route('roles.store') }}"
                            class="app-form rounded-control row g-3 needs-validation" novalidate>
                            @csrf

                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label" for="role_name">Role Name</label>
                                    <input class="form-control" id="role_name" name="role_name" type="text"
                                        placeholder="Role Name" required>
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please enter a role name.</div>
                                </div>
                                <div class="col-md-3">
                                    <label for="pms_country_id" class="form-label">Country:</label>
                                    <select name="pms_country_id" id="pms_country_id" class="form-select select2-icons"
                                        onchange="loadClients()">
                                        <option value="">Select Country</option>
                                        @if (isset($countries) && is_array($countries))
                                            @foreach ($countries as $country)
                                                <option value="{{ $country['id'] }}">
                                                    {{ $country['name'] }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <span class="text-danger error-message" id="pms_country_id_error"></span>
                                    @error('pms_country_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <label for="client_id" class="form-label">Client:</label>
                                    <select name="client_id" id="client_id" class="form-select select2-icons"
                                        onchange="loadHierarchyLevels()">
                                        <option value="">Select Client</option>
                                    </select>
                                    <span class="text-danger error-message" id="client_id_error"></span>
                                    @error('client_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-3" id="department_container">
                                    <label for="department_id" class="form-label">Department:</label>
                                    <select name="department_id" id="department_id" class="form-select select2-icons"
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

                                        <div
                                            class="accordion-header d-flex align-items-center justify-content-between px-3 py-2">
                                            <div class="form-check m-0">
                                                <input type="checkbox" class="form-check-input parent-checkbox"
                                                    value="{{ $parent->id }}" data-parent="{{ $parent->id }}"
                                                    name="permission[]">
                                                <label class="form-check-label fw-semibold">{{ $parent->name }}</label>
                                            </div>

                                            @if($parent->children->count())
                                                <button class="btn btn-outline-primary b-r-22" type="button" data-bs-toggle="collapse"
                                                    data-bs-target="#collapse{{ $parent->id }}" aria-expanded="false"
                                                    aria-controls="collapse{{ $parent->id }}">
                                                    <i class="fa-solid fa-angle-down fa-fw"></i>
                                                </button>
                                            @endif
                                        </div>


                                        @if($parent->children->count())
                                            <div id="collapse{{ $parent->id }}" class="accordion-collapse collapse"
                                                data-bs-parent="#permissionAccordion">
                                                <div class="accordion-body">
                                                    @foreach($parent->children as $child)
                                                        <div class="form-check ms-3">
                                                            <input class="form-check-input child-checkbox" type="checkbox"
                                                                name="permission[]" value="{{ $child->id }}"
                                                                data-parent="{{ $parent->id }}">
                                                            <label class="form-check-label">{{ $child->name }}</label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif

                                    </div>
                                @endforeach
                            </div>
                            @can('role-store')
                                <div class="card-footer text-center mt-3">
                                    <button class="btn btn-outline-primary b-r-22" type="submit">Save</button>
                                </div>
                            @endcan
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </main>

@endsection

@section('script')
    <script src="{{ asset('js/roles/create.js') }}"></script>

@endsection