$(document).ready(function () {
    toggleDropdowns();
    loadClients();
    // Initialize Select2
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    const dropdowns = [{
        id: 'pms_country_id',
        placeholder: 'Select Country'
    },
    {
        id: 'client_id',
        placeholder: 'Select Client'
    },
    {
        id: 'department_id',
        placeholder: 'Select Department'
    },
    {
        id: 'level',
        placeholder: 'Select Level'
    },
    {
        id: 'jadwal_list',
        placeholder: 'Select Dadwal'
    },
    {
        id: 'month',
        placeholder: 'Select Month'
    },

    ];
    dropdowns.forEach(d => {
        const $select = $(`#${d.id}`);
        $select.select2({
            placeholder: d.placeholder,
            allowClear: false
        });

        // Set selected value after initialization
        const selectedValue = $select.find('option[selected]').val();
        if (selectedValue) {
            $select.val(selectedValue).trigger('change');
        }
    });
    // Populate Year Dropdown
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
        const monthDropdown = $('#month');
        monthDropdown.empty().append('<option value="" disabled>Select Month</option>');

        // If selected year is the current year, show months from current month onwards
        if (parseInt(selectedYear) === currentYear) {
            for (let index = currentMonth - 1; index < monthNames.length; index++) {
                const monthValue = index + 1;
                monthDropdown.append(
                    `<option value="${monthValue}">${monthNames[index]}</option>`
                );
            }
            monthDropdown.val(currentMonth).prop('disabled', false).trigger('change.select2');
        } else if (parseInt(selectedYear) > currentYear) {
            // If selected year is in the future, show all months
            for (let index = 0; index < monthNames.length; index++) {
                const monthValue = index + 1;
                monthDropdown.append(
                    `<option value="${monthValue}">${monthNames[index]}</option>`
                );
            }
            monthDropdown.val(1).prop('disabled', false).trigger('change.select2');
        }
    }

    // Populate months on page load
    populateMonths(yearDropdown.val());

    // Update months when year changes
    yearDropdown.on('change', function () {
        const selectedYear = $(this).val();
        populateMonths(selectedYear);
    });
    // Disable dropdowns initially
    // $('#pms_country_id, #client_id, #department_id, #level').prop('disabled', true);

    // Clear errors on change
    $('select').on('change', function () {
        $(`#${this.id}_error`).text('');
        $('#validationError').addClass('d-none');
    });



    dropdowns.forEach(d => {
        const $select = $(`#${d.id}`);
        $select.select2({
            placeholder: d.placeholder,
            allowClear: false
        });

        // Set selected value after initialization
        const selectedValue = $select.find('option[selected]').val();
        if (selectedValue) {
            $select.val(selectedValue).trigger('change');
        }
    });
    // $('#pms_country_id, #client_id, #department_id, #level').prop('disabled', true);

    $('select').on('change', function () {
        $(`#${this.id}_error`).text('');
        $('#validationError').addClass('d-none');
    });

    $('#searchForm').on('submit', function (e) {
        e.preventDefault();
        if (validateSaveForm()) this.submit();
    });
});

// Clear search results
function clearSearchResults() {
    $('#searchResults').empty();
    $('#validationError').addClass('d-none');
}

// Toggle dropdowns

function toggleDropdowns() {
    const role = $('#role_selection option:selected').val();

    const $deptContainer = $('#department_container');
    const $deptDropdown = $('#department_id');

    $('#pms_country_id').prop('disabled', true).val('').trigger('change');
    $('#client_id').prop('disabled', true).empty().append('<option value="">Select Client</option>').trigger('change');
    $deptDropdown.prop('disabled', true).empty().append('<option value="">Select Department</option>').trigger('change');
    $('#level').prop('disabled', true).empty().append('<option value="">Select Level</option>').trigger('change');
    $('#hierarchyRow').find('.hierarchy-dropdown').remove();

    if (role) {
        $('#pms_country_id').prop('disabled', false);
        if (role == 'Nigran') {
            $deptContainer.hide();
            $deptDropdown.prop('disabled', true).val('');
        } else {
            $deptContainer.show();
            $deptDropdown.prop('disabled', true);
        }
    }
    clearSearchResults();
}

