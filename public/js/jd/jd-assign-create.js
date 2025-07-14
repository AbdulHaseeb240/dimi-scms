$(document).ready(function () {
    // Initialize Select2
    const dropdowns = [
        { id: 'pms_country_id', placeholder: 'Select Country' },
        { id: 'client_id', placeholder: 'Select Client' },
        { id: 'department_id', placeholder: 'Select Department' },
        { id: 'level', placeholder: 'Select Level' },
        { id: 'jadwal_list', placeholder: 'Select Jadwal' },
        { id: 'month', placeholder: 'Select Month' },
    ];
    dropdowns.forEach(d => {
        $(`#${d.id}`).select2({
            placeholder: d.placeholder,
            allowClear: true
        });
    });

    const years = window.years || [];
    const currentYear = new Date().getFullYear();
    const yearDropdown = $('#year');
    yearDropdown.empty().append('<option value="" disabled>Select Year</option>');
    years.forEach(year => {
        yearDropdown.append(`<option value="${year}">${year}</option>`);
    });
    yearDropdown.val(currentYear).prop('disabled', false).trigger('change.select2');

    function populateMonths(selectedYear) {
        const currentMonth = new Date().getMonth() + 1;
        const currentYear = new Date().getFullYear();
        const monthNames = window.months || [];
        const monthDropdown = $('#month');
        monthDropdown.empty().append('<option value="" disabled>Select Month</option>');

        if (parseInt(selectedYear) === currentYear) {
            for (let index = currentMonth - 1; index < monthNames.length; index++) {
                const monthValue = index + 1;
                monthDropdown.append(
                    `<option value="${monthValue}">${monthNames[index]}</option>`
                );
            }
            monthDropdown.val(currentMonth).prop('disabled', false).trigger('change.select2');
        } else if (parseInt(selectedYear) > currentYear) {
            for (let index = 0; index < monthNames.length; index++) {
                const monthValue = index + 1;
                monthDropdown.append(
                    `<option value="${monthValue}">${monthNames[index]}</option>`
                );
            }
            monthDropdown.val(1).prop('disabled', false).trigger('change.select2');
        }
    }

    populateMonths(yearDropdown.val());

    yearDropdown.on('change', function () {
        const selectedYear = $(this).val();
        populateMonths(selectedYear);
    });
    $('#pms_country_id, #client_id, #department_id, #level').prop('disabled', true);

    $('select').on('change', function () {
        $(`#${this.id}_error`).text('');
        $('#validationError').addClass('d-none');
    });

    $('#searchForm').on('submit', function (e) {
        e.preventDefault();
        if (validateSaveForm()) this.submit();
    });
});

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

