@extends('layout.master')

@section('title', 'Jadwal Permission Entry')
@section('heading', 'Jadwal Permission Entry Form')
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
                    <a href="{{ route('jadwal-permission.index') }}" class="btn btn-outline-primary b-r-22">List View</a>
                </div>
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form class="app-form rounded-control row g-3 needs-validation" id="duplicateForm" method="POST" action="{{ route('jadwal-permission.store') }}" novalidate>
                            @csrf
                            <!-- Hidden field for duplicate_id -->
                            <input type="hidden" name="duplicate_id" value="{{ $permission->id }}">
                            <div class="row g-3 first-row">
                                <div class="col-md-3">
                                    <label class="form-label" for="role_selection">Selection:</label>
                                    <select name="role_selection" id="role_selection" class="form-select" onchange="toggleDropdowns()" required>
                                        <option value="" disabled>Select Role</option>
                                        @if (isset($selections) && is_array($selections))
                                            @foreach ($selections as $selection)
                                                <option value="{{ $selection }}" {{ $permission->role_selection == $selection ? 'selected' : '' }}>
                                                    {{ $selection }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <div class="invalid-feedback">Please select a valid role.</div>
                                </div>
                                <div class="col-md-3">
                                    <label for="pms_country_id" class="form-label">Country:</label>
                                    <select name="pms_country_id" id="pms_country_id" class="form-select select2-icons" onchange="loadClients()" required>
                                        <option value="" disabled>Select Country</option>
                                        @if (isset($countries) && is_array($countries))
                                            @foreach ($countries as $country)
                                                <option value="{{ $country['id'] }}" {{ $permission->pms_country_id == $country['id'] ? 'selected' : '' }}>
                                                    {{ $country['name'] }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <div class="invalid-feedback">Please select a valid country.</div>
                                </div>
                                <div class="col-md-3">
                                    <label for="client_id" class="form-label">Client:</label>
                                    <select name="client_id" id="client_id" class="form-select select2-icons" onchange="loadHierarchyLevels()" required>
                                        <option value="" disabled>Select Client</option>
                                    </select>
                                    <div class="invalid-feedback">Please select a valid client.</div>
                                </div>
                                <div class="col-md-3" id="department_container" style="{{ $permission->role_selection === 'Nigran' ? 'display: none;' : '' }}">
                                    <label for="department_id" class="form-label">Department:</label>
                                    <select name="department_id" id="department_id" class="form-select select2-icons">
                                        <option value="" disabled>Select Department</option>
                                    </select>
                                    <div class="invalid-feedback">Please select a valid department.</div>
                                </div>
                            </div>
                            <div class="row g-3" id="hierarchyRow">
                                <div class="col-md-3" id="level_container">
                                    <label class="form-label" for="level">Level:</label>
                                    <select name="level" id="level" class="form-select select2-icons" onchange="loadDependentHierarchies()" required>
                                        <option value="" disabled>Select Level</option>
                                    </select>
                                    <div class="invalid-feedback">Please select a valid level.</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="ad_year">AD Year</label>
                                <select name="ad_year" id="ad_year" class="form-select" required data-current-year="{{ date('Y') }}" data-selected-month="{{ $permission->ad_month }}" data-selected-year="{{ $permission->ad_year }}">
                                    <option value="" disabled>Select Year</option>
                                    @foreach (\App\Helpers\Helper::getCurrentAndNextYears() as $label)
                                        <option value="{{ $label }}" {{ $permission->ad_year == $label ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>   
                                <div class="invalid-feedback">Please select a valid year.</div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="ad_month">AD Month</label>
                                <select name="ad_month" id="ad_month" class="form-select" required>
                                    <option value="" disabled>Select Month</option>
                                    @foreach (config('constants.AD_MONTHS') as $value => $label)
                                        <option value="{{ $value }}" {{ $permission->ad_month == (string)$value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid month.</div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="jadwal_permission">Permission</label>
                                <select name="jadwal_permission" id="jadwal_permission" class="form-select" onchange="toggleReasonField()" required>
                                    <option value="" disabled>Select Option</option>
                                    @foreach (config('constants.JADWAL_PERMISSION_OPTIONS') as $value => $label)
                                        <option value="{{ $value }}" {{ $permission->jadwal_permission == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid permission.</div>
                            </div>
                            <div class="col-md-6 mt-3" id="reasonContainer" style="{{ $permission->jadwal_permission == '2' ? '' : 'display: none;' }}">
                                <label class="form-label" for="reason">Reason</label>
                                <textarea name="reason" id="reason" class="form-control" rows="3">{{ $permission->reason }}</textarea>
                                <div class="invalid-feedback">Please provide a valid reason.</div>
                            </div>
                            <div class="button-container">
                                <button class="btn btn-outline-primary" type="submit" id="saveButton">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('script')
    <script src="{{ asset('js/jadwal-permission/dublicate-permission-create.js') }}"></script>
    <script>
        window.AppRoutes = {
            clients: "{{ route('clients') }}",
            clientDepartments: "{{ route('client.departments') }}",
            hierarchyLevels: "{{ route('hier.levels') }}",
            orgHierarchyDetail: "{{ route('org.hier.detail') }}"
        };
        window.PermissionData = {
            client_id: "{{ $permission->client_id }}",
            department_id: "{{ $permission->department_id }}",
            level: "{{ $permission->level }}",
            hierarchy_levels: @json($permission->hierarchy_levels ? (is_array($permission->hierarchy_levels) ? $permission->hierarchy_levels : json_decode($permission->hierarchy_levels, true)) : [])
        };
    </script>
@endsection
