$(document).ready(function () {
    const currentYear = new Date().getFullYear();
    const startYear = currentYear - 4;
    const years = [];

    for (let y = startYear; y <= currentYear; y++) {
        years.push(y);
    }

    const yearDropdown = $("#year");
    yearDropdown
        .empty()
        .append('<option value="" disabled>Select Year</option>');
    years.forEach((year) => {
        yearDropdown.append(`<option value="${year}">${year}</option>`);
    });

    yearDropdown
        .val(currentYear)
        .prop("disabled", false)
        .trigger("change.select2");

    function populateMonths(selectedYear) {
        const monthDropdown = $("#month");
        const currentMonth = new Date().getMonth() + 1;

        monthDropdown
            .empty()
            .append('<option value="" disabled>Select Month</option>');

        for (let index = 0; index < monthNames.length; index++) {
            const monthValue = index + 1;
            monthDropdown.append(
                `<option value="${monthValue}">${monthNames[index]}</option>`
            );
        }

        monthDropdown
            .val(currentMonth)
            .prop("disabled", false)
            .trigger("change.select2");
    }

    populateMonths(yearDropdown.val());

    yearDropdown.on("change", function () {
        const selectedYear = $(this).val();
        populateMonths(selectedYear);
    });

    $("select").on("change", function () {
        $(`#${this.id}_error`).text("");
        $("#validationError").addClass("d-none");
    });
});

function clearSearchResults() {
    $("#searchResults").empty();
    $("#validationError").addClass("d-none");
}

// Validate Search form
function validateSearchForm() {
    $(".error-message").text("");
    $("#validationError").addClass("d-none");
    let isValid = true;

    const fields = [
        {
            id: "role_selection",
            message: "This field is required",
        },
        {
            id: "pms_country_id",
            message: "This field is required",
        },
        {
            id: "client_id",
            message: "This field is required",
        },
        {
            id: "department_id",
            message: "This field is required",
            skip: $("#role_selection").val() === "Nigran",
        },
        {
            id: "level",
            message: "This field is required",
        },
    ];

    fields.forEach((field) => {
        const fieldValue = $(`#${field.id}`).val();
        if (
            !field.skip &&
            (fieldValue === null ||
                fieldValue === "" ||
                fieldValue === undefined)
        ) {
            $(`#${field.id}_error`).text(field.message);
            isValid = false;
        }
    });

    return isValid;
}
function postToNewTab(url) {
    let csrf = $('meta[name="csrf-token"]').attr('content');

    // collect hierarchy levels dynamically
    let hierarchyLevels = [];
    let displayHierarchyLevels = [];
    $('select[name="hierarchy_levels[]"]').each(function() {
        let val = $(this).val();
        let label = $(this).find("option:selected").text();  
        let fieldLabel = $(this).prev('label').text().replace(/:$/, '').trim();
        if (val) hierarchyLevels.push(val);
        if (label) {
            displayHierarchyLevels.push({
                herLevel: fieldLabel,
                herLevelName: label,           
            });
        }
    });
    let data = {
        _token: csrf,
        year: $('#year').val(),
        month: $('#month').val(),
        monthName : $('#month option:selected').text(),
        pms_country_id: $('#pms_country_id').val(),
        client_id: $('#client_id').val(),
        clientName: $('#client_id option:selected').text(),
        level: $('#level').val(),
        levelName: $('#level option:selected').text(),
        role_selection: $('#role_selection').val() ?? 'Shuba Zimadar', //for rukne shura need Shuba Zimadar
        department_id: $('#department_id').val(),
        departmentName: $('#department_id').val() ? $('#department_id option:selected').text() : '',
        hierarchy_levels: hierarchyLevels,
        displayHierarchyLevels:JSON.stringify(displayHierarchyLevels),
    };

    let form = $('<form>', {
        action: url,
        method: 'POST',
        target: '_blank'
    });

    $.each(data, function (key, value) {
        if (Array.isArray(value)) {
            value.forEach(v => {
                form.append($('<input>', {
                    type: 'hidden',
                    name: key + '[]',
                    value: v
                }));
            });
        } else {
            form.append($('<input>', {
                type: 'hidden',
                name: key,
                value: value
            }));
        }
    });

    $('body').append(form);
    form.submit();
    form.remove();
}
// REPORT BUTTON
$('#openReport').on('click', function () {
    postToNewTab(window.routes.report);
});
// EXCEL BUTTON
$('#downloadExcel').on('click', function () {
    postToNewTab(window.routes.excel);
});
// PDF BUTTON
$('#downloadPdf').on('click', function () {
    postToNewTab(window.routes.pdf);
});
// ---------- PDF BUTTON ----------
$('#downloadPdf').on('click', function () {
    postToNewTab(window.routes.pdf, {
        year: $('#year').val(),
        month: $('#month').val()
    });
});




