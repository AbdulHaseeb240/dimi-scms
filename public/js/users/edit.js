
$(document).ready(function () {
    // Initialize Select2
    $('.form-select').select2({
        placeholder: 'Select an option',
        allowClear: true,
        width: '100%'
    });

}); $(document).on('click', '#cloneDiv', function () {
    let cloneIndex = $('#clonedData .cloned-section').length;

    // Find max existing data-id in all '.mainCon' elements inside '#clonedData'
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

            // Add index-based class names
            $appended.find('.pms_country_id').addClass('pms_country_id_' + cloneIndex);
            $appended.find('.client_id').addClass('client_id_' + cloneIndex);
            $appended.find('.department_id').addClass('department_id_' + cloneIndex);
            $appended.find('.role').addClass('role_' + cloneIndex);
            $appended.find('.role_selection').addClass('role_selection_' + cloneIndex);
            $appended.find('.level').addClass('level_' + cloneIndex);
            $appended.find('.department_container').addClass('department_container_' + cloneIndex);
            $appended.find('.hierarchyRow').addClass('hierarchyRow_' + cloneIndex);

            $appended.find('.role_selection').attr('data-id', cloneIndex);
            $appended.find('.pms_country_id').attr('data-id', cloneIndex);
            $appended.find('.client_id').attr('data-id', cloneIndex);
            $appended.find('.department_id').attr('data-id', cloneIndex);
            $appended.find('.role').attr('data-id', cloneIndex);
            $appended.find('.level').attr('data-id', cloneIndex);

            // Disable newly added fields
            $appended.find('[class*=pms_country_id_], [class*=client_id_], [class*=department_id_], [class*=level_]').prop('disabled', true);

            // Add the cloned-section class to track count easily
            $appended.addClass('cloned-section');

            // Set data-id attribute on the root .mainCon inside appended content
            $appended.find('.mainCon').attr('data-id', conleg);

            // Append to DOM
            $('#clonedData').append($appended);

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
// Clear search results

function clearSearchResults() {
    $('#searchResults').empty();
    $('#validationError').addClass('d-none');
}

// Toggle dropdowns

$(document).on('change', '.role_selection', function () {
    const roleDataId = $(this).attr("data-id");
    const role = $(this).val();
    const $deptContainer = $('.department_container_' + roleDataId);
    const $deptDropdown = $('.department_id_' + roleDataId);

    $('.pms_country_id_' + roleDataId).prop('disabled', true).val('').trigger('change');
    $('.client_id_' + roleDataId).prop('disabled', true).empty().append('<option value="">Select Client</option>').trigger(
        'change');
    $deptDropdown.prop('disabled', true).empty().append('<option value="">Select Department</option>').trigger(
        'change');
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
            skip: $('#role_selection').val() === 'Nigran'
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
    console.log("formSerialize", formSerialize);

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
                response.data.forEach(function (item) {
                    $('#jdTableBody').append(`
                        <tr>
                            <td><h4>${item.jadwal_title}</h4></td>
                        </tr>
                    `);
                });
            } else {
                $("#jdTable").show();
                $('#jdTableBody').html('<tr><td><h4>No results found</h4></td> ');
            }
        },
        error: function (xhr) {
            $('#validationErrorMessage').text(xhr.responseJSON?.message || 'Failed to fetch search results.');
            $('#validationError').removeClass('d-none');
        }
    });
});


// Load clients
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
        data: {
            countryId
        },
        beforeSend: () => $clientDropdown.prop('disabled', true),
        success: function (response) {
            $clientDropdown.empty().append('<option value="">Select Client</option>');
            if (response.success && response.data) {
                $.each(response.data, (key, client) => {
                    $clientDropdown.append(`<option value="${key}">${client}</option>`);
                });
                $clientDropdown.prop('disabled', false).trigger('change.select2');
            } else {
                $('#validationErrorMessage').text(
                    'No clients found! Please select a different country.');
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

// Load hierarchy levels and departments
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
                    $.each(response.data, (key, dept) => {
                        $deptDropdown.append(`<option value="${key}">${dept}</option>`);
                    });
                    $deptDropdown.prop('disabled', false).trigger('change.select2');
                } else {
                    $('#validationErrorMessage').text(
                        'No departments found! Please select a different client.');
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
        },
        error: () => {
            $('#validationErrorMessage').text('Failed to fetch hierarchy levels! Please try again.');
            $('#validationError').removeClass('d-none');
        },
        complete: () => $levelDropdown.prop('disabled', false)
    });

    clearSearchResults();
});

// Load dependent hierarchies
// $(document).on('change', '.level', function () {
//     const levelDataId = $(this).attr("data-id");
//     const selectedOption = $('.level_' + levelDataId).find('option:selected');
//     const hlId = parseInt(selectedOption.data('hl-id'));
//     const clientId = $('.client_id_' + levelDataId).val();
//     const countryId = $('.pms_country_id_' + levelDataId).val();

//     const $hierarchyRow = $('.hierarchyRow_' + levelDataId);
//     $hierarchyRow.empty(); // Clear old dropdowns

//     if (!hlId || !clientId || !countryId) return;

//     const levels = [];
//     $(`.level_${levelDataId} option`).each(function () {
//         const id = parseInt($(this).data('hl-id'));
//         if (!isNaN(id)) {
//             levels.push({
//                 id,
//                 name: $(this).data('hl-name')
//             });
//         }
//     });

