$(document).ready(function () {
    // Initialize Select2 and prefill all dropdowns
    $('.permission-set').each(function () {
        let index = $(this).data('index');
        initializeSelect2(index);

        let roleSelection = $(`#role_selection_${index}`).val();
        if (roleSelection) {
            toggleDropdowns(index); // Show/hide dept based on role
        }

        let countryId = $(`#pms_country_id_${index}`).val();
        if (countryId) {
            loadClients(index).then(() => {
                // Now set client value from data-selected_id and trigger change
                let clientId = $(`#client_id_${index}`).data('selected_id');
                if (clientId) {
                    $(`#client_id_${index}`).val(clientId).trigger('change.select2');

                    // Manually set value for select2 if needed
                    let optionExists = $(`#client_id_${index} option[value="${clientId}"]`).length;
                    if (!optionExists) {
                        $(`#client_id_${index}`).append(`<option value="${clientId}" selected></option>`).trigger('change.select2');
                    }

                    loadHierarchyLevels(index).then(() => {
                        let levelId = $(`#level_${index}`).data('selected_id');
                        if (levelId) {
                            $(`#level_${index}`).val(levelId).trigger('change.select2');

                            // Ensure option exists before setting again
                            let levelOptionExists = $(`#level_${index} option[value="${levelId}"]`).length;
                            if (!levelOptionExists) {
                                $(`#level_${index}`).append(`<option value="${levelId}" selected></option>`).trigger('change.select2');
                            }

                            loadPrefilledHierarchy(index); // <- This must run AFTER level is set
                        }
                    });
                }
            });
        }
    });


    // Add Permission button handler
    let permissionIndex = $('.permission-set').length;
    $('#addPermission').on('click', function () {
        addPermissionSet(permissionIndex);
        permissionIndex++;
    });


    // Remove Permission button handler
    $(document).on('click', '.remove-permission', function () {
        let button = $(this);
        let index = button.data('index'); // HTML index
        let userId = button.data('user_id'); // HTML index
        let id = button.data('id'); // HTML index
        let role_id = button.data('role_id'); // HTML index

        if (confirm('Are you sure you want to delete this permission?')) {
            $.ajax({
                url: window.AppRoutes.users_remove_permissions, // Replace with actual API URL
                method: 'POST',              // or 'DELETE' based on backend
                data: { id: id, role_id: role_id, userId: userId },
                success: function (response) {
                    alert('Deleted successfully!');
                    button.parent().parent().remove();
                },
                error: function (xhr) {
                    alert('Something went wrong while deleting.');
                }
            });
        }
    });

    // Clear error on dropdown or textarea change
    $(document).on("change", "select, textarea", function () {
        let $element = $(this);
        if ($element.val()) {
            $element.removeClass("is-invalid");
            $element.closest(".col-md-3, .col-md-6").find(".invalid-feedback").text("");
        }
        $('#validationError').addClass("d-none");
    });

    // Form submit handler
    // $("#userEditForm").on("submit", function (e) {
    //     e.preventDefault();

    //     if (validateSaveForm()) {
    //         this.submit();
    //     } else {
    //         $('#update').prop('disabled', false).text('Update');
    //     }
    // });
    function validateRukneShuraForm() {
        $(".form-select, .form-control").removeClass("is-invalid");
        $(".invalid-feedback").text("");
        $("#validationError").addClass("d-none");
        let isValid = true;
    
        if (!$("#account_title").val()) {
            $("#account_title").addClass("is-invalid");
            $("#account_title").closest(".col-md-4").find(".invalid-feedback").text("Please Enter a Title.");
            isValid = false;
        }
    
        $('.rukne-shura-set').each(function () {
            let index = $(this).data('index');
            let fields = [
                { id: `pms_country_id_${index}`, message: "Please select a valid country." },
                { id: `client_id_${index}`, message: "Please select a valid client." },
                { id: `role_${index}`, message: "Please select a valid role." },
                { id: `department_id_${index}`, message: "Please select a valid department." },
                // { id: `is_rukny_shura_${index}`, message: "Please select a valid Rukny shura." }
            ];
    
            fields.forEach((field) => {
                if (!$(`#${field.id}`).val()) {
                    $(`#${field.id}`).addClass("is-invalid");
                    $(`#${field.id}`).closest(".col-md-3").find(".invalid-feedback").text(field.message);
                    isValid = false;
                }
            });
        });
    
        return isValid;
    }
    
    $("#userEditForm").on("submit", function (e) {
        e.preventDefault();
        let isValid;
        if ($(".rukne-shura-set").length > 0) {
            console.log("1");
            isValid = validateRukneShuraForm();
        } else {
            isValid = validateSaveForm();
        }
        if (isValid) {
            this.submit();
        } else {
            $('#update').prop('disabled', false).text('Update');
        }
    });

});

