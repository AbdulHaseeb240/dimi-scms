$(document).ready(function () {
<<<<<<< HEAD
    // Initialize Select2 and prefill all dropdowns
=======


    // Sab existing permission sets ke liye Select2 initialize karo
>>>>>>> 7e49159 (set user hierarchy and role  hierarchy)
    $('.permission-set').each(function () {
        let index = $(this).data('index');
        initializeSelect2(index);

        // Chain the loading of dependent dropdowns to ensure proper prefilling
        let roleSelection = $(`#role_selection_${index}`).val();
        if (roleSelection) {
            toggleDropdowns(index);
            let countryId = $(`#pms_country_id_${index}`).val();
            if (countryId) {
                loadClients(index).then(() => {
                    let clientId = $(`#client_id_${index}`).data('selected_id');
                    if (clientId) {
                        $(`#client_id_${index}`).val(clientId).trigger('change.select2');
                        loadHierarchyLevels(index).then(() => {
                            let levelId = $(`#level_${index}`).data('selected_id');
                            if (levelId) {
                                $(`#level_${index}`).val(levelId).trigger('change.select2');
                                loadPrefilledHierarchy(index);
                            }
                        });
                    }
                });
            }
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
        let id = button.data('id'); // HTML index
        let role_id = button.data('role_id'); // HTML index

        if (confirm('Are you sure you want to delete this permission?')) {
            $.ajax({
                url: window.AppRoutes.users_remove_permissions, // Replace with actual API URL
                method: 'POST',              // or 'DELETE' based on backend
                data: { id: id ,role_id:role_id },
                success: function (response) {
                    alert('Deleted successfully!');
                    $(`.permission-set[data-index="${index}"]`).remove();
                },
                error: function (xhr) {
                    alert('Something went wrong while deleting.');
                }
            });
        }
    });

<<<<<<< HEAD
    // Clear error on dropdown or textarea change
=======

    // Dropdown ya textarea change hone par error clear karo
>>>>>>> 7e49159 (set user hierarchy and role  hierarchy)
    $(document).on("change", "select, textarea", function () {
        let $element = $(this);
        if ($element.val()) {
            $element.removeClass("is-invalid");
            $element.closest(".col-md-3, .col-md-6").find(".invalid-feedback").text("");
        }
        $('#validationError').addClass("d-none");
    });

    // Form submit handler
    $("#userEditForm").on("submit", function (e) {
        e.preventDefault();
        if (validateSaveForm()) this.submit();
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

// Add new permission set
function addPermissionSet(index) {
<<<<<<< HEAD
=======
    // Roles, selections, aur countries ko window variables se lo
>>>>>>> 7e49159 (set user hierarchy and role  hierarchy)
    let rolesOptions = window.AppRoles ? Object.entries(window.AppRoles).map(([key, val]) =>
        `<option value="${key}">${val}</option>`
    ).join('') : '';

    let selectionsOptions = window.AppSelections ? window.AppSelections.map(selection =>
        `<option value="${selection}">${selection}</option>`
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
                <div class="valid-feedback">Looks good!</div>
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
    $('#permissionsContainer').append(permissionHtml);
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
<<<<<<< HEAD

    $(`#hierarchyRow_${index}`).find(".hierarchy-dropdown").remove();

    $pms_country_id.prop("disabled", true);
=======
    let $clientDropdown = $(`#client_id_${index}`);
    let $levelDropdown = $(`#level_${index}`);

    // Clear & disable all dropdowns
    $clientDropdown.prop("disabled", true).empty().append('<option value="" disabled selected>Select Client</option>').trigger("change.select2");
    $deptDropdown.prop("disabled", true).empty().append('<option value="" disabled selected>Select Department</option>').trigger("change.select2");
    $levelDropdown.prop("disabled", true).empty().append('<option value="" disabled selected>Select Level</option>').trigger("change.select2");
    $(`#hierarchyRow_${index}`).find(".hierarchy-dropdown").remove();

    // DO NOT clear pms_country_id value here
    $pms_country_id.prop("disabled", true); // just disable it
>>>>>>> 7e49159 (set user hierarchy and role  hierarchy)

    if (role) {
        $pms_country_id.prop("disabled", false);

<<<<<<< HEAD
=======
        // ✅ Restore selected value from data-selected attribute
        const selectedCountry = $pms_country_id.data("selected");
        if (selectedCountry) {
            $pms_country_id.val(selectedCountry).trigger("change.select2");
        }

>>>>>>> 7e49159 (set user hierarchy and role  hierarchy)
        if (role === "Nigran") {
            $deptContainer.hide();
            $deptDropdown.prop("disabled", true).val("");
        } else {
            $deptContainer.show();
        }
    }
}

<<<<<<< HEAD
// Load clients (returns a promise for chaining)
function loadClients(index) {
    return new Promise((resolve, reject) => {
        let countryId = $(`#pms_country_id_${index}`).val();
        let selectedClientId = $(`#client_id_${index}`).data('selected_id');
        let $clientDropdown = $(`#client_id_${index}`);
        let $deptDropdown = $(`#department_id_${index}`);
        let $levelDropdown = $(`#level_${index}`);

        $clientDropdown
            .empty()
            .append('<option value="" disabled selected>Select Client</option>')
            .prop("disabled", true)
            .trigger("change");
        $deptDropdown
            .empty()
            .append('<option value="" disabled selected>Select Department</option>')
            .prop("disabled", true)
            .trigger("change");
        $levelDropdown
            .empty()
            .append('<option value="" disabled selected>Select Level</option>')
            .prop("disabled", true)
            .trigger("change");
        $(`#hierarchyRow_${index}`).find(".hierarchy-dropdown").remove();

        if (!countryId) {
            resolve();
            return;
        }

        $.ajax({
            url: window.AppRoutes.clients,
            type: "GET",
            data: { countryId },
            beforeSend: () => $clientDropdown.prop("disabled", true),
            success: function (response) {
                $clientDropdown.empty().append('<option value="" disabled selected>Select Client</option>');
                if (response.success && response.data) {
                    $.each(response.data, (key, client) => {
                        const isSelected = key == selectedClientId ? 'selected' : '';
                        $clientDropdown.append(`<option value="${key}" ${isSelected}>${client}</option>`);
                    });
                    $clientDropdown.prop("disabled", false).trigger("change.select2");
                    resolve();
                } else {
                    $("#validationErrorMessage").text("No clients found! Please select a different country.");
                    $("#validationError").removeClass("d-none");
                    resolve();
                }
            },
            error: () => {
                $("#validationErrorMessage").text("Failed to fetch clients! Please try again.");
                $("#validationError").removeClass("d-none");
                reject();
            },
            complete: () => $clientDropdown.prop("disabled", false),
        });

=======

// Clients load karne ka function
function loadClients(index) {
    let countryId = $(`#pms_country_id_${index}`).val();
    let selectedClientId = $(`#client_id_${index}`).data('selected_id');
    let $clientDropdown = $(`#client_id_${index}`);
    let $deptDropdown = $(`#department_id_${index}`);
    let $levelDropdown = $(`#level_${index}`);

    $clientDropdown
        .empty()
        .append('<option value="" disabled selected>Select Client</option>')
        .prop("disabled", true)
        .trigger("change");
    $deptDropdown
        .empty()
        .append('<option value="" disabled selected>Select Department</option>')
        .prop("disabled", true)
        .trigger("change");
    $levelDropdown
        .empty()
        .append('<option value="" disabled selected>Select Level</option>')
        .prop("disabled", true)
        .trigger("change");
    $(`#hierarchyRow_${index}`).find(".hierarchy-dropdown").remove();

    if (!countryId) return;

    $.ajax({
        url: window.AppRoutes.clients,
        type: "GET",
        data: { countryId },
        beforeSend: () => $clientDropdown.prop("disabled", true),
        success: function (response) {
            $clientDropdown.empty().append('<option value="" disabled selected>Select Client</option>');
            if (response.success && response.data) {
                $.each(response.data, (key, client) => {
                    const isSelected = key == selectedClientId ? 'selected' : '';
                    $clientDropdown.append(`<option value="${key}" ${isSelected}>${client}</option>`);
                });
                $clientDropdown.prop("disabled", false).trigger("change.select2");
            } else {
                $("#validationErrorMessage").text("No clients found! Please select a different country.");
                $("#validationError").removeClass("d-none");
            }

        },
        error: () => {
            $("#validationErrorMessage").text("Failed to fetch clients! Please try again.");
            $("#validationError").removeClass("d-none");
        },
        complete: () => $clientDropdown.prop("disabled", false),
>>>>>>> 7e49159 (set user hierarchy and role  hierarchy)
    });
}

// Load hierarchy levels (returns a promise for chaining)
function loadHierarchyLevels(index) {
<<<<<<< HEAD
=======
    let clientId = $(`#client_id_${index}`).val();
    let role = $(`#role_selection_${index}`).val();
    let selectedDeptId = $(`#department_id_${index}`).data('selected_id');

    let $deptDropdown = $(`#department_id_${index}`);
    let $deptContainer = $(`#department_container_${index}`);
    let selectedLevelId = $(`#level_${index}`).data('selected_id');

    let $levelDropdown = $(`#level_${index}`);

    $deptDropdown
        .empty()
        .append('<option value="" disabled selected>Select Department</option>')
        .prop("disabled", true)
        .trigger("change");
    $levelDropdown
        .empty()
        .append('<option value="" disabled selected>Select Level</option>')
        .prop("disabled", true)
        .trigger("change");


    $(`#hierarchyRow_${index}`).find(".hierarchy-dropdown").remove();
>>>>>>> 7e49159 (set user hierarchy and role  hierarchy)

    return new Promise((resolve, reject) => {
        let clientId = $(`#client_id_${index}`).val();
        let role = $(`#role_selection_${index}`).val();
        let selectedDeptId = $(`#department_id_${index}`).data('selected_id');
        let $deptDropdown = $(`#department_id_${index}`);
        let $deptContainer = $(`#department_container_${index}`);
        let selectedLevelId = $(`#level_${index}`).data('selected_id');
        let $levelDropdown = $(`#level_${index}`);

        let $roleDropdown = $(`#role_${index}`);
        let selectedRoleId = $(`#role_${index}`).data('selected_id');


        $roleDropdown
            .empty()
            .append('<option value="" disabled selected>Select Role</option>')
            .prop("disabled", true)
            .trigger("change");
        $deptDropdown
            .empty()
            .append('<option value="" disabled selected>Select Department</option>')
            .prop("disabled", true)
            .trigger("change");
        $levelDropdown
            .empty()
            .append('<option value="" disabled selected>Select Level</option>')
            .prop("disabled", true)
            .trigger("change");

        $(`#hierarchyRow_${index}`).find(".hierarchy-dropdown").remove();

        if (!clientId) {
            resolve();
            return;
        }

        if (role !== "Nigran") {
            $.ajax({
                url: window.AppRoutes.clientDepartments,
                type: "GET",
                data: { clientId },
                beforeSend: () => $deptDropdown.prop("disabled", true),
                success: function (response) {
                    $deptDropdown.empty().append('<option value="" disabled selected>Select Department</option>');
                    if (response.success && response.data) {
                        $.each(response.data, (key, dept) => {
                            const isSelected = key == selectedDeptId ? 'selected' : '';
                            $deptDropdown.append(`<option value="${key}" ${isSelected}>${dept}</option>`);
                        });
                        $deptDropdown.prop("disabled", false).trigger("change.select2");
                    } else {
                        $("#validationErrorMessage").text("No departments found! Please select a different client.");
                        $("#validationError").removeClass("d-none");
                    }
                    $.ajax({
                        url: window.AppRoutes.clients_roles,
                        type: "POST",
                        data: { clientId },
                        success: function (response) {
                            $roleDropdown.empty();
                            $.each(response.data, (key, role) => {
                                const isSelected = role.id == selectedRoleId ? 'selected' : '';
                                $roleDropdown.append(`<option value="${role.id}" ${isSelected}>${role.name}</option>`);
                            });
                            $roleDropdown.prop("disabled", false).trigger("change.select2");
                        }
                    });
                },
                error: () => {
                    $("#validationErrorMessage").text("Failed to fetch departments! Please try again.");
                    $("#validationError").removeClass("d-none");
                    reject();
                },
                complete: () => $deptDropdown.prop("disabled", false),
            });
        } else {
            $deptContainer.hide();
            $deptDropdown.prop("disabled", true).val("");
        }

        $.ajax({
            url: window.AppRoutes.hierarchyLevels,
            type: "GET",
            data: { clientId },
            beforeSend: () => $levelDropdown.prop("disabled", true),
            success: function (response) {
<<<<<<< HEAD
                $levelDropdown.empty().append('<option value="" disabled selected>Select Level</option>');
                if (response.success && response.data?.length > 0) {
                    $.each(response.data, (key, level) => {
                        if (level.id !== 48) {
                            const isSelected = level.id == selectedLevelId ? 'selected' : '';
                            $levelDropdown.append(
                                `<option value="${level.id}" data-hl-id="${level.id}" data-hl-name="${level.hl_name}" ${isSelected}>${level.hl_name}</option>`
                            );
                        }
=======
                $deptDropdown.empty().append('<option value="" disabled selected>Select Department</option>');
                if (response.success && response.data) {
                    $.each(response.data, (key, dept) => {
                        const isSelected = key == selectedDeptId ? 'selected' : '';
                        $deptDropdown.append(`<option value="${key}" ${isSelected}>${dept}</option>`);

>>>>>>> 7e49159 (set user hierarchy and role  hierarchy)
                    });
                    $levelDropdown.prop("disabled", false).trigger("change.select2");
                    resolve();
                } else {
                    $("#validationErrorMessage").text(response.message || "No hierarchy levels found!");
                    $("#validationError").removeClass("d-none");
                    resolve();
                }
            },
            error: () => {
                $("#validationErrorMessage").text("Failed to fetch hierarchy levels! Please try again.");
                $("#validationError").removeClass("d-none");
                reject();
            },
            complete: () => $levelDropdown.prop("disabled", false),
        });
<<<<<<< HEAD
=======
    } else {
        $deptContainer.hide();
        $deptDropdown.prop("disabled", true).val("");
    }

    $.ajax({
        url: window.AppRoutes.hierarchyLevels,
        type: "GET",
        data: { clientId },
        beforeSend: () => $levelDropdown.prop("disabled", true),
        success: function (response) {
            $levelDropdown.empty().append('<option value="" disabled selected>Select Level</option>');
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
            } else {
                $("#validationErrorMessage").text(response.message || "No hierarchy levels found!");
                $("#validationError").removeClass("d-none");
            }
        },
        error: () => {
            $("#validationErrorMessage").text("Failed to fetch hierarchy levels! Please try again.");
            $("#validationError").removeClass("d-none");
        },
        complete: () => $levelDropdown.prop("disabled", false),
>>>>>>> 7e49159 (set user hierarchy and role  hierarchy)
    });
}

// Load dependent hierarchies
function loadDependentHierarchies(index) {
    let Selectedhierarchy = window.Selectedhierarchy;
    console.log(Selectedhierarchy);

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
                <select  name="permissions[${index}][hierarchy_levels][]" id="${dropdownId}" class="form-select select2-icons hierarchy-level">
                    <option value="" disabled selected>Select ${levelName}</option>
                </select>
                <div class="invalid-feedback"></div>
            </div>
        `;

        $(`#hierarchyRow_${index}`).append(dropdownHtml);
        let $dropdown = $(`#${dropdownId}`);

        $dropdown.select2({
            placeholder: `Select ${levelName}`,
            allowClear: true
        }).trigger('change.select2');

        $dropdown.on('select2:select', function () {
            setTimeout(() => {
                $(this).select2('close');
            }, 0);
        });

<<<<<<< HEAD
=======
        if (dropdownIndex === 0 || prevDropdownValue) {
            $.ajax({
                url: window.AppRoutes.orgHierarchyDetail,
                type: 'GET',
                data: { hl_id: hlId, parent_hd_id: parentHdId, clientId, countryId },
                success: function (response) {
                    console.log('response', response);

                    if (response.success && response.hlDetails) {
                        $dropdown.empty().append(`<option value="" disabled ${!prevDropdownValue ? 'selected' : ''}>Select ${levelName}</option>`);

                        let isValueSelected = false;

                        $.each(response.hlDetails, (key, value) => {
                            let selectedAttr = '';
                            $dropdown.append(
                                `<option value="${key}" data-hierarchy-name="${value}" ${selectedAttr}>${value}</option>`
                            );
                        });

                        // Agar koi value set nahi hui to pehla option select karo
                        if (!isValueSelected) {
                            let firstOption = Object.keys(response.hlDetails)[0];
                            $dropdown.val(firstOption);
                        }

                        $dropdown.trigger('change');
                    }


                    // alert("ASD")
                },
                error: () => {
                    $('#validationErrorMessage').text(`Failed to fetch data for ${levelName}. Please try again.`);
                    $('#validationError').removeClass('d-none');
                }
            });
        }


>>>>>>> 7e49159 (set user hierarchy and role  hierarchy)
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
    console.log(selectedIndex)
    for (let i = 0; i <= selectedIndex; i++) {
        let parentValue = i > 0 ? $(`#hierarchy_dropdown_${index}_${i - 1}`).val() : null;
        loadHierarchyDropdown(levels[i].id, null, levels[i].name, i, parentValue);
    }
}
<<<<<<< HEAD

// Prefill hierarchy dropdowns from JSON
function loadPrefilledHierarchy(index) {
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

        hierarchyDetails.forEach((detail, idx) => {
            if (idx <= selectedIndex) {
                let hlId = detail.org_hier_level_id;
                let parentHdId = idx > 0 ? hierarchyDetails[idx - 1].org_hier_id : null;
                let levelName = levels[idx].name;
                let dropdownId = `hierarchy_dropdown_${index}_${idx}`;

                // Only append if the dropdown doesn't already exist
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

                $dropdown.select2({
                    placeholder: `Select ${levelName}`,
                    allowClear: true
                }).trigger('change.select2');

                $.ajax({
                    url: window.AppRoutes.orgHierarchyDetail,
                    type: 'GET',
                    data: { hl_id: hlId, parent_hd_id: parentHdId, clientId: $(`#client_id_${index}`).val(), countryId: $(`#pms_country_id_${index}`).val() },
                    success: function (response) {
                        if (response.success && response.hlDetails) {
                            $dropdown.empty().append(`<option value="" disabled selected>Select ${levelName}</option>`);
                            $.each(response.hlDetails, (key, value) => {
                                let isSelected = key == detail.org_hier_id ? 'selected' : '';
                                $dropdown.append(
                                    `<option value="${key}" data-hierarchy-name="${value}" ${isSelected}>${value}</option>`
                                );
                            });
                            $dropdown.trigger('change.select2');
                            // Trigger change to load dependent dropdowns if needed
                            if (idx < selectedIndex && detail.org_hier_id) {
                                $dropdown.trigger('change');
                            }
                        }
                    },
                    error: () => {
                        $('#validationErrorMessage').text(`Failed to fetch data for ${levelName}. Please try again.`);
                        $('#validationError').removeClass('d-none');
                    }
                });
            }
        });
    } catch (e) {
        console.error('Error prefilling hierarchy details:', e);
    }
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
=======
>>>>>>> 7e49159 (set user hierarchy and role  hierarchy)
