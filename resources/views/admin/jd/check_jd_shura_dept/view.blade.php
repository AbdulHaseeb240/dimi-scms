@extends('layout.master')

@section('title', 'JD Check Rukne Shura')
@section('heading', 'JD Check Rukne Shura')
<style>
    /* Responsive adjustments for breadcrumb and button */
    @media (max-width: 767.98px) {
        .breadcrumb-button-row .col-12:not(:last-child) {
            margin-bottom: 0.5rem;
        }
    }
    .select2-results__option.hide-above-level {
        display: none !important;
    }
</style>
@section('main-content')
<main>
    <div class="container-fluid">
        <div id="validationError" class="alert alert-danger alert-dismissible fade show d-none mt-2" role="alert">
            <span id="validationErrorMessage"></span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <!-- Breadcrumb and Button Row -->
        <div class="row align-items-center mb-3 breadcrumb-button-row">
            <div class="col-12 col-md-auto">
                @include('partials.breadcrumb')
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form class="app-form rounded-control row g-3" id="searchForms" method="POST"
                        action="{{ route('search.selected_jd_shura_dept') }}">
                        @csrf
                        <div class="row g-3 first-row">
                            <div class="col-md-6">
                                <label class="form-label" for="year">Year:</label>
                                <select class="form-select " id="year" name="year">
                                    <option value="" disabled>Select Year</option>
                                </select>
                                <span class="text-danger error-message" id="year_error"></span>
                                @error('year')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="month">Month:</label>
                                <select class="form-select select2-icons" id="month" name="month">
                                    <option value="" disabled>Select Month</option>
                                </select>
                                <span class="text-danger error-message" id="month_error"></span>
                                @error('month')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        @if (in_array(session('user_role_levels.role_id'), [RUKNE_SHURA, NIGRAN_RUKNE_SHURA, OVERSEAS]))
                        @include('admin.custom.get_shura_wise_hierarchy_data')
                        @endif
                        

                        <div class="row g-3 second-row ">
                            <div style="margin-top:40px jdTableBody">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped" id="jdTable">
                                        <thead>
                                            <tr>
                                                <th>JD Name</th>
                                            </tr>
                                        </thead>
                                        <tbody id="jdTableBody">
                                            <!-- Dynamic rows will be added here -->
                                        </tbody>
                                    </table>
                                    <div id="searchResults" class="search-results-container">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="button-container">
                            <button class="btn btn-outline-primary px-4" type="submit">Search</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</main>
@endsection
@section('script')
<script>
    window.years = JSON.parse('{!! json_encode($years) !!}');
    window.monthNames = JSON.parse('{!! json_encode($months) !!}');
    window.hierarchyDetails = @json($hierarchyDetails);
    window.sessionData = {
        country_id: @json(session('user_role_levels.country_id')),
        client_id: @json(session('user_role_levels.client_id')),
        user_dept_id: @json(session('user_role_levels.user_dept_id')),
        role_id: @json(session('user_role_levels.role_id')),
    };
</script>
<script src="{{ asset('js/jd/jd-check-shura-view.js') }}"></script>
<script src="{{ asset('js/custom/shura_wise_data.js') }}"></script>

@endsection