//     levels.sort((a, b) => a.id - b.id);
//     const selectedIndex = levels.findIndex(level => level.id === hlId);
//     if (selectedIndex < 0) return;

//     const loadHierarchyDropdown = (hlId, parentHdId, levelName, index, prevValue = null) => {
//         const dropdownId = `hierarchy_dropdown_${index}_${levelDataId}`;
//         const dropdownHtml = `
//             <div class="col-md-3 hierarchy-dropdown" data-index="${index}" data-hl-id="${hlId}">
//                 <label class="form-label" for="${dropdownId}">${levelName}:</label>
//                 <select name="hierarc   hy_levels[]" id="${dropdownId}" class="form-select select2-icons hierarchy-level hierarchy_dropdown_${index}">
//                     <option value="">Select ${levelName}</option>
//                 </select>
//             </div>
//         `;

//         $hierarchyRow.append(dropdownHtml);
//         const $dropdown = $(`#${dropdownId}`);

//         $dropdown.select2({
//             placeholder: `Select ${levelName}`,
//             allowClear: false
//         });

//         if (index === 0 || prevValue) {
//             $.ajax({
//                 url: "/orgHierDetail",
//                 type: 'GET',
//                 data: {
//                     hl_id: hlId,
//                     parent_hd_id: parentHdId,
//                     clientId,
//                     countryId
//                 },
//                 success: function (response) {
//                     if (response.success && response.hlDetails) {
//                         $dropdown.empty().append(`<option value="">Select ${levelName}</option>`);
//                         $.each(response.hlDetails, (key, value) => {
//                             $dropdown.append(`<option value="${key}" data-hierarchy-name="${value}">${value}</option>`);
//                         });
//                         $dropdown.trigger('change.select2');
//                     }
//                 }
//             });
//         }

//         $dropdown.on('change', function () {
//             const selectedValue = $(this).val();
//             const currentIndex = parseInt($(this).closest('.hierarchy-dropdown').data('index'));

//             if (currentIndex < selectedIndex && selectedValue) {
//                 const nextDropdown = $(`.hierarchy_dropdown_${currentIndex + 1}`);
//                 if (nextDropdown.length) {
//                     $.ajax({
//                         url: "/orgHierDetail",
//                         type: 'GET',
//                         data: {
//                             hl_id: levels[currentIndex + 1].id,
//                             parent_hd_id: selectedValue,
//                             clientId,
//                             countryId
//                         },
//                         success: function (response) {
//                             nextDropdown.empty().append(`<option value="">Select ${levels[currentIndex + 1].name}</option>`);
//                             if (response.success && response.hlDetails) {
//                                 $.each(response.hlDetails, (key, value) => {
//                                     nextDropdown.append(`<option value="${key}" data-hierarchy-name="${value}">${value}</option>`);
//                                 });
//                             }
//                             nextDropdown.trigger('change.select2');
//                         }
//                     });
//                 }
//             }

//             for (let i = currentIndex + 2; i <= selectedIndex; i++) {
//                 const subsequentDropdown = $(`.hierarchy_dropdown_${i}`);
//                 if (subsequentDropdown.length) {
//                     subsequentDropdown.empty().append(`<option value="">Select ${levels[i].name}</option>`);
//                     subsequentDropdown.trigger('change.select2');
//                 }
//             }
//         });
//     };

//     for (let i = 0; i <= selectedIndex; i++) {
//         loadHierarchyDropdown(
//             levels[i].id,
//             i > 0 ? $(`.hierarchy_dropdown_${i - 1}`).val() : null,
//             levels[i].name,
//             i
//         );
//     }
// });

$(document).on('change', '.level', function () {
    const levelDataId = $(this).attr("data-id");
    const selectedOption = $('.level_' + levelDataId).find('option:selected');
    const hlId = parseInt(selectedOption.data('hl-id'));
    const clientId = $('.client_id_' + levelDataId).val();
    const countryId = $('.pms_country_id_' + levelDataId).val();

    const $hierarchyRow = $('.hierarchyRow_' + levelDataId);
    $hierarchyRow.empty(); // Clear old dropdowns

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

    let hierarchyLevelsMap = {}; // Global object to hold per-block data

  const loadHierarchyDropdown = (hlId, parentHdId, levelName, index, prevValue = null) => {
    const dropdownId = `hierarchy_dropdown_${index}_${levelDataId}`;
    const dropdownHtml = `<div class="col-md-3 hierarchy-dropdown" data-index="${index}" data-hl-id="${hlId}">
        <label class="form-label" for="${dropdownId}">${levelName}:</label>
        <select name="hierarchy_levels[${hlId}][]" id="${dropdownId}" class="form-select select2-icons hierarchy-level hierarchy_dropdown_${index}">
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
        const blockId = $this.closest('.hierarchy-block').data('block-id'); // Wrapper must have data-block-id

        const levelId = levels[currentIndex]?.id;

        // Initialize hierarchy map for block if not present
        if (!hierarchyLevelsMap[blockId]) {
            hierarchyLevelsMap[blockId] = {};
        }

        // Save selected value (overwrite old value)
        if (selectedValue && levelId && blockId !== undefined) {
            hierarchyLevelsMap[blockId][levelId] = selectedValue;
        } else if (levelId && blockId !== undefined) {
            // Remove if cleared
            delete hierarchyLevelsMap[blockId][levelId];
        }

        // Load next dropdown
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

        // Clear dropdowns below current level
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