// Validate Save form
function validateSaveForm() {
    $('.error-message').text('');
    $('#validationError').addClass('d-none');
    let isValid = true;

    const fields = [

        {
            id: 'role_selection',
            message: 'This field is required'
        },
        {
            id: 'pms_country_id',
            message: 'This field is required'
        },
        {
            id: 'client_id',
            message: 'This field is required'
        },
        {
            id: 'department_id',
            message: 'This field is required',
            skip: $('#role_selection').val() == 'Nigran'
        },
        {
            id: 'level',
            message: 'This field is required'
        },
        {
            id: 'jadwal_id',
            message: 'This field is required'
        }
    ];

    fields.forEach(field => {
        const fieldValue = $(`#${field.id}`).val();
        if (!field.skip && (fieldValue === null || fieldValue === '' || fieldValue === undefined)) {
            $(`#${field.id}_error`).text(field.message);
            isValid = false;
        }
    });

    // if ($('#searchResults .result-checkbox:checked').length === 0) {
    //     $('#validationErrorMessage').text('At least one checkbox must be selected');
    //     $('#validationError').removeClass('d-none');
    //     isValid = false;
    // }

    return isValid;
}

// Validate Search form
function validateSearchForm() {
    $('.error-message').text('');
    $('#validationError').addClass('d-none');
    let isValid = true;

    const fields = [

        {
            id: 'role_selection',
            message: 'This field is required'
        },
        {
            id: 'pms_country_id',
            message: 'This field is required'
        },
        {
            id: 'client_id',
            message: 'This field is required'
        },
        {
            id: 'department_id',
            message: 'This field is required',
            skip: $('#role_selection').val() === 'Nigran'
        },
        {
            id: 'level',
            message: 'This field is required'
        }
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

// Search function
$("#jdTable").hide();
$('body').off('submit', '#searchForms').on('submit', '#searchForms', function (e) {
    e.preventDefault();
    if (!validateSearchForm()) return;

    var form = $(this);
    var actionUrl = form.attr('action');
    var formSerialize = form.serialize();

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });

    $.ajax({
        url: actionUrl,
        type: 'POST',
        data: formSerialize,
        success: function (response) {
            if (response.success) {
                // clear old results
                $('#jdTableBody').empty();
                $("#jdTable").show();
                // loop through response.data and append to #jdTableBody
                Object.values(response.data).forEach(function (item) {
                    $('#jdTableBody').append(`
                        <tr>
                            <td>
                                <span class="copyable-text">${item.jadwal_title}</span>
                                <button class="copy-btn" data-value="${item.jadwal_title}">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </td>
                        </tr>
                    `);
                });
                // Add copy functionality
                $('.copy-btn').on('click', function () {
                    const value = $(this).data('value');
                    navigator.clipboard.writeText(value).then(() => {
                        Toast.fire({
                            icon: 'success',
                            title: 'Copied! JD Name'
                        });
                    }).catch(err => {
                        console.error('Failed to copy text: ', err);
                    });
                });
            } else {
                $("#jdTable").show();
                $('#jdTableBody').empty();
                $('#jdTableBody').html(`
                    <tr>
                        <td>
                            <span class="copyable-text">No results found</span>
                        </td>
                    </tr>
                `);
            }
        },
        error: function (xhr) {
            $('#validationErrorMessage').text(xhr.responseJSON?.message || 'Failed to fetch search results.');
            $('#validationError').removeClass('d-none');
        }
    });
});