// Initialize Select2 for dropdowns
function initializeSelect2(index) {
    let dropdowns = [
        { id: `pms_country_id_${index}`, placeholder: "Select Country" },
        { id: `client_id_${index}`, placeholder: "Select Client" },
        { id: `department_id_${index}`, placeholder: "Select Department" },
        { id: `level_${index}`, placeholder: "Select Level" },
        { id: `role_${index}`, placeholder: "Select Role" },
        { id: `role_selection_${index}`, placeholder: "Select Role" },
    ];

    dropdowns.forEach((d) => {
        $(`#${d.id}`).select2({ placeholder: d.placeholder, allowClear: false });
    });

    // Disable dropdowns initially
    $(`#client_id_${index}, #department_id_${index}, #level_${index}`).prop("disabled", true);
}
let isRukneShura = false;
function initializeRukneShuraSelect2(index) {
    isRukneShura = true;  
    let dropdowns = [
        { id: `pms_country_id_${index}`, placeholder: "Select Country" },
        { id: `client_id_${index}`, placeholder: "Select Client" },
        { id: `department_id_${index}`, placeholder: "Select Department" },
        { id: `role_${index}`, placeholder: "Select Role" }
    ];

    dropdowns.forEach((d) => {
        $(`#${d.id}`).select2({
            placeholder: d.placeholder,
            allowClear: false
        });
    });

    // hide role_selection and level for Rukne Shura
    $(`#role_selection_${index}`).closest(".col-md-3").hide();
    $(`#level_${index}`).closest(".col-md-3").hide();

    // disable dept only if it's not multiple
    $(`#department_id_${index}`).each(function () {
        if (!$(this).prop("multiple")) {
            $(this).prop("disabled", true);
        }
    });
}
$(document).on('change', '#add_rukne_shura', function () {
    const index = $('.permission-set').length - 1;
   
    if ($(this).is(':checked')) {
        initializeRukneShuraSelect2(index);
    } else {
        isRukneShura = false;
        $('.permission-set').remove();
    }
});

// Add new permission set
function addPermissionSet(index) {

    let rolesOptions = window.AppRoles ? Object.entries(window.AppRoles).map(([key, val]) =>
        `<option value="${key}">${val}</option>`
    ).join('') : '';

    let selectionsOptions = window.AppSelections ? Object.entries(window.AppSelections).map(([key, selection]) =>
        `<option value="${key}">${selection}</option>`
    ).join('') : '';

    let countriesOptions = window.AppCountries ? window.AppCountries.map(country =>
        `<option value="${country.id}">${country.name}</option>`
    ).join('') : '';

    let permissionHtml = `
        <div class="permission-set row g-3 mt-3" data-index="${index}">
            <input type="hidden" name="permissions[${index}][hierarchy_details]" class="hierarchy-details" value="[]">
            <div class="col-md-3">
                <label for="pms_country_id_${index}" class="form-label">Country:</label>
                <select name="permissions[${index}][pms_country_id]" id="pms_country_id_${index}" class="form-select select2-icons" onchange="loadClients(${index})" required>
                    <option value="" disabled selected>Select Country</option>
                    ${countriesOptions}
                </select>
                <div class="invalid-feedback">Please select a valid country.</div>
            </div>
            <div class="col-md-3">
                <label for="client_id_${index}" class="form-label">Client:</label>
                <select name="permissions[${index}][client_id]" id="client_id_${index}" class="form-select select2-icons" onchange="loadHierarchyLevels(${index})" required>
                    <option value="" disabled selected>Select Client</option>
                </select>
                <div class="invalid-feedback">Please select a valid client.</div>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="role_${index}">Role</label>
                <select name="permissions[${index}][role]" id="role_${index}" class="form-select role">
                    <option value="" disabled selected>Select Role</option>
                </select>
                <div class="invalid-feedback">Please select a valid role.</div>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="role_selection_${index}">Selection:</label>
                <select name="permissions[${index}][role_selection]" id="role_selection_${index}" class="form-select" onchange="toggleDropdowns(${index})" required>
                    <option value="" disabled selected>Select Role</option>
                    ${selectionsOptions}
                </select>
                <div class="invalid-feedback">Please select a valid role.</div>
            </div>
          
          
            <div class="col-md-3" id="department_container_${index}">
                <label for="department_id_${index}" class="form-label">Department:</label>
                <select name="permissions[${index}][department_id]" id="department_id_${index}" class="form-select select2-icons">
                    <option value="" disabled selected>Select Department</option>
                </select>
                <div class="invalid-feedback">Please select a valid department.</div>
            </div>
            <div class="row g-3" id="hierarchyRow_${index}">
                <div class="col-md-3" id="level_container_${index}">
                    <label class="form-label" for="level_${index}">Level:</label>
                    <select name="permissions[${index}][level]" id="level_${index}" class="form-select select2-icons" onchange="loadDependentHierarchies(${index})" required>
                        <option value="" disabled selected>Select Level</option>
                    </select>
                    <div class="invalid-feedback">Please select a valid level.</div>
                </div>
            </div>
            <div class="col-md-3">
                <button type="button" class="btn btn-danger remove-permission" data-index="${index}">Remove</button>
            </div>
        </div>
    `;
    $('#permissionsContainer').prepend(permissionHtml);
    initializeSelect2(index);
}


