$(document).ready(function() {
    // Initialize Select2
    try {
        $('#pms_country_id, #client_id, #department_id, #multi_department_id, #level, .select-basic-multiple-four').select2({
            placeholder: 'Select an option',
            allowClear: false
        });
    } catch (e) {
        console.error('Select2 initialization error:', e);
    }

    // Initialize form state
    function initializeFormState() {
        const levelTask = $('#level_task').val();

        // Default hide all conditional fields
        $('#meetingTypeField, #countryField, #clientField, #departField, #levelField, #multiDepartField').addClass('conditional-field').hide();
        $('#validationCustom03, #pms_country_id, #client_id, #department_id, #level, #multi_department_id').prop('required', false);

        if (levelTask !== '1') {
            $('#validationCustom03').val('').trigger('change.select2');
            $('#pms_country_id').val(null).trigger('change.select2');
            $('#client_id').val(null).trigger('change.select2');
            $('#department_id').val(null).trigger('change.select2');
            $('#multi_department_id').val(null).trigger('change.select2');
            $('#level').val(null).trigger('change.select2');
        }

        if (levelTask === '1') {
            $('#meetingTypeField, #countryField, #clientField, #levelField').removeClass('conditional-field').show();
            $('#validationCustom03, #pms_country_id, #client_id, #level').prop('required', true);
            toggleDepartmentFields();
        }

        toggleTargetField();
    }

    function toggleDepartmentFields() {
        const meetingType = $('#validationCustom03').val();

        if (meetingType === '1') {
            $('#departField').removeClass('conditional-field').show();
            $('#multiDepartField').addClass('conditional-field').hide();
            $('#department_id').prop('disabled', false).prop('required', true);
            $('#multi_department_id').prop('disabled', true).prop('required', false).val(null).trigger('change.select2');
        } else if (meetingType === '2') {
            $('#multiDepartField').removeClass('conditional-field').show();
            $('#departField').addClass('conditional-field').hide();
            $('#multi_department_id').prop('disabled', false).prop('required', true);
            $('#department_id').prop('disabled', true).prop('required', false).val('').trigger('change.select2');
        } else {
            $('#departField, #multiDepartField').addClass('conditional-field').hide();
            $('#department_id, #multi_department_id').prop('disabled', true).prop('required', false).val(null).trigger('change.select2');
        }
    }

    function toggleTargetField() {
        const replyOption = $('#replyOption').val();
        if (replyOption === '3') {
            $('#targetField').addClass('conditional-field').hide();
            $('#validationCustom09').prop('required', false).val('');
        } else {
            $('#targetField').removeClass('conditional-field').show();
            $('#validationCustom09').prop('required', true);
        }
    }

    // Dynamic Point Setting Fields
    let fieldIndex = $('.dynamic-field-set').length || 1;

    $('.add-point-setting').on('click', function () {
        addNewFieldSet(fieldIndex);
        fieldIndex++;
    });

    $(document).on('click', '.remove-point-setting', function () {
        $(this).closest('.dynamic-field-set').remove();
    });

    function addNewFieldSet(index) {
        var newFieldSet = `
            <div class="dynamic-field-set row g-3" data-index="${index}">
                <div class="col-md-3">
                    <input class="form-control" id="start${index}" name="point_settings[${index}][start]" required type="number" placeholder="Start">
                    <div class="invalid-feedback">Please provide a valid start.</div>
                </div>
                <div class="col-md-3">
                    <input class="form-control" id="end${index}" name="point_settings[${index}][end]" required type="number" placeholder="End">
                    <div class="invalid-feedback">Please provide a valid end.</div>
                </div>
                <div class="col-md-3">
                    <input class="form-control" id="number_obtain${index}" name="point_settings[${index}][number_obtain]" required type="number" placeholder="Number Obtained">
                    <div class="invalid-feedback">Please provide a valid number obtained.</div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="status${index}" name="point_settings[${index}][status]" required>
                        <option disabled selected value="">select the option</option>
                        ${Object.entries(window.taskData.pointSettingStatusOptions).map(([value, label]) => `<option value="${value}">${label}</option>`).join('')}
                    </select>
                    <div class="invalid-feedback">Please select a valid status.</div>
                    <div class="dynamic-field-actions">
                        <i class="fa fa-trash text-danger remove-point-setting" style="cursor: pointer;"></i>
                    </div>
                </div>
            </div>`;
        $('#pointSettingFields').append(newFieldSet);
    }

    // Form validation
    $('.app-form').on('submit', function (e) {
        const $multiDepartField = $('#multi_department_id');
        if ($multiDepartField.prop('required') && $multiDepartField.val() === null) {
            e.preventDefault();
            e.stopPropagation();
            $multiDepartField[0].setCustomValidity('Please select at least one department.');
        } else {
            $multiDepartField[0].setCustomValidity('');
        }
        if (!this.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        $(this).addClass('was-validated');
    });

    $('#multi_department_id').on('change', function () {
        if ($(this).val() !== null) {
            $(this)[0].setCustomValidity('');
        }
    });

    // Event listeners
    $('#level_task').on('change', function() {
        initializeFormState();
    });

    $('#validationCustom03').on('change', function() {
        toggleDepartmentFields();
    });

    $('#replyOption').on('change', function() {
        toggleTargetField();
    });

    $('#pms_country_id').on('change', loadClients);
    $('#client_id').on('change', loadHierarchyLevels);
    $('#department_id').on('change', clearSearchResults);
    $('#level').on('change', loadDependentHierarchies);

    // Initialize on load
    initializeFormState();
});

$(document).ready(function() {
    $('#myForm').on('submit', async function(e) {
        e.preventDefault();
        const $form = $(this);
        const $button = $form.find('button[type="submit"]');
 
        if ($form[0].checkValidity()) {
            $button.prop('disabled', true);
            $button.html('Saving...');
 
            try {
                const response = await $.ajax({
                    url: $form.attr('action'),
                    type: $form.attr('method'),
                    data: new FormData($form[0]),
                    processData: false,
                    contentType: false
                });
 
                $button.html('Saved');
                window.location.href = '/task';
            } catch (error) {
                $button.html('Save');
            }
        } else {
            $form[0].reportValidity();
        }
    });
});

// AJAX functions
function clearSearchResults() {
    $('#searchResults').empty();
}

function loadClients() {
    const countryId = $('#pms_country_id').val();
    const $clientDropdown = $('#client_id');
    const $deptDropdown = $('#department_id');
    const $multiDeptDropdown = $('#multi_department_id');
    const $levelDropdown = $('#level');

    $clientDropdown.empty().append('<option value="">Select Client</option>').prop('disabled', true).trigger('change.select2');
    $deptDropdown.empty().append('<option value="">Select Department</option>').prop('disabled', true).trigger('change.select2');
    $multiDeptDropdown.empty().append('<option value="" disabled>Select the departments</option>').prop('disabled', true).trigger('change.select2');
    $levelDropdown.empty().append('<option value="">Select Level</option>').prop('disabled', true).trigger('change.select2');

    if (!countryId) return;

    $.ajax({
        url: window.AppRoutes.clients,
        type: 'GET',
        data: { countryId },
        beforeSend: () => $clientDropdown.prop('disabled', true),
        success: function(response) {
            $clientDropdown.empty().append('<option value="">Select Client</option>');
            if (response.success && response.data) {
                $.each(response.data, (key, client) => {
                    $clientDropdown.append(`<option value="${key}">${client}</option>`);
                });
                $clientDropdown.prop('disabled', false).trigger('change.select2');
            }
        },
        complete: () => $clientDropdown.prop('disabled', false)
    });
}

function loadHierarchyLevels() {
    const clientId = $('#client_id').val();
    const $deptDropdown = $('#department_id');
    const $multiDeptDropdown = $('#multi_department_id');
    const $levelDropdown = $('#level');

    $deptDropdown.empty().append('<option value="">Select Department</option>').prop('disabled', true).trigger('change.select2');
    $multiDeptDropdown.empty().append('<option value="" disabled>Select the departments</option>').prop('disabled', true).trigger('change.select2');
    $levelDropdown.empty().append('<option value="">Select Level</option>').prop('disabled', true).trigger('change.select2');

    if (!clientId) return;

    $.ajax({
        url: window.AppRoutes.clientDepartments,
        type: 'GET',
        data: { clientId },
        beforeSend: () => {
            $deptDropdown.prop('disabled', true);
            $multiDeptDropdown.prop('disabled', true);
        },
        success: function(response) {
            $deptDropdown.empty().append('<option value="">Select Department</option>');
            $multiDeptDropdown.empty().append('<option value="" disabled>Select the departments</option>');
            if (response.success && response.data) {
                $.each(response.data, (key, dept) => {
                    $deptDropdown.append(`<option value="${key}">${dept}</option>`);
                    $multiDeptDropdown.append(`<option value="${key}">${dept}</option>`);
                });
                $deptDropdown.prop('disabled', false).trigger('change.select2');
                $multiDeptDropdown.prop('disabled', false).trigger('change.select2');
            }
        },
        complete: () => {
            $deptDropdown.prop('disabled', false);
            $multiDeptDropdown.prop('disabled', false);
        }
    });

    $.ajax({
        url: window.AppRoutes.hierarchyLevels,
        type: 'GET',
        data: { clientId },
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
            }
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

    clearSearchResults();
}