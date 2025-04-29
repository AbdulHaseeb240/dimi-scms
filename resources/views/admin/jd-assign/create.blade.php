@extends('layout.master')

@section('title', 'Jadwal Assign')
@section('heading', 'Jadwal Assign')

@section('main-content')
    <main>
        <div class="container-fluid">
            @include('partials.breadcrumb')

            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex flex-column gap-2 mt-5">
                        <h5>Jadwal Assign </h5>

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if (session('error') || isset($error))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') ?? $error }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif
                        <div id="validationError" class="alert alert-danger alert-dismissible fade show d-none"
                            role="alert">
                            <span id="validationErrorMessage"></span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                    <div class="card-body">
                        <form class="app-form rounded-control row g-3" id="searchForm" method="POST"
                            action="{{ route('finance.permission') }}">
                            @csrf
                            <div class="row g-3 first-row">
                                <div class="col-md-3">
                                    <label class="form-label" for="role_selection">Month:</label>
                                     <select class="form-select" id="month-select">
                                    <option disabled>Select Month</option>
                                    @foreach ($month_options as $key => $label)
                                        <option value="{{ $key }}" {{ $selected_month == $key ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                    <span class="text-danger error-message" id="role_selection_error"></span>
                                    @error('role_selection')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>


                                    {{-- <div class="col-md-3">
                                    <label class="form-label" for="role_selection">Selection:</label>
                                    <select name="role_selection" id="role_selection" class="form-select "
                                        onchange="toggleDropdowns()">
                                        <option value="">Select Role</option>
                                        @if (isset($selections) && is_array($selections))
                                            @foreach ($selections as $selection)
                                                <option value="{{ $selection }}"
                                                    {{ old('role_selection') == $selection ? 'selected' : '' }}>
                                                    {{ $selection }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <span class="text-danger error-message" id="role_selection_error"></span>
                                    @error('role_selection')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div> --}}


                                    <div class="col-md-3">
                                    <label class="form-label" for="role_selection">Selection:</label>
                                    <select name="role_selection" id="role_selection" class="form-select "
                                        onchange="toggleDropdowns()">
                                        <option value="">Select Role</option>
                                        @if (isset($selections) && is_array($selections))
                                            @foreach ($selections as $selection)
                                                <option value="{{ $selection }}"
                                                    {{ old('role_selection') == $selection ? 'selected' : '' }}>
                                                    {{ $selection }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <span class="text-danger error-message" id="role_selection_error"></span>
                                    @error('role_selection')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label for="pms_country_id" class="form-label">Country:</label>
                                    <select name="pms_country_id" id="pms_country_id" class="form-select select2-icons"
                                        onchange="loadClients()">
                                        <option value="">Select Country</option>
                                        @if (isset($countries) && is_array($countries))
                                            @foreach ($countries as $country)
                                                <option value="{{ $country['id'] }}">{{ $country['name'] }}</option>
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

                            <div class="row g-3" id="hierarchyRow">
                                <div class="col-md-3" id="level_container">
                                    <label class="form-label" for="level">Level:</label>
                                    <select name="level" id="level" class="form-select select2-icons"
                                        onchange="loadDependentHierarchies()">
                                        <option value="">Select Level</option>
                                    </select>
                                    <span class="text-danger error-message" id="level_error"></span>
                                    @error('level')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label" for="finance_user">User List:</label>
                                    <select name="finance_user" id="finance_user" class="form-select select2-icons">
                                        <option value="">Select Finance User</option>
                                        @if (isset($users) && $users->isNotEmpty())
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}">{{ $user->username }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <span class="text-danger error-message" id="finance_user_error"></span>
                                    @error('finance_user')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="card-body main-switch main-switch-color switch-unchecked switch_border">
                                <div class="switch-info switch-unchecked-info switch-border-info my-3">
                                    <input checked class="toggle m-3" id="selectAllSwitch" type="checkbox"
                                        name="select_all" onchange="toggleSelectAll()">
                                    <label for="selectAllSwitch" style="font-size: 15px;font-weight:bold">Select
                                        All</label>
                                </div>
                            </div>

                            <div class="button-container">
                                <button class="btn btn-primary me-4 px-5" type="submit" id="saveButton">Save</button>
                                <button class="btn btn-success px-5" type="button" onclick="search()">Search</button>
                            </div>
                            <div style="margin-top:40px">
                                <div id="searchResults" class="search-results-container">
                                    @if (isset($searchResults) && !empty($searchResults))
                                        @foreach ($searchResults as $id => $value)
                                            <div class="result-item">
                                                <div class="check-container">
                                                    <input type="checkbox" class="result-checkbox" name="hierarchy_ids[]"
                                                        value="{{ $id }}" />
                                                    <span class="checkmark check-info ms-2"></span>
                                                    <span>{{ $value }}</span>
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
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
            // Initialize Select2

            const dropdowns = [

                {
                    id: 'pms_country_id',
                    placeholder: 'Select Country'
                },
                {
                    id: 'client_id',
                    placeholder: 'Select Client'
                },
                {
                    id: 'department_id',
                    placeholder: 'Select Department'
                },
                {
                    id: 'level',
                    placeholder: 'Select Level'
                },
                {
                    id: 'finance_user',
                    placeholder: 'Select Finance User'
                }
            ];
            dropdowns.forEach(d => {
                $(`#${d.id}`).select2({
                    placeholder: d.placeholder,
                    allowClear: false
                });
            });

            // Disable dropdowns initially
            $('#pms_country_id, #client_id, #department_id, #level').prop('disabled', true);

            // Clear errors on change
            $('select').on('change', function() {
                $(`#${this.id}_error`).text('');
                $('#validationError').addClass('d-none');
            });

            // Form submission
            $('#searchForm').on('submit', function(e) {
                e.preventDefault();
                if (validateSaveForm()) this.submit();
            });
        });

        // Clear search results
        function clearSearchResults() {
            $('#searchResults').empty();
            $('#validationError').addClass('d-none');
        }

        // Toggle dropdowns
        function toggleDropdowns() {
            const role = $('#role_selection').val();
            const $deptContainer = $('#department_container');
            const $deptDropdown = $('#department_id');

            $('#pms_country_id').prop('disabled', true).val('').trigger('change');
            $('#client_id').prop('disabled', true).empty().append('<option value="">Select Client</option>').trigger(
                'change');
            $deptDropdown.prop('disabled', true).empty().append('<option value="">Select Department</option>').trigger(
                'change');
            $('#level').prop('disabled', true).empty().append('<option value="">Select Level</option>').trigger('change');
            $('#hierarchyRow').find('.hierarchy-dropdown').remove();

            if (role) {
                $('#pms_country_id').prop('disabled', false);
                if (role === 'Nigran') {
                    $deptContainer.hide();
                    $deptDropdown.prop('disabled', true).val('');
                } else {
                    $deptContainer.show();
                    $deptDropdown.prop('disabled', true);
                }
            }
            clearSearchResults();
        }

        // Validate Save form
        function validateSaveForm() {
            $('.error-message').text('');
            $('#validationError').addClass('d-none');
            let isValid = true;

            const fields = [{
                    id: 'role_selection',
                    message: 'This field is required'
                },
                {
                    id: 'pms_country_id',
                    message: 'This field is required'
                },
                {
                    id: 'client_id',
                    message: 'This field is required'
                },
                {
                    id: 'department_id',
                    message: 'This field is required',
                    skip: $('#role_selection').val() === 'Nigran'
                },
                {
                    id: 'level',
                    message: 'This field is required'
                },
                {
                    id: 'finance_user',
                    message: 'This field is required'
                }
            ];

            fields.forEach(field => {
                if (!field.skip && !$(`#${field.id}`).val()) {
                    $(`#${field.id}_error`).text(field.message);
                    isValid = false;
                }
            });

            if ($('#searchResults .result-checkbox:checked').length === 0) {
                $('#validationErrorMessage').text('At least one checkbox must be selected');
                $('#validationError').removeClass('d-none');
                isValid = false;
            }

            return isValid;
        }

        // Validate Search form
        function validateSearchForm() {
            $('.error-message').text('');
            $('#validationError').addClass('d-none');
            let isValid = true;

            const fields = [{
                    id: 'role_selection',
                    message: 'This field is required'
                },
                {
                    id: 'pms_country_id',
                    message: 'This field is required'
                },
                {
                    id: 'client_id',
                    message: 'This field is required'
                },
                {
                    id: 'department_id',
                    message: 'This field is required',
                    skip: $('#role_selection').val() === 'Nigran'
                },
                {
                    id: 'level',
                    message: 'This field is required'
                }
            ];

            fields.forEach(field => {
                if (!field.skip && !$(`#${field.id}`).val()) {
                    $(`#${field.id}_error`).text(field.message);
                    isValid = false;
                }
            });

            return isValid;
        }

        // Search function
        function search() {
            if (!validateSearchForm()) return;

            const role = $('#role_selection').val();
            const clientId = $('#client_id').val();
            const level = $('#level option:selected').text();
            const hlId = $('#level option:selected').data('hl-id');
            const hierarchyDropdowns = $('#hierarchyRow .hierarchy-dropdown select').map(function() {
                const $this = $(this);
                const value = $this.val();
                return value ? {
                    value: value,
                    name: $this.find('option:selected').data('hierarchy-name')
                } : null;
            }).get().filter(Boolean);

            $.ajax({
                url: "{{ route('search.hierarchy') }}",
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    client_id: clientId,
                    hl_id: hlId,
                    hierarchy_levels: hierarchyDropdowns.map(h => h.value)
                },
                success: function(response) {
                    if (response.success) {
                        let resultHtml = '';
                        if (Object.keys(response.data).length > 0) {
                            $.each(response.data, function(id, value) {
                                resultHtml += `
                                    <div class="result-item">
                                        <div class="check-container">
                                                <input type="checkbox" class="result-checkbox" name="hierarchy_ids[]" value="${id}" />
                                                <span class="checkmark check-info ms-2"></span>
                                                <span>${value} - ${role || 'Not Selected'}</span>
                                            </label>
                                        </div>
                                    </div>
                                `;
                            });
                        } else {
                            const displayText = (hierarchyDropdowns.length > 0 ? hierarchyDropdowns[
                                    hierarchyDropdowns.length - 1].name : level) +
                                ` - ${role || 'Not Selected'}`;
                            resultHtml = `
                                <div class="result-item">
                                    <div class="check-container">
                                            <input type="checkbox" class="result-checkbox" name="hierarchy_ids[]" value="${hlId}" />
                                            <span class="checkmark check-info ms-2"></span>
                                            <span>${displayText}</span>
                                        </label>
                                    </div>
                                </div>
                            `;
                        }
                        $('#searchResults').html(resultHtml);
                        if ($('#selectAllSwitch').is(':checked')) {
                            $('#searchResults .result-checkbox').prop('checked', true);
                        }
                    } else {
                        $('#validationErrorMessage').text(response.message ||
                            'Failed to fetch search results.');
                        $('#validationError').removeClass('d-none');
                    }
                },
                error: function(xhr) {
                    $('#validationErrorMessage').text(xhr.responseJSON?.message ||
                        'Failed to fetch search results.');
                    $('#validationError').removeClass('d-none');
                }
            });
        }

        // Load clients
        function loadClients() {
            const countryId = $('#pms_country_id').val();
            const $clientDropdown = $('#client_id');
            const $deptDropdown = $('#department_id');
            const $levelDropdown = $('#level');

            $clientDropdown.empty().append('<option value="">Select Client</option>').prop('disabled', true).trigger(
                'change');
            $deptDropdown.empty().append('<option value="">Select Department</option>').prop('disabled', true).trigger(
                'change');
            $levelDropdown.empty().append('<option value="">Select Level</option>').prop('disabled', true).trigger(
                'change');
            $('#hierarchyRow').find('.hierarchy-dropdown').remove();

            if (!countryId) return;

            $.ajax({
                url: "{{ route('clients') }}",
                type: 'GET',
                data: {
                    countryId
                },
                beforeSend: () => $clientDropdown.prop('disabled', true),
                success: function(response) {
                    $clientDropdown.empty().append('<option value="">Select Client</option>');
                    if (response.success && response.data) {
                        $.each(response.data, (key, client) => {
                            $clientDropdown.append(`<option value="${key}">${client}</option>`);
                        });
                        $clientDropdown.prop('disabled', false).trigger('change.select2');
                    } else {
                        $('#validationErrorMessage').text(
                            'No clients found! Please select a different country.');
                        $('#validationError').removeClass('d-none');
                    }
                },
                error: () => {
                    $('#validationErrorMessage').text('Failed to fetch clients! Please try again.');
                    $('#validationError').removeClass('d-none');
                },
                complete: () => $clientDropdown.prop('disabled', false)
            });
        }

        // Load hierarchy levels and departments
        function loadHierarchyLevels() {
            const clientId = $('#client_id').val();
            const role = $('#role_selection').val();
            const $deptDropdown = $('#department_id');
            const $deptContainer = $('#department_container');
            const $levelDropdown = $('#level');

            $deptDropdown.empty().append('<option value="">Select Department</option>').prop('disabled', true).trigger(
                'change');
            $levelDropdown.empty().append('<option value="">Select Level</option>').prop('disabled', true).trigger(
                'change');
            $('#hierarchyRow').find('.hierarchy-dropdown').remove();

            if (!clientId) return;

            // Load departments if not Nigran
            if (role !== 'Nigran') {
                $.ajax({
                    url: "{{ route('client.departments') }}",
                    type: 'GET',
                    data: {
                        clientId
                    },
                    beforeSend: () => $deptDropdown.prop('disabled', true),
                    success: function(response) {
                        $deptDropdown.empty().append('<option value="">Select Department</option>');
                        if (response.success && response.data) {
                            $.each(response.data, (key, dept) => {
                                $deptDropdown.append(`<option value="${key}">${dept}</option>`);
                            });
                            $deptDropdown.prop('disabled', false).trigger('change.select2');
                        } else {
                            $('#validationErrorMessage').text(
                                'No departments found! Please select a different client.');
                            $('#validationError').removeClass('d-none');
                        }
                    },
                    error: () => {
                        $('#validationErrorMessage').text('Failed to fetch departments! Please try again.');
                        $('#validationError').removeClass('d-none');
                    },
                    complete: () => $deptDropdown.prop('disabled', false)
                });
            } else {
                $deptContainer.hide();
                $deptDropdown.prop('disabled', true).val('');
            }

            // Load hierarchy levels
            $.ajax({
                url: "{{ route('hier.levels') }}",
                type: 'GET',
                data: {
                    clientId
                },
                beforeSend: () => $levelDropdown.prop('disabled', true),
                success: function(response) {
                    $levelDropdown.empty().append('<option value="">Select Level</option>');
                    if (response.success && response.data?.length > 0) {
                        $.each(response.data, (key, level) => {
                            $levelDropdown.append(
                                `<option value="${level.id}" data-hl-id="${level.id}" data-hl-name="${level.hl_name}">${level.hl_name}</option>`
                            );
                        });
                        $levelDropdown.prop('disabled', false).trigger('change.select2');
                    } else {
                        $('#validationErrorMessage').text(response.message ||
                            'No hierarchy levels found!');
                        $('#validationError').removeClass('d-none');
                    }
                },
                error: () => {
                    $('#validationErrorMessage').text('Failed to fetch hierarchy levels! Please try again.');
                    $('#validationError').removeClass('d-none');
                },
                complete: () => $levelDropdown.prop('disabled', false)
            });

            clearSearchResults();
        }

        // Load dependent hierarchies
        function loadDependentHierarchies() {
            const selectedOption = $('#level').find('option:selected');
            const hlId = parseInt(selectedOption.data('hl-id'));
            const clientId = $('#client_id').val();
            const countryId = $('#pms_country_id').val();

            // Clear existing hierarchy dropdowns
            $('#hierarchyRow').find('.hierarchy-dropdown').remove();
            if (!hlId || !clientId || !countryId) return;

            // Get all hierarchy levels
            const levels = [];
            $('#level option').each(function() {
                const hlId = parseInt($(this).data('hl-id'));
                if (!isNaN(hlId)) {
                    levels.push({
                        id: hlId,
                        name: $(this).data('hl-name')
                    });
                }
            });
            levels.sort((a, b) => a.id - b.id);

            const selectedIndex = levels.findIndex(level => level.id === hlId);
            if (selectedIndex < 0) return;

            // Function to load a single dropdown
            const loadHierarchyDropdown = (hlId, parentHdId, levelName, index, prevDropdownValue = null) => {
                const dropdownId = `hierarchy_dropdown_${index}`;
                const dropdownHtml = `
            <div class="col-md-3 hierarchy-dropdown" data-index="${index}" data-hl-id="${hlId}">
                <label class="form-label" for="${dropdownId}">${levelName}:</label>
                <select name="hierarchy_levels[]" id="${dropdownId}" class="form-select select2-icons hierarchy-level">
                    <option value="">Select ${levelName}</option>
                </select>
            </div>
        `;

                $('#hierarchyRow').append(dropdownHtml);
                const $dropdown = $(`#${dropdownId}`);

                // Initialize Select2
                $dropdown.select2({
                    placeholder: `Select ${levelName}`,
                    allowClear: false
                }).trigger('change.select2');

                // Load data for the dropdown
                if (index === 0 || prevDropdownValue) {
                    $.ajax({
                        url: "{{ route('org.hier.detail') }}",
                        type: 'GET',
                        data: {
                            hl_id: hlId,
                            parent_hd_id: parentHdId,
                            clientId,
                            countryId
                        },
                        success: function(response) {
                            if (response.success && response.hlDetails) {
                                $dropdown.empty().append(`<option value="">Select ${levelName}</option>`);
                                $.each(response.hlDetails, (key, value) => {
                                    $dropdown.append(
                                        `<option value="${key}" data-hierarchy-name="${value}">${value}</option>`
                                    );
                                });
                                $dropdown.trigger('change.select2');
                            } else {
                                $('#validationErrorMessage').text(response.message ||
                                    `No data found for ${levelName}. Please try a different selection.`);
                                $('#validationError').removeClass('d-none');
                            }
                        },
                        error: () => {
                            $('#validationErrorMessage').text(
                                `Failed to fetch data for ${levelName}. Please try again.`);
                            $('#validationError').removeClass('d-none');
                        }
                    });
                }

                // Add onchange event to update subsequent dropdowns
                $dropdown.on('change', function() {
                    const selectedValue = $(this).val();
                    const currentIndex = parseInt($(this).closest('.hierarchy-dropdown').data('index'));

                    if (currentIndex < selectedIndex && selectedValue) {
                        const nextDropdown = $(`#hierarchy_dropdown_${currentIndex + 1}`);
                        if (nextDropdown.length) {
                            $.ajax({
                                url: "{{ route('org.hier.detail') }}",
                                type: 'GET',
                                data: {
                                    hl_id: levels[currentIndex + 1].id,
                                    parent_hd_id: selectedValue,
                                    clientId,
                                    countryId
                                },
                                success: function(response) {
                                    if (response.success && response.hlDetails) {
                                        nextDropdown.empty().append(
                                            `<option value="">Select ${levels[currentIndex + 1].name}</option>`
                                        );
                                        $.each(response.hlDetails, (key, value) => {
                                            nextDropdown.append(
                                                `<option value="${key}" data-hierarchy-name="${value}">${value}</option>`
                                            );
                                        });
                                        nextDropdown.trigger('change.select2');
                                    } else {
                                        nextDropdown.empty().append(
                                            `<option value="">Select ${levels[currentIndex + 1].name}</option>`
                                        );
                                        nextDropdown.trigger('change.select2');
                                        $('#validationErrorMessage').text(response.message ||
                                            `No data found for ${levels[currentIndex + 1].name}.`
                                        );
                                        $('#validationError').removeClass('d-none');
                                    }
                                },
                                error: () => {
                                    nextDropdown.empty().append(
                                        `<option value="">Select ${levels[currentIndex + 1].name}</option>`
                                    );
                                    nextDropdown.trigger('change.select2');
                                    $('#validationErrorMessage').text(
                                        `Failed to fetch data for ${levels[currentIndex + 1].name}.`
                                    );
                                    $('#validationError').removeClass('d-none');
                                }
                            });
                        }
                    }

                    // Clear subsequent dropdowns' data (but keep them visible)
                    for (let i = currentIndex + 2; i <= selectedIndex; i++) {
                        const subsequentDropdown = $(`#hierarchy_dropdown_${i}`);
                        if (subsequentDropdown.length) {
                            subsequentDropdown.empty().append(
                                `<option value="">Select ${levels[i].name}</option>`);
                            subsequentDropdown.trigger('change.select2');
                        }
                    }

                    clearSearchResults();
                });
            };

            // Initialize all dropdowns
            for (let i = 0; i <= selectedIndex; i++) {
                loadHierarchyDropdown(levels[i].id, null, levels[i].name, i, i > 0 ? $(`#hierarchy_dropdown_${i-1}`).val() :
                    null);
            }

            clearSearchResults();
        }

        // Toggle select all
        function toggleSelectAll() {
            const isChecked = $('#selectAllSwitch').is(':checked');
            const checkboxes = $('#searchResults .result-checkbox');
            const batchSize = 50;

            if (checkboxes.length > 100) {
                let index = 0;
                const processBatch = () => {
                    const end = Math.min(index + batchSize, checkboxes.length);
                    for (let i = index; i < end; i++) checkboxes[i].checked = isChecked;
                    index += batchSize;
                    if (index < checkboxes.length) setTimeout(processBatch, 0);
                };
                processBatch();
            } else {
                checkboxes.prop('checked', isChecked);
            }
        }
    </script>
@endsection