// Form validation
function validateSaveForm() {
    $(".form-select, .form-control").removeClass("is-invalid");
    $(".invalid-feedback").text("");
    $("#validationError").addClass("d-none");
    let isValid = true;

    if (!$("#account_title").val()) {
        $("#account_title").addClass("is-invalid");
        $("#account_title").closest(".col-md-4").find(".invalid-feedback").text("Please Enter a Title.");
        isValid = false;
    }

    $('.permission-set').each(function () {
        let index = $(this).data('index');
        let fields = [
            { id: `role_${index}`, message: "Please select a valid role." },
            { id: `role_selection_${index}`, message: "Please select a valid role." },
            { id: `pms_country_id_${index}`, message: "Please select a valid country." },
            { id: `client_id_${index}`, message: "Please select a valid client." },
            {
                id: `department_id_${index}`,
                message: "Please select a valid department.",
                skip: $(`#role_selection_${index}`).val() === "Nigran",
            },
            { id: `level_${index}`, message: "Please select a valid level." },
        ];

        fields.forEach((field) => {
            if (!field.skip && !$(`#${field.id}`).val()) {
                $(`#${field.id}`).addClass("is-invalid");
                $(`#${field.id}`).closest(".col-md-3").find(".invalid-feedback").text(field.message);
                isValid = false;
            }
        });

        $(`#hierarchyRow_${index} .hierarchy-dropdown select`).each(function () {
            let $dropdown = $(this);
            let levelName = $dropdown.closest(".hierarchy-dropdown").find(".form-label").text().replace(":", "");
            if (!$dropdown.val()) {
                $dropdown.addClass("is-invalid");
                $dropdown.closest(".hierarchy-dropdown").find(".invalid-feedback").text(`Please select a valid ${levelName}.`);
                isValid = false;
            }
        });
    });

    return isValid;
}


// Toggle dropdowns based on role selection
function toggleDropdowns(index) {
    let role = $(`#role_selection_${index}`).val();
    let $deptContainer = $(`#department_container_${index}`);
    let $deptDropdown = $(`#department_id_${index}`);
    let $pms_country_id = $(`#pms_country_id_${index}`);

    $(`#hierarchyRow_${index}`).find(".hierarchy-dropdown").remove();

    $pms_country_id.prop("disabled", true);

    if (role) {
        $pms_country_id.prop("disabled", false);

        if (role === "Nigran") {
            $deptContainer.hide();
            $deptDropdown.prop("disabled", true).val("");
        } else {
            $deptContainer.show();
            $deptDropdown.prop("disabled", false).val("");
        }
    }
}

