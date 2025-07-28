$(document).ready(function () {
    // Initialize Select2
    const dropdowns = [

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
// function toggleDropdowns() {
//     const role = $('#role_selection').val();
//     const $deptContainer = $('#department_container');
//     const $deptDropdown = $('#department_id');

//     $('#pms_country_id').prop('disabled', true).val('').trigger('change');
//     $('#client_id').prop('disabled', true).empty().append('<option value="">Select Client</option>').trigger('change');
//     $deptDropdown.prop('disabled', true).empty().append('<option value="">Select Department</option>').trigger('change');
//     $('#level').prop('disabled', true).empty().append('<option value="">Select Level</option>').trigger('change');
//     $('#hierarchyRow').find('.hierarchy-dropdown').remove();

//     if (role) {
//         $('#pms_country_id').prop('disabled', false);
//         if (role === 'Nigran') {
//             $deptContainer.hide();
//             $deptDropdown.prop('disabled', true).val('');
//         } else {
//             $deptContainer.show();
//             $deptDropdown.prop('disabled', true);
//         }
//     }
//     clearSearchResults();
// }

// Validate Save form
function validateSaveForm() {
    $('.error-message').text('');
    $('#validationError').addClass('d-none');
    let isValid = true;

    const fields = [
        { id: 'month', message: 'This field is required' },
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