$(document).ready(function () {
    
    $('#workType').on('change', function () {
        var workType = $(this).val();
        if (workType === '1') { 
            $('#meetingTypeField').show();
            $('#departMeetingField').show();
            $('#validationCustom03').prop('required', true);
            $('#validationCustom04').prop('required', true);
        } else { 
            $('#meetingTypeField').hide();
            $('#departMeetingField').hide();
            $('#validationCustom03').prop('required', false);
            $('#validationCustom04').prop('required', false);
            $('#validationCustom03').val('');
            $('#validationCustom04').val('');
        }
    });

    
    $('#replyOption').on('change', function () {
        var replyOption = $(this).val();
        if (replyOption === '3') { 
            $('#targetField').hide();
            $('#validationCustom09').prop('required', false);
            $('#validationCustom09').val('');
        } else { // Check Box ya One Input Field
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