// 🚀 Initialize Full Hierarchy Setup
async function initializeHierarchy(index) {
    try {
        await loadClients(index);
        await loadHierarchyLevels(index);
        await loadMutipleDeptCnt(index);
        loadDependentHierarchies(index);
        loadPrefilledHierarchy(index);
        loadMutipleDeptCnt(index);
    } catch (error) {
        console.error(`Error initializing hierarchy at index ${index}:`, error);
    }
}

// Load clients (returns a promise for chaining)
function loadClients(index) {
    return new Promise((resolve, reject) => {
        const countryId = $(`#pms_country_id_${index}`).val();
        const selectedClientId = $(`#client_id_${index}`).data('selected_id');
        const $clientDropdown = $(`#client_id_${index}`);
        const $deptDropdown = $(`#department_id_${index}`);
        const $levelDropdown = $(`#level_${index}`);

        // Reset dropdowns
        [$clientDropdown, $deptDropdown, $levelDropdown].forEach($el => {
            $el.empty().append('<option value="" disabled selected>Select</option>')
                .prop("disabled", true).trigger("change");
        });

        $(`#hierarchyRow_${index}`).find(".hierarchy-dropdown").remove();

        if (!countryId) return resolve();
        $.ajax({
            url: window.AppRoutes.clients,
            type: "GET",
            data: { countryId , isRukneShura : isRukneShura},
            beforeSend: () => $clientDropdown.prop("disabled", true),
            success: function (response) {
                // $clientDropdown.empty().append('<option value="" disabled selected>Select Client</option>');
                $clientDropdown.empty().append('<option></option>');
                if (response.success && response.data) {
                    $.each(response.data, (key, client) => {
                        const isSelected = key == selectedClientId ? 'selected' : '';
                        $clientDropdown.append(`<option value="${key}" ${isSelected}>${client}</option>`);
                    });
                    $clientDropdown.prop("disabled", false).trigger("change.select2");
                    resolve();
                } else {
                    showError("No clients found! Please select a different country.");
                    resolve();
                }
            },
            error: () => {
                showError("Failed to fetch clients! Please try again.");
                reject();
            },
            complete: () => $clientDropdown.prop("disabled", false)
        });
    });
}


// Load hierarchy levels (returns a promise for chaining)
function loadHierarchyLevels(index) {
    return new Promise((resolve, reject) => {
        const clientId = $(`#client_id_${index}`).val();
        const selectedDeptId = $(`#department_id_${index}`).data('selected_id');
        const selectedRoleId = $(`#role_${index}`).data('selected_id');
        const selectedLevelId = $(`#level_${index}`).data('selected_id');

        const $deptDropdown = $(`#department_id_${index}`);
        const $roleDropdown = $(`#role_${index}`);
        const $levelDropdown = $(`#level_${index}`);

        [$roleDropdown, $deptDropdown, $levelDropdown].forEach($el => {
            $el.empty().append('<option value="" disabled selected>Select</option>')
                .prop("disabled", true).trigger("change");
        });

        if (!clientId) return resolve();

        // Get departments and roles
        $.ajax({
            url: window.AppRoutes.clientDepartments,
            type: "GET",
            data: { clientId },
            success: function (response) {
                if (response.success && response.data) {
                    $.each(response.data, (key, dept) => {
                        const isSelected = key == selectedDeptId ? 'selected' : '';
                        $deptDropdown.append(`<option value="${key}" ${isSelected}>${dept}</option>`);
                    });
                    $deptDropdown.prop("disabled", false).trigger("change.select2");
                } else {
                    showError("No departments found! Please select a different client.");
                }

                // Get roles
                $.ajax({
                    url: window.AppRoutes.clients_roles,
                    type: "POST",
                    data: { clientId },
                    success: function (response) {
                        $roleDropdown.empty().append('<option value="" disabled selected>Select Role</option>');
                        $.each(response.data, (key, role) => {
                            const isSelected = role.id == selectedRoleId ? 'selected' : '';
                            $roleDropdown.append(`<option value="${role.id}" ${isSelected}>${role.name}</option>`);
                        });
                        $roleDropdown.prop("disabled", false).trigger("change.select2");
                    }
                });
            },
            error: () => {
                showError("Failed to fetch departments!");
                reject();
            },
            complete: () => {
                // Load hierarchy levels
                $.ajax({
                    url: window.AppRoutes.hierarchyLevels,
                    type: "GET",
                    data: { clientId },
                    success: function (response) {
                        if (response.success && response.data?.length > 0) {
                            $.each(response.data, (key, level) => {
                                if (level.id !== 48) {
                                    const isSelected = level.id == selectedLevelId ? 'selected' : '';
                                    $levelDropdown.append(
                                        `<option value="${level.id}" data-hl-id="${level.id}" data-hl-name="${level.hl_name}" ${isSelected}>${level.hl_name}</option>`
                                    );
                                }
                            });
                            $levelDropdown.prop("disabled", false).trigger("change.select2");
                            resolve();
                        } else {
                            showError("No hierarchy levels found.");
                            resolve();
                        }
                    },
                    error: () => {
                        showError("Failed to fetch hierarchy levels!");
                        reject();
                    },
                    complete: () => $levelDropdown.prop("disabled", false)
                });
            }
        });
    });
}
function showError(message) {
    $("#validationErrorMessage").text(message);
    $("#validationError").removeClass("d-none");
}


