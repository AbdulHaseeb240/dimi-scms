
$(document).ready(function () {
    $('#work_drop').on('change', function () {
        const selectedOptions = $(this).find('option:selected');
        const container = document.getElementById("taskIdsContainer");
        container.innerHTML = ""; // clear old hidden inputs

        selectedOptions.each((i, option) => {
            const id = $(option).data('id'); // get data-id
            const input = document.createElement("input");
            input.type = "hidden";
            input.name = `task_id[${i}]`; // array format
            input.value = id; // store ID
            container.appendChild(input);
        });

        // debug
        const ids = selectedOptions.map((i, o) => $(o).data('id')).get();
        console.log('Selected Task IDs:', ids);
    });

});

$(document).ready(function () {

    $('#jadwalForm').on('submit', function (e) {
        e.preventDefault();

        let error = false;

        // Work validate
        // const work = $('select[name="work"]');
        // if (!work.val()) {
        //     work.addClass('is-invalid');
        //     if (!work.next('.invalid-feedback').length) {
        //         work.after('<div class="invalid-feedback">Please select a work.</div>');
        //     }
        //     error = true;
        // } else {
        //     work.removeClass('is-invalid').next('.invalid-feedback').remove();
        // }

        // Place validate
        const place = $('input[name="place"]');
        if (!place.val()) {
            place.addClass('is-invalid');
            if (!place.next('.invalid-feedback').length) {
                place.after('<div class="invalid-feedback">Please enter the place.</div>');
            }
            error = true;
        } else {
            place.removeClass('is-invalid').next('.invalid-feedback').remove();
        }

        // Dates validate
        const dates = $('#multiDates');
        if (!dates.val() || dates.val().trim() === "") {
            dates.addClass('is-invalid');
            if (!dates.next('.invalid-feedback').length) {
                dates.after('<div class="invalid-feedback">Please select at least one date.</div>');
            }
            error = true;
        } else {
            dates.removeClass('is-invalid').next('.invalid-feedback').remove();
        }

        if (!error) this.submit();
    });

});