// Load clients
function loadClients() {
    const countryId = $('#pms_country_id').val();
    const $clientDropdown = $('#client_id');
    const $deptDropdown = $('#department_id');
    const $levelDropdown = $('#level');

    // $clientDropdown.empty().append('<option value="">Select Client</option>').prop('disabled', true).trigger('change');
    // $deptDropdown.empty().append('<option value="">Select Department</option>').prop('disabled', true).trigger('change');
    // $levelDropdown.empty().append('<option value="">Select Level</option>').prop('disabled', true).trigger('change');
    $('#hierarchyRow').find('.hierarchy-dropdown').remove();

    if (!countryId) return;

    $.ajax({
        url: window.AppRoutes.clients,
        type: 'GET',
        data: { countryId },
        beforeSend: () => $clientDropdown.prop('disabled', true),
        success: function (response) {
            $clientDropdown.empty().append('<option value="">Select Client</option>');
            if (response.success && response.data) {
                $.each(response.data, (key, client) => {
                    $clientDropdown.append(`<option value="${key}">${client}</option>`);
                });
                $clientDropdown.prop('disabled', false).trigger('change.select2');
            } else {
                $('#validationErrorMessage').text('No clients found! Please select a different country.');
                $('#validationError').removeClass('d-none');
            }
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

    $deptDropdown.empty().append('<option value="">Select Department</option>').prop('disabled', true).trigger('change');
    $levelDropdown.empty().append('<option value="">Select Level</option>').prop('disabled', true).trigger('change');
    $('#hierarchyRow').find('.hierarchy-dropdown').remove();

    if (!clientId) return;

    // Load departments if not Nigran
    if (role !== 'Nigran') {
        $.ajax({
            url: window.AppRoutes.clientDepartments,
            type: 'GET',
            data: { clientId },
            beforeSend: () => $deptDropdown.prop('disabled', true),
            success: function (response) {
                $deptDropdown.empty().append('<option value="">Select Department</option>');
                if (response.success && response.data) {
                    $.each(response.data, (key, dept) => {
                        $deptDropdown.append(`<option value="${key}">${dept}</option>`);
                    });
                    $deptDropdown.prop('disabled', false).trigger('change.select2');
                } else {
                    $('#validationErrorMessage').text('No departments found! Please select a different client.');
                    $('#validationError').removeClass('d-none');
                }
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
        url: window.AppRoutes.hierLevels,
        type: 'GET',
        data: { clientId },
        beforeSend: () => $levelDropdown.prop('disabled', true),
        success: function (response) {
            $levelDropdown.empty().append('<option value="">Select Level</option>');
            if (response.success && response.data?.length > 0) {
                $.each(response.data, (key, level) => {
                    if (level.id !== 48) {
                        $levelDropdown.append(
                            `<option value="${level.id}" data-hl-id="${level.id}" data-hl-name="${level.hl_name}">${level.hl_name}</option>`
                        );
                    }
                });
                $levelDropdown.prop('disabled', false).trigger('change.select2');
            } else {
                $('#validationErrorMessage').text(response.message || 'No hierarchy levels found!');
                $('#validationError').removeClass('d-none');
            }
        },
        error: () => {
            $('#validationErrorMessage').text('Failed to fetch hierarchy levels! Please try again.');
            $('#validationError').removeClass('d-none');
        },
        complete: () => $levelDropdown.prop('disabled', false)
    });

    clearSearchResults();
}

// Load dependent hierarchies
function loadDependentHierarchies() {
    const selectedOption = $('#level').find('option:selected');
    const hlId = parseInt(selectedOption.data('hl-id'));
    const clientId = $('#client_id').val();
    const countryId = $('#pms_country_id').val();

    $('#hierarchyRow').find('.hierarchy-dropdown').remove();
    if (!hlId || !clientId || !countryId) return;

    // Define hierarchy order
    const hierarchyOrder = [
        { id: 34, name: "ملک" },
        { id: 35, name: "صوبہ / سٹی" },
        { id: 36, name: "ڈویژن" },
        { id: 37, name: "ڈسٹرکٹ/میٹرو پولیٹن" },
        { id: 45, name: "تحصیل/ٹاؤن/زون" },
        { id: 193, name: "سب تحصیل/سب ٹاؤن/ایریا" },
        { id: 46, name: "UC/سیکٹر" },
        { id: 47, name: "وارڈ/سب سیکٹر/ موضع" },
        { id: 48, name: "ذیلی حلقہ" }
    ];

    const levels = [];
    $('#level option').each(function () {
        const hlId = parseInt($(this).data('hl-id'));
        if (!isNaN(hlId)) {
            levels.push({
                id: hlId,
                name: $(this).data('hl-name')
            });
        }
    });

    levels.sort((a, b) => {
        const aIndex = hierarchyOrder.findIndex(item => item.id === a.id);
        const bIndex = hierarchyOrder.findIndex(item => item.id === b.id);
        return aIndex - bIndex;
    });

    const selectedIndex = levels.findIndex(level => level.id === hlId);
    if (selectedIndex < 0) return;

    const loadHierarchyDropdown = (hlId, parentHdId, levelName, index, prevDropdownValue = null) => {
        const dropdownId = `hierarchy_dropdown_${index}`;
        const dropdownHtml = `
            <div class="col-md-3 hierarchy-dropdown" data-index="${index}" data-hl-id="${hlId}">
                <label class="form-label" for="${dropdownId}">${levelName}:</label>
                <select required name="hierarchy_levels[]" id="${dropdownId}" class="form-select select2-icons hierarchy-level">
                    <option value="">Select ${levelName}</option>
                </select>
            </div>
        `;

        $('#hierarchyRow').append(dropdownHtml);
        const $dropdown = $(`#${dropdownId}`);

        // Initialize Select2
        $dropdown.select2({
            placeholder: `Select ${levelName}`,
            allowClear: false
        }).trigger('change.select2');

        if (index === 0 || prevDropdownValue) {
            $.ajax({
                url: window.AppRoutes.orgHierDetail,
                type: 'GET',
                data: { hl_id: hlId, parent_hd_id: parentHdId, clientId, countryId },
                success: function (response) {
                    if (response.success && response.hlDetails) {
                        $dropdown.empty().append(`<option value="">Select ${levelName}</option>`);
                        $.each(response.hlDetails, (key, value) => {
                            $dropdown.append(
                                `<option value="${key}" data-hierarchy-name="${value}">${value}</option>`
                            );
                        });
                        $dropdown.trigger('change.select2');
                    } else {
                        $('#validationErrorMessage').text(response.message || `No data found for ${levelName}. Please try a different selection.`);
                        $('#validationError').removeClass('d-none');
                    }
                },
                error: () => {
                    $('#validationErrorMessage').text(`Failed to fetch data for ${levelName}. Please try again.`);
                    $('#validationError').removeClass('d-none');
                }
            });
        }

        $dropdown.on('change', function () {
            const selectedValue = $(this).val();
            const currentIndex = parseInt($(this).closest('.hierarchy-dropdown').data('index'));

            if (currentIndex < selectedIndex && selectedValue) {
                const nextDropdown = $(`#hierarchy_dropdown_${currentIndex + 1}`);
                if (nextDropdown.length) {
                    $.ajax({
                        url: window.AppRoutes.orgHierDetail,
                        type: 'GET',
                        data: { hl_id: levels[currentIndex + 1].id, parent_hd_id: selectedValue, clientId, countryId },
                        success: function (response) {
                            if (response.success && response.hlDetails) {
                                nextDropdown.empty().append(`<option value="">Select ${levels[currentIndex + 1].name}</option>`);
                                $.each(response.hlDetails, (key, value) => {
                                    nextDropdown.append(
                                        `<option value="${key}" data-hierarchy-name="${value}">${value}</option>`
                                    );
                                });
                                nextDropdown.trigger('change.select2');
                            } else {
                                nextDropdown.empty().append(`<option value="">Select ${levels[currentIndex + 1].name}</option>`);
                                nextDropdown.trigger('change.select2');
                                $('#validationErrorMessage').text(response.message || `No data found for ${levels[currentIndex + 1].name}.`);
                                $('#validationError').removeClass('d-none');
                            }
                        },
                        error: () => {
                            nextDropdown.empty().append(`<option value="">Select ${levels[currentIndex + 1].name}</option>`);
                            nextDropdown.trigger('change.select2');
                            $('#validationErrorMessage').text(`Failed to fetch data for ${levels[currentIndex + 1].name}.`);
                            $('#validationError').removeClass('d-none');
                        }
                    });
                }
            }

            for (let i = currentIndex + 2; i <= selectedIndex; i++) {
                const subsequentDropdown = $(`#hierarchy_dropdown_${i}`);
                if (subsequentDropdown.length) {
                    subsequentDropdown.empty().append(`<option value="">Select ${levels[i].name}</option>`);
                    subsequentDropdown.trigger('change.select2');
                }
            }

            clearSearchResults();
        });
    };

    for (let i = 0; i <= selectedIndex; i++) {
        loadHierarchyDropdown(levels[i].id, null, levels[i].name, i, i > 0 ? $(`#hierarchy_dropdown_${i - 1}`).val() : null);
    }

    clearSearchResults();
}

// Toggle select all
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