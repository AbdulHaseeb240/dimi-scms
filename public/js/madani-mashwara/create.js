$(document).ready(function () {
    $('select').on('change', function () {
        $(`#${this.id}_error`).text('');
        $('#validationError').addClass('d-none');
    });
    
    // Add form submit handler to prevent multiple submissions
    $('#searchForm').on('submit', function(e) {
        e.preventDefault();
        
        // Get the submit button
        const $button = $('#saveButton');
        
        // Prevent multiple submissions
        if ($button.prop('disabled')) {
            return;
        }
        
        // Validate form
        if (!validateSaveForm()) {
            return;
        }
        
        // Disable button to prevent multiple submissions
        $button.prop('disabled', true);
        const originalText = $button.text();
        $button.text('Saving...');
        
        // Submit form via AJAX
        const $form = $(this);
        $.ajax({
            url: $form.attr('action'),
            type: $form.attr('method'),
            data: new FormData($form[0]),
            processData: false,
            contentType: false,
            success: function(response) {
                // Show success toast
                showToast('success', 'Madani Mashwara saved successfully!');
                
                // Delay redirect to allow user to see the toast
                setTimeout(function() {
                    window.location.href = '/madani-mashwara';
                }, 1000);
            },
            error: function(xhr) {
                // Handle error - re-enable button and show error message
                $button.text(originalText);
                $button.prop('disabled', false);
                
                // Show error message
                let errorMessage = 'An error occurred. Please try again.';
                if (xhr.responseJSON) {
                    if (xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.responseJSON.errors) {
                        // Handle Laravel validation errors
                        const errors = xhr.responseJSON.errors;
                        errorMessage = Object.values(errors)[0][0] || errorMessage;
                    }
                }
                
                // Show error in validation area
                $('#validationErrorMessage').text(errorMessage);
                $('#validationError').removeClass('d-none');
            }
        });
    });
});

// Show toast notifications
function showToast(icon, message) {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 5000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });
    
    Toast.fire({
        icon: icon,
        title: message
    });
}

function clearSearchResults() {
    $('#searchResults').empty();
    $('#validationError').addClass('d-none');
}


function validateSaveForm() {
    $('.error-message').text('');
    $('#validationError').addClass('d-none');
    let isValid = true;

    // Define fields array for validation
    const fields = [
        { id: 'subject', message: 'This field is required' },
        { id: 'work_details', message: 'This field is required' },
        { id: 'location', message: 'This field is required' },
        { id: 'time_date', message: 'This field is required' },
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

    if ($('#searchResults .result-checkbox:checked').length === 0) {
        $('#validationErrorMessage').text('At least one checkbox must be selected');
        $('#validationError').removeClass('d-none');
        isValid = false;
    }

    return isValid;
}

function validateSearchForm() {
    $('.error-message').text('');
    $('#validationError').addClass('d-none');
    let isValid = true;

    const fields = [
        { id: 'subject', message: 'This field is required' },
        { id: 'work_details', message: 'This field is required' },
        { id: 'location', message: 'This field is required' },
        { id: 'time_date', message: 'This field is required' },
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
    const fields = [
        { id: 'subject', message: 'This field is required' },
        { id: 'work_details', message: 'This field is required' },
        { id: 'location', message: 'This field is required' },
        { id: 'time_date', message: 'This field is required' }
    ];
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