// Validate Save form
function validateSaveForm() {
    $('.error-message').text('');
    $('#validationError').addClass('d-none');
    let isValid = true;

    const fields = [
        { id: 'month', message: 'This field is required' },
        { id: 'role_selection', message: 'This field is required' },
        { id: 'pms_country_id', message: 'This field is required' },
        { id: 'client_id', message: 'This field is required' },
        { id: 'department_id', message: 'This field is required', skip: $('#role_selection').val() === 'Nigran' },
        { id: 'level', message: 'This field is required' },
        { id: 'jadwal_id', message: 'This field is required' }
    ];

    fields.forEach(field => {
        const fieldValue = $(`#${field.id}`).val();
        if (!field.skip && (fieldValue === null || fieldValue === '' || fieldValue === undefined)) {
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

    const fields = [
        { id: 'month', message: 'This field is required' },
        { id: 'role_selection', message: 'This field is required' },
        { id: 'pms_country_id', message: 'This field is required' },
        { id: 'client_id', message: 'This field is required' },
        { id: 'department_id', message: 'This field is required', skip: $('#role_selection').val() === 'Nigran' },
        { id: 'level', message: 'This field is required' }
    ];

    fields.forEach(field => {
        const fieldValue = $(`#${field.id}`).val();
        if (!field.skip && (fieldValue === null || fieldValue === '' || fieldValue === undefined)) {
            $(`#${field.id}_error`).text(field.message);
            isValid = false;
        }
    });

    return isValid;
}

function search() {
    if (!validateSearchForm()) return;


    const role = $('#role_selection').val() || null;
    const clientId = $('#client_id').val() || null;

    const $levelOpt = $('#level option:selected');
    const levelText = $levelOpt.text().trim();
    const levelId = $levelOpt.data('hl-id') || null;
    const jadwalId = $('#jadwal_id').val();

    const hlIds = [];
    const hdIds = [];
    const hierarchyDropdowns = [];

    $('#hierarchyRow .hierarchy-dropdown select').each(function () {
        const $opt = $(this).find('option:selected');
        const hdId = $opt.val();
        if (!hdId) return;

        const hlId = $opt.data('hl_id');
        const name = $opt.data('hierarchy-name') || $opt.text().trim();

        hdIds.push(hdId);
        hlIds.push(hlId);
        hierarchyDropdowns.push({ hlId, hdId, name });
    });
    const lastHlId = hlIds.length ? hlIds[hlIds.length - 1] : levelId;

    $.ajax({
        url: window.AppRoutes.searchHierarchy,
        type: 'POST',
        dataType: 'json',
        data: {
            _token: window.CSRF_TOKEN,
            client_id: clientId,
            hl_id_limit: levelId,
            hl_id: lastHlId,
            'hd_id[]': hdIds,
            jadwal_id: jadwalId
        },
        success: function (response) {
            if (response.success) {
                let resultHtml = '';
                const assignedHierarchyIds = response.assigned_hierarchy_ids || [];
                if (Object.keys(response.data).length > 0) {
                    $.each(response.data, function (id, value) {
                        const isChecked = assignedHierarchyIds.includes(parseInt(id)) ? 'checked' : '';
                        resultHtml += `
                            <div class="result-item">
                                <div class="check-container">
                                    <input type="checkbox" class="result-checkbox" name="hierarchy_ids[]" value="${id}" ${isChecked} />
                                    <span class="checkmark check-info ms-2"></span>
                                    <span>${value} - ${role || 'Not Selected'}</span>
                                </div>
                            </div>
                        `;
                    });
                } else {
                    const displayText = (hierarchyDropdowns.length ? hierarchyDropdowns[hierarchyDropdowns.length - 1].name : levelText) + ` - ${role || 'Not Selected'}`;

                    const isChecked = assignedHierarchyIds.includes(parseInt(lastHlId)) ? 'checked' : '';
                    if (hdIds.length > 0) {

                        const isChecked = assignedHierarchyIds.includes(parseInt(lastHlId)) ? 'checked' : '';

                        resultHtml = `<div class="result-item">
                            <div class="check-container">
                            <input type="checkbox" class="result-checkbox" name="hierarchy_ids[]" value="${lastHlId}" ${isChecked} />
                            <span class="checkmark check-info ms-2"></span>
                            <span>${displayText}</span>
                            </div>
                            </div>`;

                    }


                }
                $('#searchResults').html(resultHtml);
                if ($('#selectAllSwitch').is(':checked')) {
                    $('#searchResults .result-checkbox').prop('checked', true);
                }
            } else {
                $('#validationErrorMessage').text(response.message || 'Failed to fetch search results.');
                $('#validationError').removeClass('d-none');
            }
        },
        error: function (xhr) {
            $('#validationErrorMessage').text(xhr.responseJSON?.message || 'Failed to fetch search results.');
            $('#validationError').removeClass('d-none');
        }
    });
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
                <select name="hierarchy_levels[]" id="${dropdownId}"  class="form-select select2-icons hierarchy-level">
                    <option value="">Select ${levelName}</option>
                </select>
            </div>
        `;

        $('#hierarchyRow').append(dropdownHtml);
        const $dropdown = $(`#${dropdownId}`);

        $dropdown.select2({
            placeholder: `Select ${levelName}`,
            allowClear: true
        }).trigger('change.select2');

        if (index === 0 || prevDropdownValue) {
            $.ajax({
                url: window.AppRoutes.orgHierDetail,
                type: 'GET',
                data: { hl_id: hlId, parent_hd_id: parentHdId, clientId, countryId },
                success: function (response) {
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

document.getElementById('searchForm').addEventListener('submit', function () {
    document.getElementById('saveButton').disabled = true;
    document.getElementById('saveButton').innerText = 'Submitting...';
});