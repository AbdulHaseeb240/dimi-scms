$(document).ready(function () {
    // Initial state setup based on current values
    function initializeFormState() {
        // Get the value from the select, fallback to Laravel's old input if available
        var levelTask = $('#level_task').val() || "{{ old('level_task') }}";
        if (levelTask === '1') {
            $('#meetingTypeField').show();
            $('#countryField').show();
            $('#clientField').show();
            $('#departField').show();
            $('#levelField').show();
            $('#validationCustom03').prop('required', true);
            $('#pms_country_id').prop('required', true);
            $('#client_id').prop('required', true);
            $('#department_id').prop('required', true);
            $('#level').prop('required', true);
        } else {
            $('#meetingTypeField').hide();
            $('#countryField').hide();
            $('#clientField').hide();
            $('#departField').hide();
            $('#levelField').hide();
            $('#validationCustom03').prop('required', false);
            $('#pms_country_id').prop('required', false);
            $('#client_id').prop('required', false);
            $('#department_id').prop('required', false);
            $('#level').prop('required', false);
        }
    }

    // Call initializeFormState on page load
    initializeFormState();

    $('#level_task').on('change', function () {
        var levelTask = $(this).val();
        if (levelTask === '1') {
            $('#meetingTypeField').show();
            $('#countryField').show();
            $('#clientField').show();
            $('#departField').show();
            $('#levelField').show();
            $('#validationCustom03').prop('required', true).addClass('highlight-field');
            $('#pms_country_id').prop('required', true).addClass('highlight-field');
            $('#client_id').prop('required', true).addClass('highlight-field');
            $('#department_id').prop('required', true).addClass('highlight-field');
            $('#level').prop('required', true).addClass('highlight-field');
            setTimeout(function() {
                $('#validationCustom03, #pms_country_id, #client_id, #department_id, #level').removeClass('highlight-field');
            }, 1500);
        } else {
            $('#meetingTypeField').hide();
            $('#countryField').hide();
            $('#clientField').hide();
            $('#departField').hide();
            $('#levelField').hide();
            $('#validationCustom03').prop('required', false);
            $('#pms_country_id').prop('required', false);
            $('#client_id').prop('required', false);
            $('#department_id').prop('required', false);
            $('#level').prop('required', false);
            $('#validationCustom03').val('');
            $('#pms_country_id').val('');
            $('#client_id').val('');
            $('#department_id').val('');
            $('#level').val('');
        }
    });

    $('#replyOption').on('change', function () {
        var replyOption = $(this).val();
        if (replyOption === '3') {
            $('#targetField').hide();
            $('#validationCustom09').prop('required', false);
            $('#validationCustom09').val('');
        } else {
            $('#targetField').show();
            $('#validationCustom09').prop('required', true);
        }
    });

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

    (function () {
        'use strict';
        var forms = document.querySelectorAll('.needs-validation');
        Array.prototype.slice.call(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    })();
});