// Load dependent hierarchies
function loadDependentHierarchies(index) {
    let selectedOption = $(`#level_${index}`).find('option:selected');
    let hlId = parseInt(selectedOption.data('hl-id'));
    let clientId = $(`#client_id_${index}`).val();
    let countryId = $(`#pms_country_id_${index}`).val();

    // Clear existing hierarchy dropdowns to prevent duplication
    $(`#hierarchyRow_${index}`).find('.hierarchy-dropdown').remove();

    if (!hlId || !clientId || !countryId) return;

    let levels = [];
    $(`#level_${index} option`).each(function () {
        let $option = $(this);
        if ($option.val()) {
            levels.push({
                id: parseInt($option.data('hl-id')),
                name: $option.data('hl-name'),
                value: $option.val()
            });
        }
    });

    let selectedIndex = $(`#level_${index} option`).index(selectedOption) - 1;

    const loadHierarchyDropdown = (hlId, parentHdId, levelName, dropdownIndex, prevDropdownValue = null) => {
        let dropdownId = `hierarchy_dropdown_${index}_${dropdownIndex}`;
        let dropdownHtml = `
            <div class="col-md-3 hierarchy-dropdown" data-index="${dropdownIndex}" data-hl-id="${hlId}">
                <label class="form-label" for="${dropdownId}">${levelName}:</label>
                <select name="permissions[${index}][hierarchy_levels][]" id="${dropdownId}" class="form-select select2-icons hierarchy-level">
                    <option value="" disabled selected>Select ${levelName}</option>
                </select>
                <div class="invalid-feedback"></div>
            </div>
        `;

        $(`#hierarchyRow_${index}`).append(dropdownHtml);
        let $dropdown = $(`#${dropdownId}`);

        $dropdown.select2({
            placeholder: `Select ${levelName}`,
            allowClear: false
        }).trigger('change.select2');

        $dropdown.on('select2:select', function () {
            setTimeout(() => {
                $(this).select2('close');
            }, 0);
        });

        $dropdown.on('change', function () {
            let selectedValue = $(this).val();
            updateHierarchyDetails(index); // Update JSON on change
            let currentIndex = parseInt($(this).closest('.hierarchy-dropdown').data('index'));

            if (currentIndex < selectedIndex && selectedValue) {
                let nextHlId = levels[currentIndex + 1].id;
                let nextLevelName = levels[currentIndex + 1].name;
                let nextDropdown = $(`#hierarchy_dropdown_${index}_${currentIndex + 1}`);

                if (nextDropdown.length) {
                    $.ajax({
                        url: window.AppRoutes.orgHierarchyDetail,
                        type: 'GET',
                        data: {
                            hl_id: nextHlId,
                            parent_hd_id: selectedValue,
                            clientId,
                            countryId
                        },
                        success: function (response) {
                            if (response.success && response.hlDetails) {
                                nextDropdown.empty().append(`<option value="" disabled selected>Select ${nextLevelName}</option>`);
                                $.each(response.hlDetails, (key, value) => {
                                    nextDropdown.append(
                                        `<option value="${key}" data-hierarchy-name="${value}">${value}</option>`
                                    );
                                });
                                nextDropdown.trigger('change.select2');
                            } else {
                                nextDropdown.empty().append(`<option value="" disabled selected>Select ${nextLevelName}</option>`);
                                nextDropdown.trigger('change.select2');
                                $('#validationErrorMessage').text(response.message || `No data found for ${nextLevelName}.`);
                                $('#validationError').removeClass('d-none');
                            }
                        },
                        error: () => {
                            nextDropdown.empty().append(`<option value="" disabled selected>Select ${nextLevelName}</option>`);
                            nextDropdown.trigger('change.select2');
                            $('#validationErrorMessage').text(`No data found for ${nextLevelName}.`);
                            $('#validationError').removeClass('d-none');
                        }
                    });
                }
            }

            for (let i = currentIndex + 2; i <= selectedIndex; i++) {
                let subsequentDropdown = $(`#hierarchy_dropdown_${index}_${i}`);
                if (subsequentDropdown.length) {
                    subsequentDropdown.empty().append(`<option value="" disabled selected>Select ${levels[i].name}</option>`);
                    subsequentDropdown.trigger('change.select2');
                }
            }
        });

        if (dropdownIndex === 0 || prevDropdownValue) {
            $.ajax({
                url: window.AppRoutes.orgHierarchyDetail,
                type: 'GET',
                data: { hl_id: hlId, parent_hd_id: parentHdId, clientId, countryId },
                success: function (response) {
                    if (response.success && response.hlDetails) {
                        $dropdown.empty().append(`<option value="" disabled ${!prevDropdownValue ? 'selected' : ''}>Select ${levelName}</option>`);
                        $.each(response.hlDetails, (key, value) => {
                            $dropdown.append(
                                `<option value="${key}" data-hierarchy-name="${value}">${value}</option>`
                            );
                        });
                        $dropdown.trigger('change');
                    }
                },
                error: () => {
                    $('#validationErrorMessage').text(`Failed to fetch data for ${levelName}. Please try again.`);
                    $('#validationError').removeClass('d-none');
                }
            });
        }
    };

    for (let i = 0; i <= selectedIndex; i++) {
        let parentValue = i > 0 ? $(`#hierarchy_dropdown_${index}_${i - 1}`).val() : null;
        loadHierarchyDropdown(levels[i].id, null, levels[i].name, i, parentValue);
    }
}

