$(document).ready(function () {
    // Initialize Select2 for existing select elements
    $('.form-select').select2({
        placeholder: 'Select an option',
        allowClear: true,
        width: '100%'
    });

    // Form submission handler
    $('#userEditForm').on('submit', function (e) {
        e.preventDefault();
        if (!validateSaveForm()) {
            console.log('Validation failed');
            $('#validationErrorMessage').text('Please fill all required fields.');
            $('#validationError').removeClass('d-none');
            return;
        }

        // Enable all fields before submission
        $(this).find('select, input').prop('disabled', false);

        const formData = $(this).serializeArray();
        console.log('Form Data:', formData);

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST', // Use POST with _method=PATCH
            data: formData,
            success: function (response) {
                console.log('Success:', response);
                alert('Form submitted successfully!');
            },
            error: function (xhr) {
                console.log('Error:', xhr.responseJSON);
                $('#validationErrorMessage').text(xhr.responseJSON?.message || 'Failed to submit form.');
                $('#validationError').removeClass('d-none');
            }
        });
    });
});

$(document).on('click', '#cloneDiv', function () {
    let cloneIndex = $('#clonedData .cloned-section').length;
    let maxDataId = 0;
    $('#clonedData .mainCon').each(function () {
        let currentId = parseInt($(this).attr('data-id'));
        if (!isNaN(currentId) && currentId > maxDataId) {
            maxDataId = currentId;
        }
    });
    let conleg = maxDataId + 1;

    $.ajax({
        url: 'edit-form-html',
        type: 'POST',
        success: function (response) {
            const $appended = $(response);

            // Update field names to permissions[index][field]
            $appended.find('.role').attr('name', `permissions[${cloneIndex}][role_id]`).addClass('role_' + cloneIndex);
            $appended.find('.role_selection').attr('name', `permissions[${cloneIndex}][role_selection]`).addClass('role_selection_' + cloneIndex);
            $appended.find('.pms_country_id').attr('name', `permissions[${cloneIndex}][pms_country_id]`).addClass('pms_country_id_' + cloneIndex);
            $appended.find('.client_id').attr('name', `permissions[${cloneIndex}][client_id]`).addClass('client_id_' + cloneIndex);
            $appended.find('.department_id').attr('name', `permissions[${cloneIndex}][department_id]`).addClass('department_id_' + cloneIndex);
            $appended.find('.level').attr('name', `permissions[${cloneIndex}][hl_id]`).addClass('level_' + cloneIndex);
            $appended.find('.department_container').addClass('department_container_' + cloneIndex);
            $appended.find('.hierarchyRow').addClass('hierarchyRow_' + cloneIndex);

            // Update error span IDs
            $appended.find('#role_selection_error_INDEX').attr('id', `role_selection_error_${cloneIndex}`);
            $appended.find('#pms_country_id_error_INDEX').attr('id', `pms_country_id_error_${cloneIndex}`);
            $appended.find('#client_id_error_INDEX').attr('id', `client_id_error_${cloneIndex}`);
            $appended.find('#department_id_error_INDEX').attr('id', `department_id_error_${cloneIndex}`);
            $appended.find('#level_error_INDEX').attr('id', `level_error_${cloneIndex}`);

            // Add data-id attributes
            $appended.find('.role_selection').attr('data-id', cloneIndex);
            $appended.find('.pms_country_id').attr('data-id', cloneIndex);
            $appended.find('.client_id').attr('data-id', cloneIndex);
            $appended.find('.department_id').attr('data-id', cloneIndex);
            $appended.find('.role').attr('data-id', cloneIndex);
            $appended.find('.level').attr('data-id', cloneIndex);

            // Disable fields initially
            $appended.find('[class*=pms_country_id_], [class*=client_id_], [class*=department_id_], [class*=level_]').prop('disabled', true);
            $appended.addClass('cloned-section');
            $appended.find('.mainCon').attr('data-id', conleg);

            // Append to DOM and initialize Select2
            $('#clonedData').append($appended);
            $appended.find('.form-select').select2({
                placeholder: 'Select an option',
                allowClear: true,
                width: '100%'
            });

            console.log('Appended new section with data-id:', conleg);
        },
        error: function (xhr) {
            $('#validationErrorMessage').text(xhr.responseJSON?.message || 'Failed to fetch search results.');
            $('#validationError').removeClass('d-none');
        }
    });
});

$(document).on('click', '#RemoveCloneDiv', function () {
    $(this).parent().parent().parent().remove();
});

function clearSearchResults() {
    $('#searchResults').empty();
    $('#validationError').addClass('d-none');
}

