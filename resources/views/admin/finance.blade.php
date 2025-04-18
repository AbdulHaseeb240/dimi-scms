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
                            <div class="row g-3 first-row">
                                <div class="col-md-3">
                                    <label class="form-label" for="role_selection">Selection:</label>
                                    <select name="role_selection" id="role_selection" class="form-select select2-icons"
                                        required onchange="toggleDropdowns()">
                                        <option value="">Select Role</option>
                                        @if (isset($selections) && is_array($selections))
                                            @foreach ($selections as $selection)
                                                <option value="{{ $selection }}"
                                                    {{ old('role_selection') == $selection ? 'selected' : '' }}>
                                                    {{ $selection }} </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label for="pms_country_id" class="form-label">Country:</label>
                                    <select name="pms_country_id" id="pms_country_id" class="form-select select2-icons"
                                        required>
                                        <option value="">Select Country</option>
                                        @if (isset($countries) && is_array($countries))
                                            @foreach ($countries as $country)
                                                <option value="{{ $country['id'] }}">{{ $country['name'] }} </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label for="client_id" class="form-label">Client:</label>
                                    <select name="client_id" id="client_id" class="form-select select2-icons" required>
                                        <option value="">Select Client</option>
                                    </select>
                                </div>

                                <div class="col-md-3" id="department_container">
                                    <label for="department_id" class="form-label">Department:</label>
                                    <select name="department_id" id="department_id" class="form-select select2-icons"
                                        required>
                                        <option value="">Select Department</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3" id="hierarchyRow">
                                <div class="col-md-3" id="level_container">
                                    <label class="form-label" for="level">Level:</label>
                                    <select name="level" id="level" class="form-select select2-icons">
                                        <option value="" required>Select Level</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label" for="finance_user">User List:</label>
                                    <select name="finance_user" id="finance_user" class="form-select select2-icons"
                                        required>
                                        <option value="">Select Finance User</option>
                                        <option value="1">User A</option>
                                        <option value="2">User B</option>
                                        <option value="3">User C</option>
                                    </select>
                                </div>
                            </div>

                            <div class="card-body main-switch main-switch-color switch-unchecked switch_border">
                                <div class="switch-info switch-unchecked-info switch-border-info my-3">
                                    <input checked class="toggle m-3" id="selectAllSwitch" type="checkbox" name="select_all"
                                        onchange="toggleSelectAll()">
                                    <label for="selectAllSwitch" style="font-size: 15px;font-weight:bold">Select All</label>
                                </div>
                            </div>

                            <div id="searchResults" class="mt-3"></div>

                            <div class="col-12">
                                <div class="d-flex justify-content-center">
                                    <button class="btn btn-primary me-4 custom-style" type="submit">Save</button>
                                    <button class="btn btn-success custom-style" type="submit"
                                        onclick="search()">Search</button>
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
        $(document).ready(function() {
            // Initialize Select2 for all dropdowns
            $('#role_selection').select2({
                placeholder: "Select Role",
                allowClear: false
            });
            $('#pms_country_id').select2({
                placeholder: "Select Country",
                allowClear: false
            });
            $('#client_id').select2({
                placeholder: "Select Client",
                allowClear: false
            });
            $('#department_id').select2({
                placeholder: "Select Department",
                allowClear: false
            });
            $('#level').select2({
                placeholder: "Select Level",
                allowClear: false
            });
            $('#finance_user').select2({
                placeholder: "Select Finance User",
                allowClear: false
            });

            // Disable dependent dropdowns initially, except finance_user
            $('#pms_country_id').prop('disabled', true);
            $('#client_id').prop('disabled', true);
            $('#department_id').prop('disabled', true);
            $('#level').prop('disabled', true);
        });

        // Control dropdowns on role selection change
        function toggleDropdowns() {
            let role = $('#role_selection').val();
            let $departmentContainer = $('#department_container');
            let $departmentDropdown = $('#department_id');

            // Clear and reset all dropdowns except finance_user
            $('#pms_country_id').prop('disabled', true).val('').trigger('change');
            $('#client_id').prop('disabled', true).empty().append('<option value="">Select Client</option>').trigger(
                'change');
            $departmentDropdown.prop('disabled', true).empty().append('<option value="">Select Department</option>')
                .trigger('change');
            $('#level').prop('disabled', true).empty().append('<option value="">Select Level</option>').trigger('change');
            $('#hierarchyRow').find('.hierarchy-dropdown').remove();

            if (role) {
                $('#pms_country_id').prop('disabled', false);

                // Hide and disable department dropdown for 'Nigran' role
                if (role === 'Nigran') {
                    $departmentContainer.hide();
                    $departmentDropdown.prop('disabled', true).val('');
                } else {
                    $departmentContainer.show();
                    $departmentDropdown.prop('disabled', true);
                }
            } else {
                $departmentContainer.show();
                $departmentDropdown.prop('disabled', true).empty().append('<option value="">Select Department</option>');
            }
        }

        // Country change handler - load clients
        $(document).on('change', '#pms_country_id', function() {
            let countryId = $(this).val();
            let $clientDropdown = $("#client_id");

            if (!countryId) {
                $clientDropdown.empty().append('<option value="">Select Client</option>').prop('disabled', true);
                $('#department_id').empty().append('<option value="">Select Department</option>').prop('disabled',
                    true);
                $('#level').empty().append('<option value="">Select Level</option>').prop('disabled', true);
                $('#hierarchyRow').find('.hierarchy-dropdown').remove();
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
                        $clientDropdown.prop("disabled", false);
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: "No clients found! Please select a different country.",
                            icon: "error",
                            confirmButtonText: "OK",
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        title: "Error",
                        text: "Failed to fetch clients! Please try again.",
                        icon: "error",
                        confirmButtonText: "OK",
                    });
                },
                complete: function() {
                    $clientDropdown.prop("disabled", false);
                },
            });
        });

        // Client change handler - load departments and levels
        $(document).on('change', '#client_id', function() {
            let clientId = $(this).val();
            let countryId = $('#pms_country_id').val();
            let role = $('#role_selection').val();
            let $departmentDropdown = $("#department_id");
            let $departmentContainer = $('#department_container');
            let $levelDropdown = $("#level");

            if (!clientId) {
                $departmentDropdown.empty().append('<option value="">Select Department</option>').prop('disabled',
                    true);
                $levelDropdown.empty().append('<option value="">Select Level</option>').prop('disabled', true);
                $('#hierarchyRow').find('.hierarchy-dropdown').remove();
                return;
            }

            // Load departments if role is not 'Nigran'
            if (role !== 'Nigran') {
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
                        $departmentDropdown.empty().append(
                            '<option value="">Select Department</option>');
                        if (response.success && response.data) {
                            $.each(response.data, function(key, department) {
                                $departmentDropdown.append(
                                    `<option value="${key}">${department}</option>`);
                            });
                            $departmentDropdown.prop("disabled", false);
                        } else {
                            Swal.fire({
                                title: "Error",
                                text: "No departments found! Please select a different client.",
                                icon: "error",
                                confirmButtonText: "OK",
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            title: "Error",
                            text: "Failed to fetch departments! Please try again.",
                            icon: "error",
                            confirmButtonText: "OK",
                        });
                    },
                    complete: function() {
                        $departmentDropdown.prop("disabled", false);
                    },
                });
            } else {
                $departmentContainer.hide();
                $departmentDropdown.prop('disabled', true).val('');
            }

            // Load hierarchy levels
            $.ajax({
                url: "{{ route('hier.levels') }}",
                type: 'GET',
                data: {
                    clientId
                },
                beforeSend: function() {
                    $levelDropdown.prop("disabled", true);
                },
                success: function(response) {
                    $levelDropdown.empty().append('<option value="">Select Level</option>');
                    if (response.success && response.data && response.data.length > 0) {
                        $.each(response.data, function(key, level) {
                            $levelDropdown.append(
                                `<option value="${level.id}" data-hl-id="${level.id}" data-hl-name="${level.hl_name}">${level.hl_name}</option>`
                            );
                        });
                        $levelDropdown.prop("disabled", false);
                    } else {
                        let errorMessage = response.message ||
                            "No hierarchy levels found! Please contact the administrator.";
                        Swal.fire({
                            title: "Warning",
                            text: errorMessage,
                            icon: "warning",
                            confirmButtonText: "OK",
                        });
                        $levelDropdown.prop("disabled", true);
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Error fetching hierarchy levels:', {
                        status,
                        error,
                        response: xhr.responseText
                    });
                    Swal.fire({
                        title: "Error",
                        text: "Failed to fetch hierarchy levels! Please try again.",
                        icon: "error",
                        confirmButtonText: "OK",
                    });
                },
                complete: function() {
                    $levelDropdown.prop("disabled", false);
                },
            });
        });

        // Department change handler - not needed since finance_user is always enabled
        $(document).on('change', '#department_id', function() {
            // No action needed
        });

        // Level change handler - load hierarchy dropdowns
        $(document).on('change', '#level', function() {
            let selectedOption = $(this).find('option:selected');
            let selectedHlId = parseInt(selectedOption.data('hl-id'));
            let clientId = $('#client_id').val();
            let countryId = $('#pms_country_id').val();

            // Clear all previous hierarchy dropdowns
            $('#hierarchyRow').find('.hierarchy-dropdown').remove();

            // Return if required fields are missing
            if (!selectedHlId || !clientId || !countryId) {
                return;
            }

            // Get all available levels
            let allLevels = [];
            $('#level option').each(function() {
                let hlId = parseInt($(this).data('hl-id'));
                if (!isNaN(hlId)) {
                    allLevels.push({
                        id: hlId,
                        name: $(this).data('hl-name')
                    });
                }
            });

            // Sort levels by ID
            allLevels.sort((a, b) => a.id - b.id);

            // Find selected level index
            let selectedLevelIndex = allLevels.findIndex(level => level.id === selectedHlId);

            // Load parent levels if not the first level
            if (selectedLevelIndex > 0) {
                loadHierarchyChain(allLevels, 0, null, clientId, countryId, selectedLevelIndex);
            } else {
                loadHierarchyDropdown(selectedHlId, null, clientId, countryId, allLevels[0].name, 0);
            }
        });

        // Load hierarchy chain from top to selected level
        function loadHierarchyChain(allLevels, currentIndex, parentHdId, clientId, countryId, targetIndex) {
            if (currentIndex > targetIndex) return;

            let currentLevel = allLevels[currentIndex];

            loadHierarchyDropdown(
                currentLevel.id,
                parentHdId,
                clientId,
                countryId,
                currentLevel.name,
                currentIndex,
                function(selectedValue) {
                    if (currentIndex < targetIndex && selectedValue) {
                        loadHierarchyChain(allLevels, currentIndex + 1, selectedValue, clientId, countryId,
                        targetIndex);
                    }
                }
            );
        }

        // Load a single hierarchy dropdown
        function loadHierarchyDropdown(hlId, parentHdId, clientId, countryId, levelName, dropdownIndex, onSuccessCallback) {
            $.ajax({
                url: "{{ route('org.hier.detail') }}",
                type: 'GET',
                data: {
                    hl_id: hlId,
                    parent_hd_id: parentHdId,
                    clientId: clientId,
                    countryId: countryId
                },
                success: function(response) {
                    if (response.success && response.hlDetails) {
                        let dropdownId = `hierarchy_dropdown_${dropdownIndex}`;
                        let dropdownHtml = `
                            <div class="col-md-3 hierarchy-dropdown" data-index="${dropdownIndex}" data-hl-id="${hlId}">
                                <label class="form-label" for="${dropdownId}">${levelName}:</label>
                                <select name="hierarchy_levels[]" id="${dropdownId}" class="form-select select2-icons hierarchy-level">
                                    <option value="">Select ${levelName}</option>
                                </select>
                            </div>
                        `;

                        $('#hierarchyRow').append(dropdownHtml);

                        let $dropdown = $(`#${dropdownId}`);
                        $.each(response.hlDetails, function(key, value) {
                            $dropdown.append(`<option value="${key}">${value}</option>`);
                        });

                        $dropdown.select2({
                            placeholder: `Select ${levelName}`,
                            allowClear: false
                        });

                        if (parentHdId) {
                            $dropdown.val(parentHdId).trigger('change');
                        }

                        if (typeof onSuccessCallback === 'function') {
                            onSuccessCallback(parentHdId);
                        }

                        $dropdown.on('change', function() {
                            let selectedValue = $(this).val();
                            $(`.hierarchy-dropdown`).filter(function() {
                                return $(this).data('index') > dropdownIndex;
                            }).remove();

                            if (typeof onSuccessCallback === 'function') {
                                onSuccessCallback(selectedValue);
                            }
                        });
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: response.message ||
                                `No data found for ${levelName}. Please try a different selection.`,
                            icon: "error",
                            confirmButtonText: "OK",
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.log(`Error for hl_id=${hlId}:`, {
                        status,
                        error,
                        response: xhr.responseText
                    });
                    Swal.fire({
                        title: "Error",
                        text: `Failed to fetch data for ${levelName}. Please try again.`,
                        icon: "error",
                        confirmButtonText: "OK",
                    });
                }
            });
        }

        function toggleSelectAll() {
            let isChecked = $('#selectAllSwitch').is(':checked');
            $('#searchResults input[type="checkbox"]').prop('checked', isChecked);
        }

        function search() {
            console.log('Search button clicked');
        }
    </script>
@endsection