async function loadPrefilledHierarchy(index) {
    let hierarchyDetails = $(`.permission-set[data-index="${index}"] .hierarchy-details`).val();
    if (!hierarchyDetails) return;

    try {
        hierarchyDetails = JSON.parse(hierarchyDetails);
        if (!Array.isArray(hierarchyDetails)) return;

        let selectedLevelId = $(`#level_${index}`).val();
        if (!selectedLevelId) return;

        let levels = [];
        $(`#level_${index} option`).each(function () {
            let $option = $(this);
            if ($option.val()) {
                levels.push({
                    id: parseInt($option.data('hl-id')),
                    name: $option.data('hl-name'),
                    value: $option.val()
                });
            }
        });

        let selectedIndex = levels.findIndex(level => level.id == selectedLevelId);
        if (selectedIndex === -1) return;

        // Clear existing hierarchy dropdowns to prevent duplication
        $(`#hierarchyRow_${index}`).find('.hierarchy-dropdown').remove();

        // Sequentially load dropdowns one by one
        for (let idx = 0; idx <= selectedIndex; idx++) {
            let detail = hierarchyDetails[idx];
            if (!detail) continue;

            let hlId = detail.org_hier_level_id;
            let parentHdId = idx > 0 ? hierarchyDetails[idx - 1].org_hier_id : null;
            let levelName = levels[idx]?.name;
            if (!levelName) continue;

            let dropdownId = `hierarchy_dropdown_${index}_${idx}`;

            // Create dropdown if it doesn't exist
            if (!$(`#${dropdownId}`).length) {
                let dropdownHtml = `
                    <div class="col-md-3 hierarchy-dropdown" data-index="${idx}" data-hl-id="${hlId}">
                        <label class="form-label" for="${dropdownId}">${levelName}:</label>
                        <select name="permissions[${index}][hierarchy_levels][]" id="${dropdownId}" class="form-select select2-icons hierarchy-level">
                            <option value="" disabled selected>Select ${levelName}</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                `;
                $(`#hierarchyRow_${index}`).append(dropdownHtml);
            }

            let $dropdown = $(`#${dropdownId}`);
            $dropdown.select2({ placeholder: `Select ${levelName}`, allowClear: false });

            // Load options into dropdown via await
            const options = await fetchHierarchyOptions(hlId, parentHdId, index);
            if (options?.length) {
                $dropdown.empty().append(`<option value="" disabled>Select ${levelName}</option>`);
                options.forEach(({ key, value }) => {
                    let isSelected = key == detail.org_hier_id ? 'selected' : '';
                    $dropdown.append(`<option value="${key}" ${isSelected} data-hierarchy-name="${value}">${value}</option>`);
                });
                $dropdown.trigger('change.select2');
            }

            // Trigger change ONLY if it's not the last one (to load dependents)
            if (idx < selectedIndex && detail.org_hier_id) {
                $dropdown.val(detail.org_hier_id).trigger('change');
            }
        }
    } catch (e) {
        console.error('Error prefilling hierarchy details:', e);
    }
}