function validateSaveForm() {
    $('.error-message').text('');
    $('#validationError').addClass('d-none');
    let isValid = true;

    $('#clonedData .cloned-section').each(function (index) {
        const fields = [
            {
                selector: `.role_selection_${index}`,
                errorSelector: `#role_selection_error_${index}`,
                message: 'This field is required'
            },
            {
                selector: `.pms_country_id_${index}`,
                errorSelector: `#pms_country_id_error_${index}`,
                message: 'This field is required'
            },
            {
                selector: `.client_id_${index}`,
                errorSelector: `#client_id_error_${index}`,
                message: 'This field is required'
            },
            {
                selector: `.department_id_${index}`,
                errorSelector: `#department_id_error_${index}`,
                message: 'This field is required',
                skip: $(`.role_selection_${index}`).val() === 'Nigran'
            },
            {
                selector: `.level_${index}`,
                errorSelector: `#level_error_${index}`,
                message: 'This field is required'
            }
        ];

        fields.forEach(field => {
            const fieldValue = $(field.selector).val();
            if (!field.skip && (fieldValue === null || fieldValue === '' || fieldValue === undefined)) {
                $(field.errorSelector).text(field.message);
                isValid = false;
            }
        });
    });

    return isValid;
}

$(document).on('change', '.role_selection', function () {
    const roleDataId = $(this).attr("data-id");
    const role = $(this).val();
    const $deptContainer = $('.department_container_' + roleDataId);
    const $deptDropdown = $('.department_id_' + roleDataId);

    $('.pms_country_id_' + roleDataId).prop('disabled', true).val('').trigger('change');
    $('.client_id_' + roleDataId).prop('disabled', true).empty().append('<option value="">Select Client</option>').trigger('change');
    $deptDropdown.prop('disabled', true).empty().append('<option value="">Select Department</option>').trigger('change');
    $('.level_' + roleDataId).prop('disabled', true).empty().append('<option value="">Select Level</option>').trigger('change');
    $('.hierarchyRow_' + roleDataId).find('.hierarchy-dropdown').remove();

    if (role) {
        $('.pms_country_id_' + roleDataId).prop('disabled', false);
        if (role === 'Nigran') {
            $deptContainer.hide();
            $deptDropdown.prop('disabled', true).val('');
        } else {
            $deptContainer.show();
            $deptDropdown.prop('disabled', true);
        }
    }
    clearSearchResults();
});

