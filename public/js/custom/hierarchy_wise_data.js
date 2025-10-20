$(document).ready(function () {
    toggleDropdowns();
    loadClients();
    const dropdowns = [{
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
        id: 'jadwal_list',
        placeholder: 'Select Jadwal'
    },
    {
        id: 'month',
        placeholder: 'Select Month'
    },
    ];
    dropdowns.forEach(d => {
        const $select = $(`#${d.id}`);
        $select.select2({
            placeholder: d.placeholder,
            allowClear: false
        });

        // Set selected value after initialization
        const selectedValue = $select.find('option[selected]').val();
        if (selectedValue) {
            $select.val(selectedValue).trigger('change');
        }
    });
    // Toggle dropdowns


})
function toggleDropdowns() {
    const role = $('#role_selection option:selected').val();

    const $deptContainer = $('#department_container');
    const $deptDropdown = $('#department_id');

    $('#pms_country_id').prop('disabled', true).val('').trigger('change');
    $('#client_id').prop('disabled', true).empty().append('<option value="">Select Client</option>').trigger('change');
    $deptDropdown.prop('disabled', true).empty().append('<option value="">Select Department</option>').trigger('change');
    $('#level').prop('disabled', true).empty().append('<option value="">Select Level</option>').trigger('change');
    $('#hierarchyRow').find('.hierarchy-dropdown').remove();

    if (role) {
        $('#pms_country_id').prop('disabled', false);
        if (role == 'Nigran') {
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
// function validateSaveForm() {
//     $('.error-message').text('');
//     $('#validationError').addClass('d-none');
//     let isValid = true;

//     const fields = [
//         {
//             id: 'role_selection',
//             message: 'This field is required'
//         },
//         {
//             id: 'pms_country_id',
//             message: 'This field is required'
//         },
//         {
//             id: 'client_id',
//             message: 'This field is required'
//         },
//         {
//             id: 'department_id',
//             message: 'This field is required',
//             skip: $('#role_selection').val() == 'Nigran'
//         },
//         {
//             id: 'level',
//             message: 'This field is required'
//         },
//         {
//             id: 'jadwal_id',
//             message: 'This field is required'
//         }
//     ];

//     fields.forEach(field => {
//         const fieldValue = $(`#${field.id}`).val();
//         if (!field.skip && (fieldValue === null || fieldValue === '' || fieldValue === undefined)) {
//             $(`#${field.id}_error`).text(field.message);
//             isValid = false;
//         }
//     });

//     return isValid;
// }

// Load clients
function loadClients() {
    const countryId = $('#pms_country_id').val();
    const $clientDropdown = $('#client_id');
    const $deptDropdown = $('#department_id');
    const $levelDropdown = $('#level');

    if (!countryId) return;

    $.ajax({
        url: window.AppRoutes.clients,
        type: 'GET',
        data: { countryId },
        beforeSend: () => $clientDropdown.prop('disabled', true),
        success: function (response) {
            $clientDropdown.empty().append('<option value="">Select Client</option>');

            if (response.success && response.data) {
                const clientName = response.data[sessionClientId];
                if (clientName) {
                    $clientDropdown.append(`<option value="${sessionClientId}" selected>${clientName}</option>`);
                    $clientDropdown.prop('disabled', false).val(sessionClientId).trigger('change.select2');
                } else {
                    $('#validationErrorMessage').text('No clients found! Please select a different country.');
                    $('#validationError').removeClass('d-none');
                }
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

// Load hierarchy levels and departments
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

    // Load departments if not Nigran
    if (role !== 'Nigran') {
        $.ajax({
            url: window.AppRoutes.clientDepartments,
            type: 'GET',
            data: { clientId },
            beforeSend: () => $deptDropdown.prop('disabled', true),
            success: function (response) {
                $deptDropdown.empty().append('<option value="">Select Department</option>');
                if (response.success && response.data) {
                    // Check if sessionDepartmentId exists in response.data
                    if (sessionDepartmentId && response.data[sessionDepartmentId]) {
                        // Only append the pre-filled department option
                        $deptDropdown.append(
                            `<option value="${sessionDepartmentId}" selected>${response.data[sessionDepartmentId]}</option>`
                        );
                    } else {
                        // If sessionDepartmentId is not valid, append all departments
                        $.each(response.data, (key, dept) => {
                            const isSelected = key == sessionDepartmentId ? 'selected' : '';
                            $deptDropdown.append(`<option value="${key}" ${isSelected}>${dept}</option>`);
                        });
                    }
                    $deptDropdown.prop('disabled', false).val(sessionDepartmentId).trigger('change.select2');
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

    // Load hierarchy levels
    $.ajax({
        url: window.AppRoutes.hierLevels,
        type: 'GET',
        data: { clientId },
        beforeSend: () => $levelDropdown.prop('disabled', true),
        success: function (response) {
            $levelDropdown.empty().append('<option value="">Select Level</option>');

            if (response.success && response.data?.length > 0) {
                let levels = response.data.filter(level => level.id !== 48);
                const selectedIndex = levels.findIndex(level => level.id == sessionHierarchyLevelId);

                $.each(levels, (key, level) => {
                    const isSelected = level.id == sessionHierarchyLevelId ? 'selected' : '';
                    const hideClass = key < selectedIndex ? 'hide-above-level' : '';
                    $levelDropdown.append(
                        `<option value="${level.id}" class="${hideClass}" data-hl-id="${level.id}" data-hl-name="${level.hl_name}" ${isSelected}>
                ${level.hl_name}
            </option>`
                    );
                });

                // Re-initialize Select2
                $levelDropdown.select2('destroy').select2();

                // On open, hide upper-level options visually
                if ($('#hideAboveLevelStyle').length === 0) {
                    $('<style id="hideAboveLevelStyle">.select2-results__option.hide-above-level { display: none !important; }</style>').appendTo('head');
                }
                $levelDropdown.off('select2:open').on('select2:open', function () {
                    setTimeout(function () {
                        $('.select2-results__option').each(function () {
                            const resultText = $(this).text().trim();
                            const correspondingOption = $levelDropdown.find('option').filter(function () {
                                return $(this).text().trim() === resultText;
                            });

                            if (correspondingOption.hasClass('hide-above-level')) {
                                $(this).addClass('hide-above-level');
                            }
                        });
                    }, 0); // Ensure options are rendered
                });

                $levelDropdown.prop('disabled', false).val(sessionHierarchyLevelId).trigger('change.select2');
            }
            else {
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

// Load dependent hierarchies
function loadDependentHierarchies() {
    const selectedOption = $('#level').find('option:selected');
    const hlId = parseInt(selectedOption.data('hl-id'));
    const clientId = $('#client_id').val();
    const countryId = $('#pms_country_id').val();

    $('#hierarchyRow').find('.hierarchy-dropdown').remove();
    if (!hlId || !clientId || !countryId) return;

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
                    if (response.success && response.hlDetails) {
                        $dropdown.empty().append(`<option value="">Select ${levelName}</option>`);

                        // Populate dropdown options
                        $.each(response.hlDetails, (key, value) => {
                            const isSelected = window.hierarchyDetails && window.hierarchyDetails[index] == key ? 'selected' : '';
                            // Add class to hide non-selected options if prefilled
                            const hideClass = window.hierarchyDetails && window.hierarchyDetails[index] && window.hierarchyDetails[index] != key ? 'hide-option' : '';
                            $dropdown.append(
                                `<option value="${key}" data-hierarchy-name="${value}" data-hl_id="${hlId}" class="${hideClass}" ${isSelected}>${value}</option>`
                            );
                        });

                        // Prefill the dropdown with the value from window.hierarchyDetails
                        if (window.hierarchyDetails && window.hierarchyDetails[index]) {
                            $dropdown.val(window.hierarchyDetails[index]).trigger('change.select2');
                            $dropdown.trigger('change');
                        }

                        // Hide non-selected options in Select2 dropdown
                        $dropdown.off('select2:open').on('select2:open', function () {
                            setTimeout(function () {
                                $('.select2-results__option').each(function () {
                                    const resultText = $(this).text().trim();
                                    const correspondingOption = $dropdown.find('option').filter(function () {
                                        return $(this).text().trim() === resultText;
                                    });

                                    if (correspondingOption.hasClass('hide-option')) {
                                        $(this).addClass('hide-option');
                                    }
                                });
                            }, 0); // Ensure options are rendered
                        });

                        // Add CSS to hide non-selected options
                        if ($('#hideOptionStyle').length === 0) {
                            $('<style id="hideOptionStyle">.select2-results__option.hide-option { display: none !important; }</style>').appendTo('head');
                        }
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
                            nextDropdown.empty().append(`<option value="">Select ${nextLevelName}</option>`);
                            if (response.success && response.hlDetails) {
                                $.each(response.hlDetails, (key, value) => {
                                    const isSelected = window.hierarchyDetails && window.hierarchyDetails[currentIndex + 1] == key ? 'selected' : '';

                                    // Only append the option if it should be visible (prefilled or no prefill filter)
                                    if (!window.hierarchyDetails || !window.hierarchyDetails[currentIndex + 1] || window.hierarchyDetails[currentIndex + 1] == key) {
                                        nextDropdown.append(
                                            `<option value="${key}" data-hierarchy-name="${value}" data-hl_id="${nextHlId}" ${isSelected}>${value}</option>`
                                        );
                                    }
                                });


                                // Prefill the next dropdown with the value from window.hierarchyDetails
                                if (window.hierarchyDetails && window.hierarchyDetails[currentIndex + 1]) {
                                    nextDropdown.val(window.hierarchyDetails[currentIndex + 1]).trigger('change.select2');
                                    nextDropdown.trigger('change');
                                }

                                // Hide non-selected options in Select2 dropdown
                                nextDropdown.off('select2:open').on('select2:open', function () {
                                    setTimeout(function () {
                                        $('.select2-results__option').each(function () {
                                            const resultText = $(this).text().trim();
                                            const correspondingOption = nextDropdown.find('option').filter(function () {
                                                return $(this).text().trim() === resultText;
                                            });

                                            if (correspondingOption.hasClass('hide-option')) {
                                                $(this).addClass('hide-option');
                                            }
                                        });
                                    }, 0); // Ensure options are rendered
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
        loadHierarchyDropdown(levels[i].id, parentValue, levels[i].name, i, parentValue);
    }

    clearSearchResults();
}
// Clear search results
function clearSearchResults() {
    $('#searchResults').empty();
    $('#validationError').addClass('d-none');
}