function fetchHierarchyOptions(hlId, parentHdId, index) {
    let clientId = $(`#client_id_${index}`).val();
    let countryId = $(`#pms_country_id_${index}`).val();

    return new Promise((resolve, reject) => {
        $.ajax({
            url: window.AppRoutes.orgHierarchyDetail,
            type: 'GET',
            data: { hl_id: hlId, parent_hd_id: parentHdId, clientId, countryId },
            success: function (response) {
                if (response.success && response.hlDetails) {
                    let result = Object.entries(response.hlDetails).map(([key, value]) => ({ key, value }));
                    resolve(result);
                } else {
                    resolve([]);
                }
            },
            error: () => {
                $('#validationErrorMessage').text(`Failed to fetch data for ${hlId}.`);
                $('#validationError').removeClass('d-none');
                resolve([]);
            }
        });
    });
}


// Update hierarchy_details JSON
function updateHierarchyDetails(index) {
    let hierarchyDetails = [];
    let $hierarchyDropdowns = $(`#hierarchyRow_${index} .hierarchy-dropdown select`);

    $hierarchyDropdowns.each(function (i) {
        let $dropdown = $(this);
        let hlId = $dropdown.closest('.hierarchy-dropdown').data('hl-id');
        let orgHierId = $dropdown.val();
        if (orgHierId) {
            hierarchyDetails.push({
                org_hier_level_id: hlId,
                org_hier_id: orgHierId
            });
        }
    });

    // Fixed typo: .horsepower-details to .hierarchy-details
    $(`.permission-set[data-index="${index}"] .hierarchy-details`).val(JSON.stringify(hierarchyDetails));
}


let addRukneShuraPermissionIndex = 0;

// CLICK EVENT
$('#add_rukne_shura').on('click', function () {
    addRukneShuraPermissionSet(addRukneShuraPermissionIndex);
    initializeRukneShuraSelect2(addRukneShuraPermissionIndex);
    addRukneShuraPermissionIndex++;
});