$(document).on('change', '.pms_country_id', function () {
    const pmsCountryIdDataId = $(this).attr("data-id");
    const countryId = $('.pms_country_id_' + pmsCountryIdDataId).val();
    const $clientDropdown = $('.client_id_' + pmsCountryIdDataId);
    const $deptDropdown = $('.department_id_' + pmsCountryIdDataId);
    const $levelDropdown = $('.level_' + pmsCountryIdDataId);

    $clientDropdown.empty().append('<option value="">Select Client</option>').prop('disabled', true).trigger('change');
    $deptDropdown.empty().append('<option value="">Select Department</option>').prop('disabled', true).trigger('change');
    $levelDropdown.empty().append('<option value="">Select Level</option>').prop('disabled', true).trigger('change');
    $('.hierarchyRow_' + pmsCountryIdDataId).find('.hierarchy-dropdown').remove();

    if (!countryId) return;

    $.ajax({
        url: "/clients",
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
});

$(document).on('change', '.client_id', function () {
    const clientIdDataId = $(this).attr("data-id");
    const clientId = $('.client_id_' + clientIdDataId).val();
    const role = $('.role_selection_' + clientIdDataId).val();
    const $deptDropdown = $('.department_id_' + clientIdDataId);
    const $deptContainer = $('.department_container_' + clientIdDataId);
    const $levelDropdown = $('.level_' + clientIdDataId);

    $deptDropdown.empty().append('<option value="">Select Department</option>').prop('disabled', true).trigger('change');
    $levelDropdown.empty().append('<option value="">Select Level</option>').prop('disabled', true).trigger('change');
    $('.hierarchyRow_' + clientIdDataId).find('.hierarchy-dropdown').remove();

    if (!clientId) return;

    if (role !== 'Nigran') {
        $.ajax({
            url: "/client-departments",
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

    $.ajax({
        url: "/hierLevels",
        type: 'GET',
        data: { clientId },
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
        },
        error: () => {
            $('#validationErrorMessage').text('Failed to fetch hierarchy levels! Please try again.');
            $('#validationError').removeClass('d-none');
        },
        complete: () => $levelDropdown.prop('disabled', false)
    });

    clearSearchResults();
});

$(document).on('change', '.level', function () {
    const levelDataId = $(this).attr("data-id");
    const selectedOption = $('.level_' + levelDataId).find('option:selected');
    const hlId = parseInt(selectedOption.data('hl-id'));
    const clientId = $('.client_id_' + levelDataId).val();
    const countryId = $('.pms_country_id_' + levelDataId).val();

    const $hierarchyRow = $('.hierarchyRow_' + levelDataId);
    $hierarchyRow.empty();

    if (!hlId || !clientId || !countryId) return;

    const levels = [];
    $(`.level_${levelDataId} option`).each(function () {
        const id = parseInt($(this).data('hl-id'));
        if (!isNaN(id)) {
            levels.push({
                id,
                name: $(this).data('hl-name')
            });
        }
    });

    levels.sort((a, b) => a.id - b.id);
    const selectedIndex = levels.findIndex(level => level.id === hlId);
    if (selectedIndex < 0) return;

    let hierarchyLevelsMap = {};

    const loadHierarchyDropdown = (hlId, parentHdId, levelName, index, prevValue = null) => {
        const dropdownId = `hierarchy_dropdown_${index}_${levelDataId}`;
        const dropdownHtml = `<div class="col-md-3 hierarchy-dropdown" data-index="${index}" data-hl-id="${hlId}">
            <label class="form-label" for="${dropdownId}">${levelName}:</label>
            <select name="permissions[${levelDataId}][hierarchy_levels][${hlId}][]" id="${dropdownId}" class="form-select select2-icons hierarchy-level hierarchy_dropdown_${index}">
                <option value="">Select ${levelName}</option>
            </select>
        </div>`;

        $hierarchyRow.append(dropdownHtml);
        const $dropdown = $(`#${dropdownId}`);

        $dropdown.select2({
            placeholder: `Select ${levelName}`,
            allowClear: false
        });

        if (index === 0 || prevValue) {
            $.ajax({
                url: "/orgHierDetail",
                type: 'GET',
                data: {
                    hl_id: hlId,
                    parent_hd_id: parentHdId,
                    clientId,
                    countryId
                },
                success: function (response) {
                    if (response.success && response.hlDetails) {
                        $dropdown.empty().append(`<option value="">Select ${levelName}</option>`);
                        $.each(response.hlDetails, (key, value) => {
                            $dropdown.append(`<option value="${key}" data-hierarchy-name="${value}">${value}</option>`);
                        });
                        $dropdown.trigger('change.select2');
                    }
                }
            });
        }

        $dropdown.on('change', function () {
            const selectedValue = $(this).val();
            const $this = $(this);
            const currentIndex = parseInt($this.closest('.hierarchy-dropdown').data('index'));
            const blockId = $this.closest('.cloned-section').find('.mainCon').data('id');

            if (!hierarchyLevelsMap[blockId]) {
                hierarchyLevelsMap[blockId] = {};
            }

            const levelId = levels[currentIndex]?.id;
            if (selectedValue && levelId && blockId !== undefined) {
                hierarchyLevelsMap[blockId][levelId] = selectedValue;
            } else if (levelId && blockId !== undefined) {
                delete hierarchyLevelsMap[blockId][levelId];
            }

            if (currentIndex < selectedIndex && selectedValue) {
                const nextDropdown = $(`.hierarchy_dropdown_${currentIndex + 1}`);
                if (nextDropdown.length) {
                    $.ajax({
                        url: "/orgHierDetail",
                        type: 'GET',
                        data: {
                            hl_id: levels[currentIndex + 1].id,
                            parent_hd_id: selectedValue,
                            clientId,
                            countryId
                        },
                        success: function (response) {
                            nextDropdown.empty().append(`<option value="">Select ${levels[currentIndex + 1].name}</option>`);
                            if (response.success && response.hlDetails) {
                                $.each(response.hlDetails, (key, value) => {
                                    nextDropdown.append(`<option value="${key}" data-hierarchy-name="${value}">${value}</option>`);
                                });
                            }
                            nextDropdown.trigger('change.select2');
                        }
                    });
                }
            }

            for (let i = currentIndex + 2; i <= selectedIndex; i++) {
                const subsequentDropdown = $(`.hierarchy_dropdown_${i}`);
                if (subsequentDropdown.length) {
                    subsequentDropdown.empty().append(`<option value="">Select ${levels[i].name}</option>`);
                    subsequentDropdown.trigger('change.select2');
                }

                const clearLevelId = levels[i]?.id;
                if (clearLevelId && hierarchyLevelsMap[blockId]) {
                    delete hierarchyLevelsMap[blockId][clearLevelId];
                }
            }

            console.log("Hierarchy Levels Map:", hierarchyLevelsMap);
        });
    };

    for (let i = 0; i <= selectedIndex; i++) {
        loadHierarchyDropdown(
            levels[i].id,
            i > 0 ? $(`.hierarchy_dropdown_${i - 1}`).val() : null,
            levels[i].name,
            i
        );
    }
});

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