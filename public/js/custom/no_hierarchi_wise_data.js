
$(document).ready(function () {
    
    $('#role_selection').on('change', function () {
        toggleDropdowns();
    });

    if ($('#role_selection').val()) {
        toggleDropdowns();
        $('#pms_country_id').trigger('change');
        $('#client_id').trigger('change');
        $('#department_id').trigger('change');
        $('#level').trigger('change');
    }
    // Initialize Select2
    const dropdowns = [
        { id: 'pms_country_id', placeholder: 'Select Country' },
        { id: 'client_id', placeholder: 'Select Client' },
        { id: 'department_id', placeholder: 'Select Department' },
        { id: 'level', placeholder: 'Select Level' },
    ];
    dropdowns.forEach(d => {
        $(`#${d.id}`).select2({
            placeholder: d.placeholder,
            allowClear: false
        });
    });


    $('select').on('change', function () {
        $(`#${this.id}_error`).text('');
        $('#validationError').addClass('d-none');
    });

    $('#searchForm').on('submit', function (e) {
        e.preventDefault();
        console.log('Form submission triggered');
        const formData = $(this).serializeArray();
        console.log('Form data:', formData);
        if (validateSaveForm()) {
            console.log('Validation passed, submitting form');
            // $('#saveButton').prop('disabled', true).text('Submitting...');
            this.submit();
        } else {
            console.log('Validation failed');
            $('#saveButton').prop('disabled', false).text('Save');
        }
    });
});

function clearSearchResults() {
    $('#searchResults').empty();
    $('#validationError').addClass('d-none');
}

