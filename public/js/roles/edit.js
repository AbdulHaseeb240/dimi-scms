$(document).ready(function () {
    $('#client_id, #department_id, #level').prop('disabled', true);
    loadClients();
    document.addEventListener('DOMContentLoaded', function () {
        const parentCheckboxes = document.querySelectorAll('.parent-checkbox');

        parentCheckboxes.forEach(parent => {
            parent.addEventListener('change', function () {
                const parentId = this.getAttribute('data-parent');
                const children = document.querySelectorAll('.child-checkbox[data-parent="' +
                    parentId + '"]');
                children.forEach(child => {
                    child.checked = this.checked;
                });
            });
        });
    });
});

// Load clients
function loadClients() {
    const countryId = $("#pms_country_id").val();
    const $clientDropdown = $('#client_id');
    const $deptDropdown = $('#department_id');
    const $levelDropdown = $('#level');

    $clientDropdown.empty().append('<option value="">Select Client</option>').prop('disabled', true).trigger('change');
    $deptDropdown.empty().append('<option value="">Select Department</option>').prop('disabled', true).trigger('change');
    $levelDropdown.empty().append('<option value="">Select Level</option>').prop('disabled', true).trigger('change');
    $('#hierarchyRow').find('.hierarchy-dropdown').remove();

    if (!countryId) return;
    $.ajax({
        url: "/clients",
        type: 'GET',
        data: {
            countryId
        },
        beforeSend: () => $clientDropdown.prop('disabled', true),
        success: function (response) {
            $clientDropdown.empty().append('<option value="">Select Client</option>');

            if (response.success && response.data) {
                const selectedClientId = window.AppRoutes.client_id;

                $.each(response.data, (key, client) => {
                    const isSelected = key == selectedClientId ? 'selected' : '';
                    $clientDropdown.append(`<option value="${key}" ${isSelected}>${client}</option>`);
                });

                $clientDropdown.prop('disabled', false).trigger('change.select2');
            } else {
                $('#validationErrorMessage').text('No clients found! Please select a different country.');
                $('#validationError').removeClass('d-none');
            }
            $('select').attr('disabled', true);
        },
        error: () => {
            $('#validationErrorMessage').text('Failed to fetch clients! Please try again.');
            $('#validationError').removeClass('d-none');
        },
        complete: () => $clientDropdown.prop('disabled', false)
    });
}

// Load hierarchy levels and departments
function loadHierarchyLevels() {
    const clientId = $('#client_id').val();
    const role = $('#role_selection').val();
    const $deptDropdown = $('#department_id');
    const $deptContainer = $('#department_container');
    const $levelDropdown = $('#level');
    $deptDropdown.empty().append('<option value="">Select Department</option>').prop('disabled', true).trigger(
        'change');
    $levelDropdown.empty().append('<option value="">Select Level</option>').prop('disabled', true).trigger(
        'change');
    $('#hierarchyRow').find('.hierarchy-dropdown').remove();

    if (!clientId) return;

    // Load departments if not Nigran
    if (role !== 'Nigran') {
        $.ajax({
            url: "/client-departments",
            type: 'GET',
            data: {
                clientId
            },
            beforeSend: () => $deptDropdown.prop('disabled', true),
            success: function (response) {
                $deptDropdown.empty().append('<option value="">Select Department</option>');
                if (response.success && response.data) {
                    const selectedDeptId = window.AppRoutes.department_id;

                    $.each(response.data, (key, dept) => {
                        const isSelected = key == selectedDeptId ? 'selected' : '';
                        $deptDropdown.append(`<option value="${key}" ${isSelected}>${dept}</option>`);
                    });

                    $deptDropdown.prop('disabled', false).trigger('change.select2');
                } else {
                    $('#validationErrorMessage').text(
                        'No departments found! Please select a different client.'
                    );
                    $('#validationError').removeClass('d-none');
                }
                $('select').attr('disabled', true);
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

    // Load hierarchy levels
    $.ajax({
        url: "/hierLevels",
        type: 'GET',
        data: {
            clientId
        },
        beforeSend: () => $levelDropdown.prop('disabled', true),
        success: function (response) {
            $levelDropdown.empty().append('<option value="">Select Level</option>');
            if (response.success && response.data?.length > 0) {
                $.each(response.data, (key, level) => {
                    $levelDropdown.append(
                        `<option value="${level.id}" data-hl-id="${level.id}" data-hl-name="${level.hl_name}">${level.hl_name}</option>`
                    );
                });
                $levelDropdown.prop('disabled', false).trigger('change.select2');
            } else {
                $('#validationErrorMessage').text(response.message || 'No hierarchy levels found!');
                $('#validationError').removeClass('d-none');
            }
            $('select').attr('disabled', true);
        },
        error: () => {
            $('#validationErrorMessage').text('Failed to fetch hierarchy levels! Please try again.');
            $('#validationError').removeClass('d-none');
        },
        complete: () => $levelDropdown.prop('disabled', false)
    });

    clearSearchResults();
}
function clearSearchResults() {
    $('#searchResults').empty();
    $('#validationError').addClass('d-none');
}