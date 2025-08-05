$(document).ready(function() {
    // Cache elements and data
    const $year = $('#ad_year');
    const $month = $('#ad_month');
    const currentYear = parseInt($year.data('current-year'));
    const currentMonth = parseInt($year.data('current-month'));

    const months = $month.find('option[value!=""]').map((_, opt) => ({
        value: opt.value,
        text: opt.text,
        selected: opt.selected
    })).get();

    function updateMonths() {
        const selectedYear = parseInt($year.val());
        $month.html('<option value="" disabled selected>Select Month</option>');
        
        const availableMonths = selectedYear === currentYear
            ? months.filter(m => parseInt(m.value) >= currentMonth)
            : months;

        availableMonths.forEach(m => {
            const $option = $('<option>', { value: m.value, text: m.text });
            if (selectedYear === currentYear && m.value == currentMonth || m.selected && parseInt(m.value) >= currentMonth) {
                $option.prop('selected', true);
            }
            $month.append($option);
        });

        if (selectedYear !== currentYear && !$month.find('option[selected][value!=""]').length) {
            $month.val('');
        }
    }

    // Initialize and bind change event
    updateMonths();
    $year.on('change', updateMonths);
});

function toggleRemarks() {
    if ($("#jadwal_permission").val() === "2") {
        $("#reasonContainer").show();
        $("#reason").attr("required", true);
    } else {
        $("#reasonContainer").hide();
        $("#reason").removeAttr("required").val("");
        $("#reason").removeClass("is-invalid");
        $("#reason").closest(".col-md-6").find(".invalid-feedback").text("");
    }
}

// Initial check on page load
toggleRemarks();

// On change
$("#jadwal_permission").change(function () {
    toggleRemarks();
});
