$(document).ready(function() {
    // Initialize Select2
    try {
        $('#pms_country_id, #client_id, #department_id, #multi_department_id, #level, .select-basic-multiple-four').select2({
            placeholder: 'Select an option',
            allowClear: true
        });
    } catch (e) {
        console.error('Select2 initialization error:', e);
    }

    // Initialize form state
    function initializeFormState() {
        const levelTask = $('#level_task').val() || window.formOldValues?.level_task || '';
        // Default hide all conditional fields
        $('#meetingTypeField, #countryField, #clientField, #departField, #levelField, #multiDepartField').addClass('conditional-field').hide();
        $('#validationCustom03, #pms_country_id, #client_id, #department_id, #level, #multi_department_id').prop('required', false);

        // Nullify conditional field values when hiding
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

            // Toggle department fields
            toggleDepartmentFields();
        }

        // Toggle target field
        toggleTargetField();
    }

    // Toggle department fields based on meeting_type
    function toggleDepartmentFields() {
        const meetingType = $('#validationCustom03').val() || window.formOldValues?.meeting_type || '';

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

    // Toggle target field based on reply_option
    function toggleTargetField() {
        const replyOption = $('#replyOption').val() || window.formOldValues?.reply_option || '';
        if (replyOption === '3') {
            $('#targetField').addClass('conditional-field').hide();
            $('#validationCustom09').prop('required', false).val('');
        } else {
            $('#targetField').removeClass('conditional-field').show();
            $('#validationCustom09').prop('required', true);
        }
    }

    // Reload old values
    function reloadOldValues() {
        const oldValues = window.formOldValues || {};
        const oldMeetingType = oldValues.meeting_type || '';
        const oldDepartmentId = oldValues.department_id || '';
        const oldReplyOption = oldValues.reply_option || '';

        // console.log('Reloading old meeting type:', oldMeetingType);

        // Reload pms_country_id
        if (oldValues.pms_country_id) {
            console.log('Reloading old pms_country_id:', oldValues.pms_country_id);
            $('#pms_country_id').val(oldValues.pms_country_id).trigger('change');
        }

        // Reload client_id
        if (oldValues.client_id) {
            console.log('Reloading old client_id:', oldValues.client_id);
            $('#client_id').val(oldValues.client_id).trigger('change');
        }

        // Reload level
        if (oldValues.level) {
            console.log('Reloading old level:', oldValues.level);
            $('#level').val(oldValues.level).trigger('change.select2');
        }

        // Reload department_id
        if (oldMeetingType === '1' && oldDepartmentId) {
            console.log('Reloading old department:', oldDepartmentId);
            $('#department_id').val(oldDepartmentId).trigger('change.select2');
        } else if (oldMeetingType === '2' && Array.isArray(oldDepartmentId)) {
            console.log('Reloading old multi departments:', oldDepartmentId);
            oldDepartmentId.forEach(deptId => {
                $('#multi_department_id').find(`option[value="${deptId}"]`).prop('selected', true);
            });
            $('#multi_department_id').trigger('change.select2');
        }

        // Reload reply_option
        if (oldReplyOption) {
            console.log('Reloading old reply option:', oldReplyOption);
            $('#replyOption').val(oldReplyOption).trigger('change.select2');
        }
    }

    // Dynamic Point Setting Fields
    let fieldIndex = 1;

    $('.add-point-setting').off('click').on('click', function () {
        console.log('Add Point Setting button clicked');
        addNewFieldSet(fieldIndex);
        fieldIndex++;
    });

    $(document).off('click', '.remove-field').on('click', '.remove-field', function () {
        console.log('Remove field icon clicked');
        $(this).closest('.dynamic-field-set').remove();
    });

    function addNewFieldSet(index) {
        var newFieldSet = `
            <div class="dynamic-field-set row g-3" data-index="${index}">
                <div class="col-md-3">
                    <input class="form-control" id="start${index}" name="point_settings[${index}][start]" required type="text" placeholder="Start">
                    <div class="invalid-feedback">Please provide a valid start.</div>
                </div>
                <div class="col-md-3">
                    <input class="form-control" id="end${index}" name="point_settings[${index}][end]" required type="text" placeholder="End">
                    <div class="invalid-feedback">Please provide a valid end.</div>
                </div>
                <div class="col-md-3">
                    <input class="form-control" id="number_obtain${index}" name="point_settings[${index}][number_obtain]" required type="text" placeholder="Number Obtained">
                    <div class="invalid-feedback">Please provide a valid number obtained.</div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="status${index}" name="point_settings[${index}][status]" required>
                        <option disabled selected value="">select the option</option>
                        <option value="1">Excellent</option>
                        <option value="2">Better</option>
                        <option value="3">Satisfactory</option>
                        <option value="4">Weak</option>
                    </select>
                    <div class="invalid-feedback">Please select a valid status.</div>
                    <div class="dynamic-field-actions">
                        <i class="fa fa-trash text-danger remove-field" title="Remove This Set"></i>
                    </div>
                </div>
            </div>`;
        $('#pointSettingFields').append(newFieldSet);
    }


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

    // Initialize on load
    initializeFormState();
    reloadOldValues();
});