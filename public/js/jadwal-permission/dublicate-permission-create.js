$(document).ready(function () {
    // Initialize Select2 for dropdowns
    const dropdowns = [
        { id: "pms_country_id", placeholder: "Select Country" },
        { id: "client_id", placeholder: "Select Client" },
        { id: "department_id", placeholder: "Select Department" },
        { id: "level", placeholder: "Select Level" }
    ];

    dropdowns.forEach((d) => {
        $(`#${d.id}`).select2({ placeholder: d.placeholder, allowClear: true });
    });

    // Clear errors and red border on change
    $(document).on("change", "select, textarea", function () {
        $(this).removeClass("is-invalid");
        $(this).closest(".col-md-3, .col-md-6").find(".invalid-feedback").text("");
        $(".alert-danger").remove();
    });

    // Form submission
    $("#duplicateForm").on("submit", function (e) {
        e.preventDefault();
        if (validateSaveForm()) this.submit();
    });

    // Trigger loadClients on page load if a country is pre-selected
    const selectedCountryId = $("#pms_country_id").val();
    if (selectedCountryId) {
        loadClients(selectedCountryId);
    }

    // Event listeners
    $("#role_selection").on("change", toggleDropdowns);
    $("#pms_country_id").on("change", function () {
        const countryId = $(this).val();
        if (countryId) {
            loadClients(countryId);
        } else {
            $("#client_id")
                .empty()
                .append('<option value="" disabled selected>Select Client</option>')
                .trigger("change.select2");
        }
    });
    $("#client_id").on("change", function () {
        const clientId = $(this).val();
        if (clientId) {
            loadHierarchyLevels(clientId);
        } else {
            $("#department_id")
                .empty()
                .append('<option value="" disabled selected>Select Department</option>')
                .trigger("change.select2");
            $("#level")
                .empty()
                .append('<option value="" disabled selected>Select Level</option>')
                .trigger("change.select2");
        }
    });
    $("#level").on("change", loadDependentHierarchies);
    $("#jadwal_permission").on("change", toggleReasonField);

    // Initialize form state
    toggleDropdowns();
    toggleReasonField();
});

// Validate Save form
function validateSaveForm() {
    $(".form-select, .form-control").removeClass("is-invalid");
    $(".invalid-feedback").text("");
    $(".alert-danger").remove();
    let isValid = true;

    const fields = [
        { id: "role_selection", message: "Please select a valid role." },
        { id: "pms_country_id", message: "Please select a valid country." },
        { id: "client_id", message: "Please select a valid client." },
        {
            id: "department_id",
            message: "Please select a valid department.",
            skip: $("#role_selection").val() === "Nigran"
        },
        { id: "level", message: "Please select a valid level." },
        { id: "ad_month", message: "Please select a valid month." },
        { id: "ad_year", message: "Please select a valid year." },
        { id: "jadwal_permission", message: "Please select a valid permission." },
        {
            id: "reason",
            message: "Please provide a valid reason.",
            skip: $("#jadwal_permission").val() !== "2"
        }
    ];

    fields.forEach((field) => {
        if (!field.skip && !$(`#${field.id}`).val()) {
            $(`#${field.id}`).addClass("is-invalid");
            $(`#${field.id}`).closest(".col-md-3, .col-md-6").find(".invalid-feedback").text(field.message);
            isValid = false;
        }
    });

    // Validate dynamic hierarchy dropdowns
    $("#hierarchyRow .hierarchy-dropdown select").each(function () {
        const $dropdown = $(this);
        if (!$dropdown.val()) {
            $dropdown.addClass("is-invalid");
            $dropdown.closest(".hierarchy-dropdown").find(".invalid-feedback").text("Please select a valid hierarchy level.");
            isValid = false;
        }
    });

    if (!isValid) {
        $(".card-body").prepend(
            '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
            'Please fill all required fields.' +
            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
            '</div>'
        );
    }

    return isValid;
}

function toggleDropdowns() {
    const role = $("#role_selection").val();
    const $deptContainer = $("#department_container");
    const $deptDropdown = $("#department_id");

    $("#pms_country_id").prop("disabled", true).val("").trigger("change");
    $("#client_id")
        .prop("disabled", true)
        .empty()
        .append('<option value="" disabled selected>Select Client</option>')
        .trigger("change");
    $deptDropdown
        .prop("disabled", true)
        .empty()
        .append('<option value="" disabled selected>Select Department</option>')
        .trigger("change");
    $("#level")
        .prop("disabled", true)
        .empty()
        .append('<option value="" disabled selected>Select Level</option>')
        .trigger("change");
    $("#hierarchyRow").find(".hierarchy-dropdown").remove();

    if (role) {
        $("#pms_country_id").prop("disabled", false);
        if (role === "Nigran") {
            $deptContainer.hide();
            $deptDropdown.prop("disabled", true).val("");
        } else {
            $deptContainer.show();
            $deptDropdown.prop("disabled", true);
        }
        const selectedCountryId = $("#pms_country_id").val();
        if (selectedCountryId) {
            loadClients(selectedCountryId);
        }
    }
}

