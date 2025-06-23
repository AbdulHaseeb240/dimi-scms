@extends('layout.master')

@section('title', 'Edit Jadwal Permission')
@section('heading', 'Edit Jadwal Permission Form')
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
                        <form class="app-form rounded-control row g-3 needs-validation" id="editForm" method="POST" action="{{ route('jadwal-permission.update', $permission->id) }}" novalidate>
                            @csrf
                            @method('PUT')
                            <div class="row g-3 first-row">
                                <div class="col-md-3">
                                    <label class="form-label">Selection:</label>
                                    <p class="form-control-static">{{ $permission->role_selection }}</p>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Country:</label>
                                    <p class="form-control-static">{{ $countryName }}</p>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Client:</label>
                                    <p class="form-control-static">{{ $clientName }}</p>
                                </div>
                                <div class="col-md-3" id="department_container" style="{{ $permission->role_selection === 'Nigran' ? 'display: none;' : '' }}">
                                    <label class="form-label">Department:</label>
                                    <p class="form-control-static">{{ $departmentName }}</p>
                                </div>
                            </div>
                            <div class="row g-3" id="hierarchyRow">
                                <div class="col-md-3">
                                    <label class="form-label">Level:</label>
                                    <p class="form-control-static">{{ $levelName }}</p>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Hierarchy:</label>
                                    <p class="form-control-static">{{ $hierarchyNames }}</p>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">AD Month:</label>
                                    <p class="form-control-static">{{ config('constants.AD_MONTHS.' . $permission->ad_month, '') }}</p>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">AD Year:</label>
                                    <p class="form-control-static">{{ $permission->ad_year }}</p>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label" for="jadwal_permission">Permission:</label>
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
                                    <label class="form-label" for="reason">Reason:</label>
                                    <textarea name="reason" id="reason" class="form-control" rows="3">{{ $permission->reason }}</textarea>
                                    <div class="invalid-feedback">Please provide a valid reason.</div>
                                </div>
                            </div>
                            <div class="button-container">
                                <button class="btn btn-outline-primary" type="submit" id="saveButton">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('script')
<script src="{{ asset('js/jadwal-permission/edit.js') }}"></script>
@endsection