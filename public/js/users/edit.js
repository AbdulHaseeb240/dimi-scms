$(document).ready(function () {


    // Sab existing permission sets ke liye Select2 initialize karo
    $('.permission-set').each(function () {
        let index = $(this).data('index');
        initializeSelect2(index);
    });

    // Add Permission button ka handler
    let permissionIndex = $('.permission-set').length;
    $('#addPermission').on('click', function () {
        addPermissionSet(permissionIndex);
        permissionIndex++;
    });

    // Remove Permission button ka handler
    $(document).on('click', '.remove-permission', function () {
        let index = $(this).data('index');
        $(`.permission-set[data-index="${index}"]`).remove();
    });


    // Dropdown ya textarea change hone par error clear karo
    $(document).on("change", "select, textarea", function () {
        let $element = $(this);
        if ($element.val()) {
            $element.removeClass("is-invalid");
            $element.closest(".col-md-3, .col-md-6").find(".invalid-feedback").text("");
        }
        $('#validationError').addClass("d-none");
    });

    // Form submit hone ka handler
    $("#userEditForm").on("submit", function (e) {
        e.preventDefault();
        if (validateSaveForm()) this.submit();
    });
});

// Select2 initialize karne ka function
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

    // Shuru mein dropdowns disable karo
    $(`#pms_country_id_${index}, #client_id_${index}, #department_id_${index}, #level_${index}`).prop("disabled", true);

    // Agar existing data hai to dropdowns populate karo
    let countryId = $(`#pms_country_id_${index}`).val();
    let clientId = $(`#client_id_${index}`).val();
    let roleSelection = $(`#role_selection_${index}`).val();
    if (roleSelection) toggleDropdowns(index);
    if (countryId) loadClients(index);
    if (clientId) loadHierarchyLevels(index);
}

// Naya permission set add karne ka function
function addPermissionSet(index) {
    // Roles, selections, aur countries ko window variables se lo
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
            <div class="col-md-3">
                <label class="form-label" for="role_${index}">Role</label>
                <select name="permissions[${index}][role]" id="role_${index}" class="form-select role">
                    <option value="" disabled selected>Select Role</option>
                    ${rolesOptions}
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

// Form validation ka function
function validateSaveForm() {
    $(".form-select, .form-control").removeClass("is-invalid");
    $(".invalid-feedback").text("");
    $("#validationError").addClass("d-none");
    let isValid = true;

    // Account title check karo
    if (!$("#account_title").val()) {
        $("#account_title").addClass("is-invalid");
        $("#account_title").closest(".col-md-4").find(".invalid-feedback").text("Please Enter a Title.");
        isValid = false;
    }

    // Har permission set ke fields check karo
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

        // Dynamic hierarchy dropdowns check karo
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

// Dropdowns ko enable/disable karne ka function
function toggleDropdowns(index) {
    let role = $(`#role_selection_${index}`).val();
    let $deptContainer = $(`#department_container_${index}`);
    let $deptDropdown = $(`#department_id_${index}`);
    let $pms_country_id = $(`#pms_country_id_${index}`);
    let $clientDropdown = $(`#client_id_${index}`);
    let $levelDropdown = $(`#level_${index}`);

    // Clear & disable all dropdowns
    $clientDropdown.prop("disabled", true).empty().append('<option value="" disabled selected>Select Client</option>').trigger("change.select2");
    $deptDropdown.prop("disabled", true).empty().append('<option value="" disabled selected>Select Department</option>').trigger("change.select2");
    $levelDropdown.prop("disabled", true).empty().append('<option value="" disabled selected>Select Level</option>').trigger("change.select2");
    $(`#hierarchyRow_${index}`).find(".hierarchy-dropdown").remove();

    // DO NOT clear pms_country_id value here
    $pms_country_id.prop("disabled", true); // just disable it

    if (role) {
        $pms_country_id.prop("disabled", false);

        // ✅ Restore selected value from data-selected attribute
        const selectedCountry = $pms_country_id.data("selected");
        if (selectedCountry) {
            $pms_country_id.val(selectedCountry).trigger("change.select2");
        }

        if (role === "Nigran") {
            $deptContainer.hide();
            $deptDropdown.prop("disabled", true).val("");
        } else {
            $deptContainer.show();
            $deptDropdown.prop("disabled", true);
        }
    }
}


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
    });
}

// Hierarchy levels load karne ka function
function loadHierarchyLevels(index) {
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

    if (!clientId) return;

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
            },
            error: () => {
                $("#validationErrorMessage").text("Failed to fetch departments! Please try again.");
                $("#validationError").removeClass("d-none");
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
    });
}

// Dynamic hierarchy dropdowns load karne ka function
function loadDependentHierarchies(index) {
    let Selectedhierarchy = window.Selectedhierarchy;
    console.log(Selectedhierarchy);

    let selectedOption = $(`#level_${index}`).find('option:selected');
    let hlId = parseInt(selectedOption.data('hl-id'));
    let clientId = $(`#client_id_${index}`).val();
    let countryId = $(`#pms_country_id_${index}`).val();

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


        $dropdown.on('change', function () {
            let selectedValue = $(this).val();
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
    };
    console.log(selectedIndex)
    for (let i = 0; i <= selectedIndex; i++) {
        let parentValue = i > 0 ? $(`#hierarchy_dropdown_${index}_${i - 1}`).val() : null;
        loadHierarchyDropdown(levels[i].id, null, levels[i].name, i, parentValue);
    }
}
