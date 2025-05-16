$(document).ready(function () {
    // Initialize Select2 for single-select dropdowns
    $('#pms_country_id, #client_id, #department_id, #level').select2({
        placeholder: 'Select an option',
        allowClear: false
    });

    // Initialize Select2 for multi-select dropdowns
    $('.select-basic-multiple-four').select2({
        placeholder: 'Select multiple options',
        allowClear: true
    });

    // Bind change events
    $('#pms_country_id').on('change', loadClients);
    $('#client_id').on('change', loadHierarchyLevels);
    $('#department_id').on('change', clearSearchResults);
    $('#level').on('change', loadDependentHierarchies);

    // Handle meeting type change
    $('#validationCustom03').on('change', function () {
        const meetingType = $(this).val();
        $('#countryField, #clientField, #levelField').removeClass('conditional-field');
        if (meetingType === '2') {
            $('#multiDepartField').removeClass('conditional-field');
            $('#departField').addClass('conditional-field');
            $('#department_id').prop('disabled', true).val('').trigger('change');
            $('#multi_department_id').prop('disabled', false).prop('required', true);
        } else {
            $('#departField').removeClass('conditional-field');
            $('#multiDepartField').addClass('conditional-field');
            $('#multi_department_id').prop('disabled', true).prop('required', false).val('').trigger('change.select2');
            $('#department_id').prop('disabled', false);
        }
    });

    // Handle reply option change
    $('#replyOption').on('change', function () {
        const replyOption = $(this).val();
        const $targetField = $('#targetField');
        const $targetInput = $('#validationCustom09');
        if (replyOption === 'comparison') {
            $targetField.addClass('conditional-field');
            $targetInput.prop('required', false).val('');
        } else {
            $targetField.removeClass('conditional-field');
            $targetInput.prop('required', true);
        }
    });

    // Initialize form with task data
    if (window.taskData.meeting_type) {
        $('#meetingTypeField').removeClass('conditional-field');
        if (window.taskData.meeting_type === '2' || window.taskData.department_id.length > 1) {
            $('#multiDepartField').removeClass('conditional-field');
            $('#departField').addClass('conditional-field');
            $('#multi_department_id').prop('disabled', false).prop('required', true);
            $('#department_id').prop('disabled', true);
        } else {
            $('#departField').removeClass('conditional-field');
            $('#multiDepartField').addClass('conditional-field');
            $('#multi_department_id').prop('disabled', true).prop('required', false);
            $('#department_id').prop('disabled', false);
        }
        $('#countryField, #clientField, #levelField').removeClass('conditional-field');
    }

    // Initialize target field based on reply_option
    if (window.taskData.reply_option === 'comparison') {
        $('#targetField').addClass('conditional-field');
        $('#validationCustom09').prop('required', false).val('');
    } else {
        $('#targetField').removeClass('conditional-field');
        $('#validationCustom09').prop('required', true);
    }

    // Trigger AJAX to load clients, departments, levels
    if (window.taskData.pms_country_id) {
        $('#pms_country_id').val(window.taskData.pms_country_id).trigger('change');
    }

    // Add point setting fields dynamically
    $('.add-point-setting').on('click', function () {
        const index = $('#pointSettingFields .dynamic-field-set').length;
        const pointSettingHtml = `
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
                        <option disabled value="" selected>select the option</option>
                        ${Object.entries(window.taskData.pointSettingStatusOptions).map(([value, label]) => `<option value="${value}">${label}</option>`).join('')}
                    </select>
                    <div class="invalid-feedback">Please select a valid status.</div>
                    <div class="dynamic-field-actions">
                        <i class="fa fa-trash text-danger remove-point-setting" style="cursor: pointer;"></i>
                    </div>
                </div>
            </div>
        `;
        $('#pointSettingFields').append(pointSettingHtml);
    });

    // Remove point setting fields
    $(document).on('click', '.remove-point-setting', function () {
        $(this).closest('.dynamic-field-set').remove();
    });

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

    // Clear multi-department validation on change
    $('#multi_department_id').on('change', function () {
        if ($(this).val() !== null) {
            $(this)[0].setCustomValidity('');
        }
    });
});

function clearSearchResults() {
    $('#searchResults').empty();
}

function loadClients() {
    const countryId = $('#pms_country_id').val();
    const $clientDropdown = $('#client_id');
    const $deptDropdown = $('#department_id');
    const $multiDeptDropdown = $('#multi_department_id');
    const $levelDropdown = $('#level');

    $clientDropdown.empty().append('<option value="">Select Client</option>').prop('disabled', true).trigger('change');
    $levelDropdown.empty().append('<option value="">Select Level</option>').prop('disabled', true).trigger('change');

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
                if (window.taskData.client_id) {
                    $clientDropdown.val(window.taskData.client_id).trigger('change');
                }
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

    $levelDropdown.empty().append('<option value="">Select Level</option>').prop('disabled', true).trigger('change');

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
            if (response.success && response.data) {
                $.each(response.data, (key, dept) => {
                    $deptDropdown.append(`<option value="${key}">${dept}</option>`);
                    $multiDeptDropdown.append(`<option value="${key}">${dept}</option>`);
                });
                $deptDropdown.prop('disabled', window.taskData.meeting_type === '2').trigger('change.select2');
                $multiDeptDropdown.prop('disabled', window.taskData.meeting_type !== '2' && window.taskData.department_id.length <= 1).trigger('change.select2');
                if (window.taskData.department_id && window.taskData.meeting_type !== '2' && window.taskData.department_id.length === 1) {
                    $deptDropdown.val(window.taskData.department_id[0]).trigger('change');
                } else if (window.taskData.department_id && (window.taskData.meeting_type === '2' || window.taskData.department_id.length > 1)) {
                    $multiDeptDropdown.val(window.taskData.department_id).trigger('change.select2');
                }
            }
        },
        complete: () => {
            $deptDropdown.prop('disabled', window.taskData.meeting_type === '2');
            $multiDeptDropdown.prop('disabled', window.taskData.meeting_type !== '2' && window.taskData.department_id.length <= 1);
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
                if (window.taskData.level) {
                    $levelDropdown.val(window.taskData.level).trigger('change');
                }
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