function toggleReasonField() {
    const permission = $("#jadwal_permission").val();
    const $reasonContainer = $("#reasonContainer");
    if (permission === "2") {
        $reasonContainer.show();
    } else {
        $reasonContainer.hide();
        $("#reason").val("");
    }
}

function loadClients(countryId) {
    const $clientDropdown = $("#client_id");
    const $deptDropdown = $("#department_id");
    const $levelDropdown = $("#level");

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
    $("#hierarchyRow").find(".hierarchy-dropdown").remove();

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
                    $clientDropdown.append(`<option value="${key}">${client}</option>`);
                });
                $clientDropdown.prop("disabled", false).trigger("change.select2");

                // Pre-select the client if it exists
                const selectedClientId = "{{ $permission->client_id }}";
                if (selectedClientId && response.data[selectedClientId]) {
                    $clientDropdown.val(selectedClientId).trigger("change");
                }
            } else {
                $(".card-body").prepend(
                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                    (response.message || "No clients found! Please select a different country.") +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                    '</div>'
                );
            }
        },
        error: () => {
            $(".card-body").prepend(
                '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                'Failed to fetch clients! Please try again.' +
                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                '</div>'
            );
        },
        complete: () => $clientDropdown.prop("disabled", false)
    });
}

function loadHierarchyLevels(clientId) {
    const role = $("#role_selection").val();
    const $deptDropdown = $("#department_id");
    const $deptContainer = $("#department_container");
    const $levelDropdown = $("#level");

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
    $("#hierarchyRow").find(".hierarchy-dropdown").remove();

    if (!clientId) return;

    // Load departments if not Nigran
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
                        $deptDropdown.append(`<option value="${key}">${dept}</option>`);
                    });
                    $deptDropdown.prop("disabled", false).trigger("change.select2");

                    // Pre-select the department if it exists
                    const selectedDepartmentId = "{{ $permission->department_id }}";
                    if (selectedDepartmentId && response.data[selectedDepartmentId]) {
                        $deptDropdown.val(selectedDepartmentId).trigger("change");
                    }
                } else {
                    $(".card-body").prepend(
                        '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                        (response.message || "No departments found! Please select a different client.") +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                        '</div>'
                    );
                }
            },
            error: () => {
                $(".card-body").prepend(
                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                    'Failed to fetch departments! Please try again.' +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                    '</div>'
                );
            },
            complete: () => $deptDropdown.prop("disabled", false)
        });
    } else {
        $deptContainer.hide();
        $deptDropdown.prop("disabled", true).val("");
    }

    // Load hierarchy levels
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
                        $levelDropdown.append(
                            `<option value="${level.id}" data-hl-id="${level.id}" data-hl-name="${level.hl_name}">${level.hl_name}</option>`
                        );
                    }
                });
                $levelDropdown.prop("disabled", false).trigger("change.select2");

                // Pre-select the level if it exists
                const selectedLevelId = "{{ $permission->level }}";
                if (selectedLevelId) {
                    $levelDropdown.val(selectedLevelId).trigger("change");
                }
            } else {
                $(".card-body").prepend(
                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                    (response.message || "No hierarchy levels found!") +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                    '</div>'
                );
            }
        },
        error: () => {
            $(".card-body").prepend(
                '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                'Failed to fetch hierarchy levels! Please try again.' +
                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                '</div>'
            );
        },
        complete: () => $levelDropdown.prop("disabled", false)
    });
}

