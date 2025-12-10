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

});

