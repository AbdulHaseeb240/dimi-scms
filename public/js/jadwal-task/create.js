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

    $('.add-point-setting').off('click').on('click', function () {
        addNewFieldSet(fieldIndex);
        fieldIndex++;
    });

    $(document).off('click', '.remove-point-setting').on('click', '.remove-point-setting', function () {
        $(this).closest('.dynamic-field-set').remove();
    });

    $('.remove-point-setting').on('click', function() {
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
                        <option value="1">Excellent</option>
                        <option value="2">Better</option>
                        <option value="3">Satisfactory</option>
                        <option value="4">Weak</option>
                    </select>
                    <div class="invalid-feedback">Please select a valid status.</div>
                    <div class="dynamic-field-actions">
                        <i class="fa fa-trash text-danger remove-point-setting" style="cursor: pointer;"></i>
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
});