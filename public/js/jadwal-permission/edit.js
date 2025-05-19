$(document).ready(function () {
    // Clear errors and red border on change
    $(document).on("change", "select, textarea", function () {
        $(this).removeClass("is-invalid");
        $(this).closest(".col-md-3, .col-md-6").find(".invalid-feedback").text("");
        $('#validationError').addClass("d-none");
    });

    // Form submission
    $("#editForm").on("submit", function (e) {
        e.preventDefault();
        if (validateSaveForm()) this.submit();
    });
});

// Validate Save form
function validateSaveForm() {
    $(".form-select, .form-control").removeClass("is-invalid");
    $(".invalid-feedback").text("");
    $("#validationError").addClass("d-none");
    let isValid = true;

    const fields = [
        { id: "jadwal_permission", message: "Please select a valid permission." },
        {
            id: "reason",
            message: "Please provide a valid reason.",
            skip: $("#jadwal_permission").val() !== "2",
        },
    ];

    fields.forEach((field) => {
        if (!field.skip && !$(`#${field.id}`).val()) {
            $(`#${field.id}`).addClass("is-invalid");
            $(`#${field.id}`).closest(".col-md-3, .col-md-6").find(".invalid-feedback").text(field.message);
            isValid = false;
        }
    });

    return isValid;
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