function addRukneShuraPermissionSet(index) {
 
    let rolesOptions = window.AppRoles ? Object.entries(window.AppRoles)
    .filter(([key, _]) => key === '30' || key === '31')
    .map(([key, val]) => `<option value="${key}">${val}</option>`)
    .join('') : '';

    let selectionsOptions = window.AppSelections ? Object.entries(window.AppSelections).map(([key, selection]) =>
        `<option value="${key}">${selection}</option>`
    ).join('') : '';

    let countriesOptions = window.AppCountries ? window.AppCountries.map(country =>
        `<option value="${country.id}">${country.name}</option>`
    ).join('') : '';

    let permissionHtml = `
        <div class="permission-set rukne-shura-set row g-3 mt-3" data-index="${index}">
            <input type="hidden" name="permissions[${index}][is_rukny_shura]" value="1">
            <!-- MULTIPLE COUNTRIES -->
            <div class="col-md-3">
                <label for="pms_country_id_${index}" class="form-label">Country:</label>
                <select name="permissions[${index}][pms_country_id][]" id="pms_country_id_${index}" 
                        class="form-select select2-icons" multiple required
                        onchange="loadClients(${index})">
                    ${countriesOptions}
                </select>
                <div class="invalid-feedback">Please select at least one country.</div>
            </div>

            <!-- MULTIPLE CLIENTS -->
            <div class="col-md-3">
                <label for="client_id_${index}" class="form-label">Client:</label>
                <select name="permissions[${index}][client_id][]" id="client_id_${index}" 
                        class="form-select select2-icons" multiple required
                       onchange="loadMutipleDeptCnt(${index})">
                </select>
                <div class="invalid-feedback">Please select at least one client.</div>
            </div>

            <!-- SINGLE ROLE -->
            <div class="col-md-3">
                <label class="form-label" for="role_${index}">Role</label>
                <select name="permissions[${index}][role]" id="role_${index}" class="form-select role">
                    <option value="" disabled selected>Select Role</option>
                    ${rolesOptions}
                </select>
                <div class="invalid-feedback">Please select a valid role.</div>
            </div>

            <!-- SELECTION -->
            <div class="col-md-3">
                <label class="form-label" for="role_selection_${index}">Selection:</label>
                <select name="permissions[${index}][role_selection]" id="role_selection_${index}" 
                        class="form-select" onchange="toggleDropdowns(${index})" required>
                    <option value="" disabled selected>Select Role</option>
                    ${selectionsOptions}
                </select>
                <div class="invalid-feedback">Please select a valid role.</div>
            </div>

            <!-- MULTIPLE DEPARTMENTS -->
            <div class="col-md-3" id="department_container_${index}">
                <label for="department_id_${index}" class="form-label">Department:</label>
                <select name="permissions[${index}][department_id][]" id="department_id_${index}" 
                        class="form-select select2-icons" multiple>
                    <option value="" disabled>Select Department</option>
                </select>
                <div class="invalid-feedback">Please select at least one department.</div>
            </div>

            <!-- LEVEL -->
            <div class="row g-3" id="hierarchyRow_${index}">
                <div class="col-md-3" id="level_container_${index}">
                    <label class="form-label" for="level_${index}">Level:</label>
                    <select name="permissions[${index}][level]" id="level_${index}" 
                            class="form-select select2-icons" onchange="loadDependentHierarchies(${index})" required>
                        <option value="" disabled selected>Select Level</option>
                    </select>
                    <div class="invalid-feedback">Please select a valid level.</div>
                </div>
            </div>

            <div class="col-md-3">
                <button type="button" class="btn btn-danger remove-permission" data-index="${index}">Remove</button>
            </div>
        </div>
    `;

    $('#permissionsContainer').prepend(permissionHtml);
    initializeSelect2(index);
}

// OPTIONAL: Initialize select2 for better multiple select
function initializeSelect2(index) {
    $(`#pms_country_id_${index}, #client_id_${index}, #department_id_${index}, #level_${index}, #role_${index}, #role_selection_${index}`).select2({
        placeholder: "Select option"
    });
}
function loadMutipleDeptCnt(index) {
    return new Promise((resolve, reject) => {
        const clientIds = $(`#client_id_${index}`).val(); // array now
        const $deptDropdown = $(`#department_id_${index}`);
        const selectedDeptIds = $deptDropdown.data("selected_ids") || []; // support multiple preselect

        $deptDropdown.empty().append('<option value="" disabled>Select Department</option>')
                     .prop("disabled", true).trigger("change");

        if (!clientIds || clientIds.length === 0) return resolve();

        $.ajax({
            url: window.AppRoutes.multipleClientsDept,
            type: "POST",
            data: { client_ids: clientIds }, // send array
            beforeSend: () => $deptDropdown.prop("disabled", true),
            success: function (response) {
                // $deptDropdown.empty().append('<option value="" disabled selected>Select Department</option>');
                $deptDropdown.empty().append('<option></option>');
                if (response.status === "success" && response.data) {
                    $.each(response.data, (i, dept) => {
                        const isSelected = dept.id == selectedDeptIds ? 'selected' : '';
                        $deptDropdown.append(`<option value="${dept.id}" ${isSelected}>${dept.dept_name}</option>`);
                    });
                    $deptDropdown.prop("disabled", false).trigger("change.select2");
                    resolve();
                } else {
                    showError(response.message || "No departments found!");
                    resolve();
                }
            },
            error: () => {
                showError("Failed to fetch departments! Please try again.");
                reject();
            },
            complete: () => $deptDropdown.prop("disabled", false)
        });
    });
}