function loadDependentHierarchies() {
    const selectedOption = $("#level").find("option:selected");
    const hlId = parseInt(selectedOption.data("hl-id"));
    const clientId = $("#client_id").val();
    const countryId = $("#pms_country_id").val();

    // Clear existing hierarchy dropdowns
    $("#hierarchyRow").find(".hierarchy-dropdown").remove();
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
    $("#level option").each(function () {
        const hlId = parseInt($(this).data("hl-id"));
        if (!isNaN(hlId)) {
            levels.push({ id: hlId, name: $(this).data("hl-name") });
        }
    });

    levels.sort((a, b) => {
        const aIndex = hierarchyOrder.findIndex((item) => item.id === a.id);
        const bIndex = hierarchyOrder.findIndex((item) => item.id === b.id);
        return aIndex - bIndex;
    });

    const selectedIndex = levels.findIndex((level) => level.id === hlId);
    if (selectedIndex < 0) return;

    // Pre-loaded hierarchy levels
    const hierarchyLevels = window.permissionData.hierarchyLevels;

    const loadHierarchyDropdown = (hlId, parentHdId, levelName, index, prevDropdownValue = null) => {
        const dropdownId = `hierarchy_dropdown_${index}`;
        const dropdownHtml = `
            <div class="col-md-3 hierarchy-dropdown" data-index="${index}" data-hl-id="${hlId}">
                <label class="form-label" for="${dropdownId}">${levelName}:</label>
                <select name="hierarchy_levels[]" id="${dropdownId}" class="form-select select2-icons hierarchy-level" required>
                    <option value="" disabled selected>Select ${levelName}</option>
                </select>
                <div class="invalid-feedback">Please select a valid ${levelName}.</div>
            </div>
        `;

        $("#hierarchyRow").append(dropdownHtml);
        const $dropdown = $(`#${dropdownId}`);

        // Initialize Select2
        $dropdown.select2({ placeholder: `Select ${levelName}`, allowClear: true }).trigger("change.select2");

        // Load data for the dropdown
        if (index === 0 || prevDropdownValue) {
            $.ajax({
                url: window.AppRoutes.orgHierDetail,
                type: "GET",
                data: { hl_id: hlId, parent_hd_id: parentHdId, clientId, countryId },
                success: function (response) {
                    if (response.success && response.hlDetails) {
                        $dropdown.empty().append(`<option value="" disabled selected>Select ${levelName}</option>`);
                        $.each(response.hlDetails, (key, value) => {
                            $dropdown.append(
                                `<option value="${key}" data-hierarchy-name="${value}">${value}</option>`
                            );
                        });
                        $dropdown.trigger("change.select2");

                        // Pre-select the hierarchy level if it exists
                        if (hierarchyLevels[index]) {
                            $dropdown.val(hierarchyLevels[index]).trigger("change");
                        }
                    } else {
                        $(".card-body").prepend(
                            '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                            (response.message || `No data found for ${levelName}. Please try a different selection.`) +
                            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                            '</div>'
                        );
                    }
                },
                error: () => {
                    $(".card-body").prepend(
                        '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                        `Failed to fetch data for ${levelName}. Please try again.` +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                        '</div>'
                    );
                }
            });
        }

        $dropdown.on("change", function () {
            const selectedValue = $(this).val();
            const currentIndex = parseInt($(this).closest(".hierarchy-dropdown").data("index"));

            if (currentIndex < selectedIndex && selectedValue) {
                const nextDropdown = $(`#hierarchy_dropdown_${currentIndex + 1}`);
                if (nextDropdown.length) {
                    $.ajax({
                        url: window.AppRoutes.orgHierDetail,
                        type: "GET",
                        data: { hl_id: levels[currentIndex + 1].id, parent_hd_id: selectedValue, clientId, countryId },
                        success: function (response) {
                            if (response.success && response.hlDetails) {
                                nextDropdown
                                    .empty()
                                    .append(`<option value="" disabled selected>Select ${levels[currentIndex + 1].name}</option>`);
                                $.each(response.hlDetails, (key, value) => {
                                    nextDropdown.append(
                                        `<option value="${key}" data-hierarchy-name="${value}">${value}</option>`
                                    );
                                });
                                nextDropdown.trigger("change.select2");

                                // Pre-select the next hierarchy level if it exists
                                if (hierarchyLevels[currentIndex + 1]) {
                                    nextDropdown.val(hierarchyLevels[currentIndex + 1]).trigger("change");
                                }
                            } else {
                                nextDropdown
                                    .empty()
                                    .append(`<option value="" disabled selected>Select ${levels[currentIndex + 1].name}</option>`);
                                nextDropdown.trigger("change.select2");
                                $(".card-body").prepend(
                                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                                    (response.message || `No data found for ${levels[currentIndex + 1].name}.`) +
                                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                                    '</div>'
                                );
                            }
                        },
                        error: () => {
                            nextDropdown
                                .empty()
                                .append(`<option value="" disabled selected>Select ${levels[currentIndex + 1].name}</option>`);
                            nextDropdown.trigger("change.select2");
                            $(".card-body").prepend(
                                '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                                `Failed to fetch data for ${levels[currentIndex + 1].name}.` +
                                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                                '</div>'
                            );
                        }
                    });
                }
            }

            for (let i = currentIndex + 2; i <= selectedIndex; i++) {
                const subsequentDropdown = $(`#hierarchy_dropdown_${i}`);
                if (subsequentDropdown.length) {
                    subsequentDropdown
                        .empty()
                        .append(`<option value="" disabled selected>Select ${levels[i].name}</option>`)
                        .trigger("change.select2");
                }
            }
        });
    };

    for (let i = 0; i <= selectedIndex; i++) {
        loadHierarchyDropdown(levels[i].id, null, levels[i].name, i, i > 0 ? $(`#hierarchy_dropdown_${i-1}`).val() : null);
    }
}