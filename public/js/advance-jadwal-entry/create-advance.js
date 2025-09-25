$(function () {
    // Buttons / Events init
    function initUI() {
        // Toggle extra fields
        $('.toggle-btn').off('click').on('click', function () {
            const btn = $(this);
            const container = btn.closest('.field-container, .madani-mashwara');
            const extra = container.find('.additional-fields');
            const date = container.data('date');
            const index = container.data('index');

            if (extra.is(':visible')) {
                extra.slideUp().empty(); // Clear content and hide
                btn.text('More Information');
            } else {
                if (container.hasClass('madani-mashwara')) {
                    extra.html(madaniExtraFieldsHTML(date, index)).slideDown();
                } else {
                    extra.html(extraFieldsHTML(date, index)).slideDown();
                }

                btn.text('Hide More Information');
            }
        });

        // Add new row
        $('.add-field-btn').off('click').on('click', function () {
            const header = $(this).closest('.date-header');
            const date = header.next('.field-container').data('date');
            const index = header.nextUntil('.date-header').length;
            const newRow = $(newFieldHTML(date, index)).hide();
            header.nextUntil('.date-header').last().after(newRow);
            newRow.css({ opacity: 0 }).slideDown(300).animate({ opacity: 1 }, { queue: false, duration: 500 });
            initUI();
        });

        // Work change → update hidden task_id
        $('select[name^="work"]').off('change').on('change', function () {
            const taskId = $(this).find('option:selected').data('id');
            $(this).closest('.field-row').find('input[name^="task_id"]').val(taskId);
        });
    }

    // Extra fields HTML
    function extraFieldsHTML(date, index) {
        const existingStartTime = $('input[name="start_time[' + date + '][' + index + ']"]').val() || '';
        const existingEndTime = $('input[name="end_time[' + date + '][' + index + ']"]').val() || '';
        const existingMoreInfo = $('input[name="more_info[' + date + '][' + index + ']"]').val() || '';

        return `
            <div class="row g-3">
                <div class="col-md-4">
                    <label>Start Time</label>
                    <input class="form-control" name="start_time[${date}][${index}]" type="time" value="${existingStartTime}">
                </div>
                <div class="col-md-4">
                    <label>End Time</label>
                    <input class="form-control" name="end_time[${date}][${index}]" type="time" value="${existingEndTime}">
                </div>
                <div class="col-md-4">
                    <label>More Information</label>
                    <input class="form-control" name="more_info[${date}][${index}]" type="text" placeholder="More Information" value="${existingMoreInfo}">
                </div>
            </div>`;
    }
    // Extra fields HTML for Madani Mashwara
    function madaniExtraFieldsHTML(date, index) {
        const existingPlace = $('input[name="madani_place[' + date + '][' + index + ']"]').val() || '';
        const existingStartTime = $('input[name="madani_start_time[' + date + '][' + index + ']"]').val() || '';
        const existingEndTime = $('input[name="madani_end_time[' + date + '][' + index + ']"]').val() || '';
        const existingMoreInfo = $('input[name="madani_more_info[' + date + '][' + index + ']"]').val() || '';

        return `
            <div class="row g-3">
                <div class="col-md-3">
                    <label>Place</label>
                    <input class="form-control" name="madani_place[${date}][${index}]" type="text" value="${existingPlace}">
                </div>
                <div class="col-md-3">
                    <label>Start Time</label>
                    <input class="form-control" name="madani_start_time[${date}][${index}]" type="time" value="${existingStartTime}">
                </div>
                <div class="col-md-3">
                    <label>End Time</label>
                    <input class="form-control" name="madani_end_time[${date}][${index}]" type="time" value="${existingEndTime}">
                </div>
                <div class="col-md-3">
                    <label>More Info</label>
                    <input class="form-control" name="madani_more_info[${date}][${index}]" type="text" value="${existingMoreInfo}">
                </div>
            </div>`;
    }

    // New row HTML
    function newFieldHTML(date, index) {
        const options = window.workTypes.map(t =>
            `<option value="${t.heading}" data-id="${t.id}">${t.heading} (Target: ${t.target})</option>`
        ).join('');
        const defaultId = window.workTypes[0]?.id || '';

        return `
        <div class="col-12 field-container mt-2" data-date="${date}" data-index="${index}">
            <div class="row g-3 field-row">
                <div class="col-md-4">
                    <select class="form-control" name="work[${date}][${index}]">
                        <option value="" disabled selected>Select the work</option>
                        ${options}
                    </select>
                    <input type="hidden" name="task_id[${date}][${index}]" value="${defaultId}">
                </div>
                <div class="col-md-4">
                    <input class="form-control" name="place[${date}][${index}]" type="text" placeholder="Enter the place">
                </div>
                <div class="col-md-4">
                    <button type="button" class="btn btn-outline-secondary toggle-btn">More Information</button>
                </div>
            </div>
            <div class="additional-fields" style="display: none;"></div>
        </div>`;
    }

    // Delete entry
    $(document).on('click', '.delete-entry', function () {
        const btn = $(this);
        Swal.fire({
            title: 'Are you sure?',
            text: "Do you really want to delete this entry?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then(result => {
            if (!result.isConfirmed) return;
            $.post('/jadwal/delete-advance', {
                id: btn.data('id'),
                date: btn.data('date'),
                index: btn.data('index'),
                _token: window.csrfToken
            }).done(res => {
                if (res.success) {
                    Swal.fire({
                        title: 'Deleted!',
                        text: 'Entry deleted successfully!',
                        icon: 'success',
                        timer: 1200,
                        showConfirmButton: false
                    }).then(() => location.reload());
                } else {
                    Swal.fire('Failed!', 'Failed to delete entry.', 'error');
                }
            }).fail(() => Swal.fire('Error!', 'Error deleting entry.', 'error'));
        });
    });

    // Form validation
    $('#jadwalForm').on('submit', function (e) {
        e.preventDefault();
        let error = false;

        $('select[name^="work"]').each(function () {
            const place = $(this).closest('.field-row').find('input[name^="place"]');
            if ($(this).val() && !place.val()) {
                error = true;
                place.addClass('is-invalid');
                if (!place.next('.invalid-feedback').length) {
                    place.after('<div class="invalid-feedback">Please fill the place too.</div>');
                }
            } else {
                place.removeClass('is-invalid').next('.invalid-feedback').remove();
            }
        });

        if (!error) this.submit();
    });

    // Month change
    $('#monthSelect').on('change', function () {
        const month = $(this).val();
        history.pushState({}, '', '?month=' + month);
        $.post(window.jadwalGetDatesUrl, { month, _token: window.csrfToken }, res => {
            // ✅ sirf "html" property inject karo
            $('#formsContainer').html(res.html);

            $('#jadwalForm input[name="selected_month"]').val(month);
            initUI();

            // ✅ error message handle karo
            if (res.error) {
                Swal.fire({
                    title: "",
                    text: res.error,
                    icon: "error",
                    toast: false,
                    position: "center",
                    allowOutsideClick: false,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "OK!"
                });
            }
        }).fail(() => alert('Error loading dates.'));
    });
    initUI();
});