function toggleDropdowns() {
    const role = $('#role_selection').val();
    const $deptContainer = $('#department_container');
    const $deptDropdown = $('#department_id');

    $('#pms_country_id').prop('disabled', true).val('').trigger('change');
    $('#client_id').prop('disabled', true).empty().append('<option value="">Select Client</option>').trigger('change');
    $deptDropdown.prop('disabled', true).empty().append('<option value="">Select Department</option>').trigger('change');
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



function loadClients() {
    const countryId = $('#pms_country_id').val();
    const $clientDropdown = $('#client_id');
    const $deptDropdown = $('#department_id');
    const $levelDropdown = $('#level');

    $clientDropdown.empty().append('<option value="">Select Client</option>').prop('disabled', true).trigger('change');
    $deptDropdown.empty().append('<option value="">Select Department</option>').prop('disabled', true).trigger('change');
    $levelDropdown.empty().append('<option value="">Select Level</option>').prop('disabled', true).trigger('change');
    $('#hierarchyRow').find('.hierarchy-dropdown').remove();

    if (!countryId) return;
    $.ajax({
        url: window.AppRoutes.clients,
        type: 'GET',
        data: { countryId },
        beforeSend: () => $clientDropdown.prop('disabled', true),
        success: function (response) {
            console.log('Clients response:', response); // Debugging
            $clientDropdown.empty().append('<option value="">Select Client</option>');
            if (response.success && response.data) {
                $.each(response.data, (key, client) => {
                    $clientDropdown.append(`<option value="${key}">${client}</option>`);
                });
                $clientDropdown.prop('disabled', false).trigger('change.select2');
            } else {
                $('#validationErrorMessage').text('No clients found! Please select a different country.');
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

function loadHierarchyLevels() {
    const clientId = $('#client_id').val();
    const role = $('#role_selection').val();
    const $deptDropdown = $('#department_id');
    const $deptContainer = $('#department_container');
    const $levelDropdown = $('#level');

    $deptDropdown.empty().append('<option value="">Select Department</option>').prop('disabled', true).trigger('change');
    $levelDropdown.empty().append('<option value="">Select Level</option>').prop('disabled', true).trigger('change');
    $('#hierarchyRow').find('.hierarchy-dropdown').remove();

    if (!clientId) return;

    if (role !== 'Nigran') {
        $.ajax({
            url: window.AppRoutes.clientDepartments,
            type: 'GET',
            data: { clientId },
            beforeSend: () => $deptDropdown.prop('disabled', true),
            success: function (response) {
                console.log('Departments response:', response); // Debugging
                $deptDropdown.empty().append('<option value="">Select Department</option>');
                if (response.success && response.data) {
                    $.each(response.data, (key, dept) => {
                        $deptDropdown.append(`<option value="${key}">${dept}</option>`);
                    });
                    $deptDropdown.prop('disabled', false).trigger('change.select2');
                } else {
                    $('#validationErrorMessage').text('No departments found! Please select a different client.');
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

    $.ajax({
        url: window.AppRoutes.hierLevels,
        type: 'GET',
        data: { clientId },
        beforeSend: () => $levelDropdown.prop('disabled', true),
        success: function (response) {
            console.log('Hierarchy levels response:', response); // Debugging
            $levelDropdown.empty().append('<option value="">Select Level</option>');
            if (response.success && response.data?.length > 0) {
                $.each(response.data, (key, level) => {
                    if (level.id !== 48) {
                        $levelDropdown.append(
                            `<option value="${level.id}" data-hl-id="${level.id}" data-hl-name="${level.hl_name}">${level.hl_name}</option>`
                        );
                    }
                });
                $levelDropdown.prop('disabled', false).trigger('change.select2');
            } else {
                $('#validationErrorMessage').text(response.message || 'No hierarchy levels found!');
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

function loadDependentHierarchies() {
    const selectedOption = $('#level').find('option:selected');
    const hlId = parseInt(selectedOption.data('hl-id'));
    const clientId = $('#client_id').val();
    const countryId = $('#pms_country_id').val();

    $('#hierarchyRow').find('.hierarchy-dropdown').remove();
    if (!hlId || !clientId || !countryId) {
        console.log('Missing required fields for hierarchy dropdowns:', { hlId, clientId, countryId });
        return;
    }

    const levels = [];
    $('#level option').each(function () {
        const $option = $(this);
        if ($option.val()) {
            levels.push({
                id: parseInt($option.data('hl-id')),
                name: $option.data('hl-name'),
                value: $option.val()
            });
        }
    });
    console.log('Levels for hierarchy dropdowns:', levels);

    const selectedIndex = $('#level option').index(selectedOption) - 1;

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

        $dropdown.select2({
            placeholder: `Select ${levelName}`,
            allowClear: false
        }).trigger('change.select2');

        if (index === 0 || prevDropdownValue) {
            $.ajax({
                url: window.AppRoutes.orgHierDetail,
                type: 'GET',
                data: { hl_id: hlId, parent_hd_id: parentHdId, clientId, countryId },
                success: function (response) {
                    console.log(`Hierarchy dropdown ${dropdownId} response:`, response);
                    if (response.success && response.hlDetails) {
                        $dropdown.empty().append(`<option value="">Select ${levelName}</option>`);
                        $.each(response.hlDetails, (key, value) => {
                            $dropdown.append(
                                `<option value="${key}" data-hierarchy-name="${value}" data-hl_id="${hlId}">${value}</option>`
                            );
                        });
                        $dropdown.trigger('change.select2');
                    } else {
                        $('#validationErrorMessage').text(response.message || `No data found for ${levelName}. Please try a different selection.`);
                        $('#validationError').removeClass('d-none');
                    }
                },
                error: () => {
                    $('#validationErrorMessage').text(`Failed to fetch data for ${levelName}. Please try again.`);
                    $('#validationError').removeClass('d-none');
                }
            });
        }

        $dropdown.on('change', function () {
            const selectedValue = $(this).val();
            console.log(`Hierarchy dropdown ${dropdownId} changed:`, selectedValue);
            const currentIndex = parseInt($(this).closest('.hierarchy-dropdown').data('index'));

            if (!selectedValue) {
                for (let i = currentIndex + 1; i <= selectedIndex; i++) {
                    const nextDropdown = $(`#hierarchy_dropdown_${i}`);
                    if (nextDropdown.length) {
                        nextDropdown.empty().append(`<option value="">Select ${levels[i].name}</option>`);
                        nextDropdown.trigger('change.select2');
                    }
                }
                clearSearchResults();
                return;
            }

            if (currentIndex < selectedIndex && selectedValue) {
                const nextHlId = levels[currentIndex + 1].id;
                const nextLevelName = levels[currentIndex + 1].name;
                const nextDropdown = $(`#hierarchy_dropdown_${currentIndex + 1}`);

                if (nextDropdown.length) {
                    $.ajax({
                        url: window.AppRoutes.orgHierDetail,
                        type: 'GET',
                        data: {
                            hl_id: nextHlId,
                            parent_hd_id: selectedValue,
                            clientId,
                            countryId
                        },
                        success: function (response) {
                            console.log(`Next hierarchy dropdown ${nextLevelName} response:`, response);
                            nextDropdown.empty().append(`<option value="">Select ${nextLevelName}</option>`);
                            if (response.success && response.hlDetails) {
                                $.each(response.hlDetails, (key, value) => {
                                    nextDropdown.append(
                                        `<option value="${key}" data-hierarchy-name="${value}" data-hl_id="${nextHlId}">${value}</option>`
                                    );
                                });
                            }
                            nextDropdown.trigger('change.select2');
                        },
                        error: () => {
                            nextDropdown.empty().append(`<option value="">Select ${nextLevelName}</option>`);
                            nextDropdown.trigger('change.select2');
                            $('#validationErrorMessage').text(`Failed to fetch data for ${nextLevelName}.`);
                            $('#validationError').removeClass('d-none');
                        }
                    });
                }
            }

            for (let i = currentIndex + 2; i <= selectedIndex; i++) {
                const subsequentDropdown = $(`#hierarchy_dropdown_${i}`);
                if (subsequentDropdown.length) {
                    subsequentDropdown.empty().append(`<option value="">Select ${levels[i].name}</option>`);
                    subsequentDropdown.trigger('change.select2');
                }
            }

            clearSearchResults();
        });
    };

    for (let i = 0; i <= selectedIndex; i++) {
        const parentValue = i > 0 ? $(`#hierarchy_dropdown_${i - 1}`).val() : null;
        loadHierarchyDropdown(levels[i].id, null, levels[i].name, i, parentValue);
    }

    clearSearchResults();
}

function clearSearchResults() {
    $('#searchResults').empty();
    $('#validationError').addClass('d-none');
}

