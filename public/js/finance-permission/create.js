$(document).ready(function () {

    const dropdowns = [
        { id: 'finance_user', placeholder: 'Select Finance User' }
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
});
function clearSearchResults() {
    $('#searchResults').empty();
    $('#validationError').addClass('d-none');
}

$('#searchForm').on('submit', function (e) {
    e.preventDefault();    

    if (validateSaveForm()) {
        
        $('#saveButton').prop('disabled', true).text('Submitting...');        
        this.submit(); 
    } else {        
        $('#saveButton').prop('disabled', false).text('Save');
    }
});
function validateSaveForm() {
    $('.error-message').text('');
    $('#validationError').addClass('d-none');

    let isValid = true;
    let firstInvalidField = null;

    const fields = [
        { id: 'finance_user', message: 'Please select a finance user' }
    ];

    fields.forEach(field => {
        const value = $(`#${field.id}`).val();

        if (!value || (typeof value === 'string' && value.trim() === '')) {
            const errorElement = $(`#${field.id}_error`);
            if (errorElement.length) {
                errorElement.text(field.message);
            }

            if (!firstInvalidField) {
                firstInvalidField = $(`#${field.id}`);
            }

            isValid = false;
        }
    });

    const checkboxes = $('#searchResults .result-checkbox');
    const checkedCheckboxes = checkboxes.filter(':checked').length;

    if (checkedCheckboxes === 0) {
        $('#validationErrorMessage').text('At least one checkbox must be selected');
        $('#validationError').removeClass('d-none');
        if (!firstInvalidField) {
            firstInvalidField = $('#searchResults');
        }
        isValid = false;
    }

    if (!isValid && firstInvalidField) {
        firstInvalidField.focus();
        if (firstInvalidField.is('select')) {
            firstInvalidField.select2('open');
        }
    }

    return isValid;
}
function validateSearchForm() {
    $('.error-message').text('');
    $('#validationError').addClass('d-none');
    let isValid = true;

    const fields = [
        { id: 'role_selection', message: 'This field is required' },
        { id: 'pms_country_id', message: 'This field is required' },
        { id: 'client_id', message: 'This field is required' },
        { id: 'department_id', message: 'This field is required', skip: $('#role_selection').val() === 'Nigran' },
        { id: 'level', message: 'This field is required' }
    ];

    fields.forEach(field => {
        if (!field.skip && !$(`#${field.id}`).val()) {
            $(`#${field.id}_error`).text(field.message);
            isValid = false;
        }
    });

    return isValid;
}

function search() {
    if (!validateSearchForm()) {
        return;
    }

    const role = $('#role_selection').val() || null;
    const clientId = $('#client_id').val() || null;

    const $levelOpt = $('#level option:selected');
    const levelText = $levelOpt.text().trim();
    const levelId = $levelOpt.data('hl-id') || null;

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
            'hd_id[]': hdIds
        },
        success: function (response) {         
            $('#searchResults').empty();
            if (response.success && response.data) {
                let resultHtml = '';
                if (Object.keys(response.data).length > 0) {
                    $.each(response.data, function (id, value) {
                        resultHtml += `
                            <div class="result-item">
                                <div class="check-container">
                                    <input type="checkbox" class="result-checkbox" name="hierarchy_ids[]" value="${id}" />
                                    <span class="checkmark check-info ms-2"></span>
                                    <span>${value} - ${role || 'Not Selected'}</span>
                                </div>
                            </div>
                        `;
                    });
                } else {
                    const displayText = (hierarchyDropdowns.length ? hierarchyDropdowns[hierarchyDropdowns.length - 1].name : levelText) + ` - ${role || 'Not Selected'}`;
                    if (hdIds.length > 0) {
                        resultHtml = `
                            <div class="result-item">
                                <div class="check-container">
                                    <input type="checkbox" class="result-checkbox" name="hierarchy_ids[]" value="${lastHlId}" />
                                    <span class="checkmark check-info ms-2"></span>
                                    <span>${displayText}</span>
                                </div>
                            </div>`;
                    } else {
                        resultHtml = '<div>No results found.</div>';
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
            console.error('Search error:', xhr);
            $('#validationErrorMessage').text(xhr.responseJSON?.message || 'Failed to fetch search results.');
            $('#validationError').removeClass('d-none');
        }
    });
}
function toggleSelectAll() {
    const isChecked = $('#selectAllSwitch').is(':checked');
    const checkboxes = $('#searchResults .result-checkbox');    
    checkboxes.prop('checked', isChecked);
}