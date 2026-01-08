
$(document).ready(function () {
    $('#work_time').on('change', function () {
        const workTime = $(this).val();
        const workDrop = $('#work_drop');
        const taskIdsContainer = $('#taskIdsContainer');
        workDrop.empty(); 
        taskIdsContainer.empty();
        if (workTime) {
            $.ajax({
                url: window.getWorkTypes,
                type: 'POST',
                data: {
                    work_time: workTime,
                    _token: window.csrfToken
                },
                dataType: 'json',
                success: function (data) {
                    if (data.length > 0) {
                        data.forEach(function (item) {
                            const option = $('<option>')
                                .val(item.heading)
                                .attr('data-id', item.id)
                                .attr('data-country-id', item.pms_country_id)
                                .attr('data-client-id', item.client_id)
                                .attr('data-level-id', item.level)
                                .attr('data-dept-id', item.department_id)
                                .attr('data-meeting-type', item.meeting_type)
                                .attr('data-level-task', item.level_task)
                                .text(item.heading + ' (Target: ' + item.target + ')');
    
                            workDrop.append(option);
                        });
    
                        workDrop.prop('disabled', false).trigger('change');
                    } else {
                        // No data found
                        workDrop
                            .append($('<option>', {
                                text: 'No work found',
                                disabled: true,
                                selected: true
                            }))
                            .prop('disabled', true);
                    }
                }
            });
        } else {
            workDrop
                .append($('<option>', {
                    text: 'No work found',
                    disabled: true,
                    selected: true
                }))
                .prop('disabled', true);
        }
    });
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