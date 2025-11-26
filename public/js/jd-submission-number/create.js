$(document).ready(function () {
    // ───── Select2 Init ───────────────────────────
    $("#pms_country_id, #client_id, #department_id, #level, #role_selection").select2({
        placeholder: "Select an option",
    });

    // ───── Form State ─────────────────────────────
    function initializeFormState() {
        $("#countryField, #clientField, #levelField, #roleField").show();

        $("#pms_country_id, #client_id, #level, #role_selection").prop("required", true);

        toggleDepartmentByRole();
        toggleTargetField();
    }

    // ───── Department logic by Role ───────────────
    function toggleDepartmentByRole() {
        const role = $("#role_selection").val();
        const $dept = $("#department_id");

        if (role === "Shuba Zimadar") {
            $("#departField").show();
            $dept.prop("required", true);
        } else {
            $("#departField").hide();
            $dept.prop("disabled", true).prop("required", false).val("");
        }
    }

    // ───── Target field logic ─────────────────────
    function toggleTargetField() {
        const replyOption = $("#replyOption").val();
        if (replyOption === "3") {
            $("#targetField").hide();
            $("#validationCustom09").prop("required", false).val("");
        } else {
            $("#targetField").show();
            $("#validationCustom09").prop("required", true);
        }
    }

    // ───── Dynamic Point Settings ─────────────────
    
    let fieldIndex = $('.dynamic-field-set').length || 1;

    $('.add-point-setting').on('click', function () {
        addNewFieldSet(fieldIndex);
        fieldIndex++;
    });

    $(document).on('click', '.remove-point-setting', function () {
        $(this).closest('.dynamic-field-set').remove();
    });

    function addNewFieldSet(index) {
        var newFieldSet = `
            <div class="dynamic-field-set row g-3" data-index="${index}">
              <div class="col-md-3">
                    <input class="form-control" id="day_from${index}" name="point_settings[${index}][day_from]" required type="number" placeholder="Day From">
                    <div class="invalid-feedback">Please provide a valid Day From.</div>
                </div>
                <div class="col-md-3">
                    <input class="form-control" id="day_to${index}" name="point_settings[${index}][day_to]" required type="number" placeholder="Day To">
                    <div class="invalid-feedback">Please provide a valid Day To.</div>
                </div>
                <div class="col-md-3">
                    <input class="form-control" id="number_obtain${index}" name="point_settings[${index}][number_obtain]" required type="number" placeholder="Number Obtained">
                    <div class="invalid-feedback">Please provide a valid number obtained.</div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="status${index}" name="point_settings[${index}][status]" required>
                        <option disabled selected value="">select the option</option>
                        ${Object.entries(window.taskData.pointSettingStatusOptions).map(([value, label]) => `<option value="${value}">${label}</option>`).join('')}
                    </select>
                    <div class="invalid-feedback">Please select a valid status.</div>
                    <div class="dynamic-field-actions">
                        <i class="fa fa-trash text-danger remove-point-setting" style="cursor: pointer;"></i>
                    </div>
                </div>
            </div>`;
        $('#pointSettingFields').append(newFieldSet);
    }
    
    // ───── Form Validation ────────────────────────
    $(".app-form").on("submit", function (e) {
        if (!this.checkValidity()) e.preventDefault();
        $(this).addClass("was-validated");
    });

    // ───── Events ────────────────────────────────
    $("#role_selection").on("change", toggleDepartmentByRole);
    $("#replyOption").on("change", toggleTargetField);

    $("#pms_country_id").on("change", loadClients);
    $("#client_id").on("change", loadHierarchyLevels);
    $("#level").on("change", loadDependentHierarchies);

    initializeFormState();
});

// ───── AJAX HELPERS ─────────────────────────────
function loadClients() {
    const countryId = $("#pms_country_id").val();
    const $client = $("#client_id");
    $client
        .html('<option value="">Select Client</option>')
        .prop("disabled", true)
        .trigger("change");
    if (!countryId) return;

    $.get(window.AppRoutes.clients, { countryId }, function (res) {
        if (res.success)
            $.each(res.data, (id, name) =>
                $client.append(`<option value="${id}">${name}</option>`)
            );
        $client.prop("disabled", false).trigger("change");
    });
}

function loadHierarchyLevels() {
    const clientId = $("#client_id").val();
    const $dept = $("#department_id");
    const $level = $("#level");

    $dept
        .html('<option value="">Select Department</option>')
        .prop("disabled", true)
        .trigger("change");
    $level
        .html('<option value="">Select Level</option>')
        .prop("disabled", true)
        .trigger("change");
    if (!clientId) return;

    $.get(window.AppRoutes.clientDepartments, { clientId }, function (res) {
        if (res.success)
            $.each(res.data, (id, name) =>
                $dept.append(`<option value="${id}">${name}</option>`)
            );
        $dept.prop("disabled", false).trigger("change");
    });

    $.get(window.AppRoutes.hierarchyLevels, { clientId }, function (res) {
        if (res.success)
            $.each(res.data, (i, level) =>
                $level.append(
                    `<option value="${level.id}" data-hl-id="${level.id}">${level.hl_name}</option>`
                )
            );
        $level.prop("disabled", false).trigger("change");
    });
}

function loadDependentHierarchies() {
    const hlId = $("#level option:selected").data("hl-id");
    if (!hlId) return;
    $("#hierarchyRow").find(".hierarchy-dropdown").remove();
}

const today = new Date();
let nextMonth = today.getMonth() + 2; // JS month 0-based, so +1, then +1 for next
let nextYear = today.getFullYear();
if (nextMonth > 12) {
    nextMonth = 1;
}
$("#month").val(nextMonth).trigger("change");
