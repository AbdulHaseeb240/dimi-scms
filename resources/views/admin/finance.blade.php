@extends('layout.master')

@section('title')
    Finance User Permission
@endsection


@section('main-content')
    <main>
        <div class="container-fluid">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex flex-column gap-2 mt-5">
                        <h5>Finance User Permission</h5>
                        @if (session('error') || isset($error))
                            <div class="alert alert-danger">
                                {{ session('error') ?? $error }}
                            </div>
                        @endif
                    </div>
                    <div class="card-body">
                        <form class="app-form rounded-control row g-3" id="searchForm" method="POST"
                            action="{{ route('finance.permission') }}">
                            @csrf
                            <div class="row mt-3">
                                <div class="col-md-3">
                                    <label class="form-label" for="selection">Selection:</label>
                                    <select name="role_selection" id="role_selection" class="form-select select2-icons"
                                        required onchange="toggleDropdowns()">
                                        <option value="">Select Role</option>
                                        @foreach ($selections as $selection)
                                            <option value="{{ $selection }}"
                                                {{ old('role_selection') == $selection ? 'selected' : '' }}>
                                                {{ $selection }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Country Dropdown -->
                                <div class="col-md-3">
                                    <label for="pms_country_id" class="form-label">Country:</label>
                                    <select name="pms_country_id" id="pms_country_id" class="form-select select2-icons">
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country['id'] }}">{{ $country['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Client Dropdown -->
                                <div class="col-md-3">
                                    <label for="client_id" class="form-label">Client:</label>
                                    <select name="client_id" id="client_id" class="form-select select2-icons">
                                        <option value="">Select Client</option>
                                    </select>
                                </div>

                                <!-- Department Dropdown -->
                                <div class="col-md-3">
                                    <label for="department_id" class="form-label">Department:</label>
                                    <select name="department_id" id="department_id" class="form-select select2-icons">
                                        <option value="">Select Department</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-3" id="provinceDiv">
                                    <label class="form-label" for="lavel">Level:</label>
                                    <select name="level" id="level" class="form-select select2-icons"
                                        onchange="loadDivisions()">
                                        <option value="">Select Level</option>
                                    </select>
                                </div>


                                <div class="row mt-3">
                                    <div class="col-md-3" id="provinceDiv" style="display:none">
                                        <label class="form-label" for="province">Province:</label>
                                        <select name="province" id="province" class="form-select select2-icons"
                                            onchange="loadDivisions()">
                                            <option value="">Select Province</option>
                                        </select>
                                    </div>




                                    <div class="col-md-3" id="divisionDiv" style="display: none">
                                        <label class="form-label" for="division">Division:</label>
                                        <select name="division" id="division" class="form-select select2-icons"
                                            onchange="loadDistricts()">
                                            <option value="">Select Division</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3" id="districtDiv" style="display: none">
                                        <label class="form-label" for="district">District:</label>
                                        <select name="district" id="district" class="form-select select2-icons"
                                            onchange="loadTehsils() ">
                                            <option value="">Select District</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3" id="tehsilDiv" style="display: none">
                                        <label class="form-label" for="tehsil">Town / Tehsil:</label>
                                        <select name="tehsil" id="tehsil" class="form-select select2-icons"
                                            onchange="loadUnionCouncils()">
                                            <option value="">Select Tehsil</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-3" id="unionCouncilDiv" style="display: none;">
                                        <label class="form-label" for="union_council">UC / Sector:</label>
                                        <select name="union_council" id="union_council" class="form-select select2-icons"
                                            onchange="loadWardSubSectors()">
                                            <option value="">Select Union Council</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3" id="wardSubSectorDiv" style="display: none;">
                                        <label class="form-label" for="ward_sub_sector">Ward / Sub-Sector:</label>
                                        <select name="ward_sub_sector" id="ward_sub_sector"
                                            class="form-select select2-icons">
                                            <option value="">Select Ward Sub-Sector</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Finance User Dropdown -->
                                <div class="col-md-3">
                                    <label class="form-label" for="finance_user">User List:</label>
                                    <select name="finance_user" id="finance_user" class="form-select select2-icons">
                                        <option value="">Select Finance User</option>
                                        <option value="1">User A</option>
                                        <option value="2">User B</option>
                                        <option value="3">User C</option>
                                    </select>
                                </div>








                                <!-- Select All Switch -->
                                <div class="form-group mt-5">
                                    <label class="form-label" for="selectAllSwitch">Select All:</label>
                                    <label class="switch">
                                        <input type="checkbox" id="selectAllSwitch" name="select_all"
                                            onchange="toggleSelectAll()">
                                        <span class="slider"></span>
                                    </label>
                                </div>

                                <!-- Search Results -->
                                <div id="searchResults" class="mt-3"></div>

                                <!-- Save and Search Buttons -->
                                <div class="col-12">
                                    <div class="d-flex justify-content-center">
                                        <button class="btn btn-primary me-2" type="submit" name="action"
                                            value="save">Save</button>
                                        <button class="btn btn-success" type="submit" onclick="search()">Search</button>
                                    </div>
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
        $(document).on('change', '#pms_country_id', function() {
            let countryId = $(this).val();
            let $clientDropdown = $("#client_id");

            if (!countryId) {
                $clientDropdown.empty().append('<option value="">Select Client</option>');
                return;
            }

            $.ajax({
                url: "{{ route('clients') }}",
                type: 'GET',
                data: {
                    countryId
                },
                beforeSend: function() {
                    $clientDropdown.prop("disabled", true);
                },
                success: function(response) {
                    $clientDropdown.empty().append('<option value="">Select Client</option>');

                    if (response.success && response.data) {
                        $.each(response.data, function(key, client) {
                            $clientDropdown.append(`<option value="${key}">${client}</option>`);
                        });
                    } else {
                        showErrorAlert("No clients found!");
                    }
                },
                error: function() {
                    showErrorAlert("Failed to fetch clients!");
                },
                complete: function() {
                    $clientDropdown.prop("disabled", false);
                },
            });

            function showErrorAlert(message) {
                Swal.fire({
                    title: "Error",
                    text: message,
                    icon: "error",
                    confirmButtonText: "OK",
                });
            }
        });

        $(document).on('change', '#client_id', function() {
            let clientId = $(this).val();
            let $departmentDropdown = $("#department_id");

            if (!clientId) {
                $departmentDropdown.empty().append('<option value="">Select Department</option>');
                return;
            }

            $.ajax({
                url: "{{ route('client.departments') }}",
                type: 'GET',
                data: {
                    clientId
                },
                beforeSend: function() {
                    $departmentDropdown.prop("disabled", true);
                },
                success: function(response) {
                    $departmentDropdown.empty().append('<option value="">Select Department</option>');

                    if (response.success && response.data) {
                        $.each(response.data, function(key, department) {
                            $departmentDropdown.append(
                                `<option value="${key}">${department}</option>`);
                        });
                    } else {
                        showErrorAlert("No Department found!");
                    }
                },
                error: function() {
                    showErrorAlert("Failed to fetch departments!");
                },
                complete: function() {
                    $departmentDropdown.prop("disabled", false);
                },
            });

            function showErrorAlert(message) {
                Swal.fire({
                    title: "Error",
                    text: message,
                    icon: "error",
                    confirmButtonText: "OK",
                });
            }



            // Department Change -> Fetch Levels
            $(document).on('change', '#department_id', function() {
                let department_id = $(this).val();
                let client_id = $("#client_id").val(); // Client ID fetch kar rahe hain
                let $hierLevelDropdown = $("#level");

                // Agar client_id ya department_id khali hai, to return kar do
                if (!client_id) {
                    showErrorAlert("Please select a client first!");
                    $hierLevelDropdown.empty().append('<option value="">Select Level</option>');
                    return;
                }

                if (!department_id) {
                    $hierLevelDropdown.empty().append('<option value="">Select Level</option>');
                    return;
                }

                $.ajax({
                    url: "{{ route('hier.levels') }}",
                    type: 'GET',
                    data: {
                        department_id: department_id,
                        client_id: client_id // Client ID pass kar rahe hain
                    },
                    beforeSend: function() {
                        $hierLevelDropdown.prop("disabled", true);
                    },
                    success: function(response) {
                        $hierLevelDropdown.empty().append(
                            '<option value="">Select Level</option>');
                        if (response.success && response.data.length > 0) {
                            $.each(response.data, function(key, level) {
                                $hierLevelDropdown.append('<option value="' + level.id +
                                    '">' + level.hl_name + '</option>');
                            });
                        } else {
                            showErrorAlert(response.message || "No Level found!");
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = xhr.responseJSON?.message ||
                            "Failed to fetch levels!";
                        showErrorAlert(errorMessage);
                    },
                    complete: function() {
                        $hierLevelDropdown.prop("disabled", false);
                    },
                });
            });
        });
    </script>
@endsection
