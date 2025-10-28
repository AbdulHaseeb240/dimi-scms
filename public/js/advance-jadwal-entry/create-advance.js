$(document).ready(function() {
    $(document).on('change', 'select[name^="work"]', function () {
       
    const workSelect = $(this);
    const selectedOption = workSelect.find(':selected');

    const hlId = selectedOption.data('level-id');
    const clientId = selectedOption.data('client-id');
    const countryId = selectedOption.data('country-id');
    const deptId = selectedOption.data('dept-id');
    const meetingType = selectedOption.data('meeting-type');
    const levelTask = selectedOption.data('level-task');
    const container = workSelect.closest('.field-container');
    const date = container.data('date');
    const index = container.data('index');
   // Dynamically construct the name attribute of the hidden input
   const hlIdInputName = `task_selected_hd_id[${date}][${index}]`;
   //  Find the input and get its value
   const task_selected_hd_id = $(`input[name="${hlIdInputName}"]`).val();
    // Remove previous hierarchy or department field
    workSelect.closest('.field-container').find('.org-hier-select, .dept-display').remove();
    // Reset visibility for "place" field (show it by default)
    container.find('input[name^="place"]').closest('[class*="col-md-"]').show();
    //  Case 1: level_task = 2 → Do nothing
    const fieldRow = container.find('.field-row');
    //  Case 1: levelTask = 2 → Change layout to 3-column (col-md-4)
    if (levelTask == 2) {
        fieldRow.find('.col-md-3, .col-md-6, .col-md-12, .col-md-4').each(function() {
            $(this).removeClass('col-md-3 col-md-6 col-md-12').addClass('col-md-4');
        });
        return;
    }
    // 🧍 Case 2: meeting_type = 2 & level_task = 1 → Show Everyone (readonly)
    if (meetingType == 2 && levelTask == 1) {
        // Change layout: make all fields col-md-3
        fieldRow.find('.col-md-4, .col-md-6, .col-md-12').each(function() {
            $(this).removeClass('col-md-4 col-md-6 col-md-12').addClass('col-md-3');
        });
        const html = `
            <div class="col-md-3 org-hier-select">
                <input type="text" class="form-control" value="Everyone" readonly>
                <input type="hidden" name="org_hierarchy[${date}][${index}]" value="everyone">
            </div>
        `;
        // workSelect.closest('.col-md-3').after(html);
        const insertAfter = container.find('.dept-display').length ? container.find('.dept-display') : workSelect.closest('[class*="col-md-"]');
        insertAfter.after(html);
        return;
    }
    //  Case 3: meeting_type = 1 & level_task = 1 → Fetch hierarchy from API
    if (meetingType == 1 && levelTask == 1) {
        fieldRow.find('.col-md-4, .col-md-6, .col-md-12').each(function() {
            $(this).removeClass('col-md-4 col-md-6 col-md-12').addClass('col-md-3');
        });    
           
        if (!hlId || !clientId || !countryId) return;

        const url = `/orgHierDetail?hl_id=${hlId}&clientId=${clientId}&countryId=${countryId}`;

        $.ajax({
            url: url,
            method: 'GET',
            success: function (response) {
                
                if (response && response.hlDetails && Object.keys(response.hlDetails).length > 0) {
                    console.log(response);
                    let html = `
                        <div class="col-md-3 org-hier-select">
                            <select name="org_hierarchy[${date}][${index}]" class="form-control">
                    `;

                    $.each(response.hlDetails, function (key, value) {
                        const selected = (task_selected_hd_id != null && task_selected_hd_id == key) ? 'selected' : '';
                        html += `<option value="${key}"  ${selected}>${value}</option>`;
                    });

                    html += `</select></div>`;
                    // workSelect.closest('.col-md-3').after(html);
                    workSelect.closest('[class*="col-md-"]').after(html);
                }
            },
            error: function(xhr) {
                console.error('Error fetching orgHierDetail:', xhr);
            }
        });
    }
    if (deptId && clientId) {
        $.ajax({
            url: `/client-departments?clientId=${clientId}`,
            method: 'GET',
            success: function(res) {
                if (res && res.data && res.data[deptId]) {
                    const deptName = res.data[deptId];

                    // Hide place input
                    const placeCol = container.find('input[name^="place"]').closest('[class*="col-md-"]');
                    placeCol.hide();

                    // Add department display field
                    const html = `
                        <div class="col-md-3 dept-display">
                            <input type="text" class="form-control" value="${deptName}" readonly>
                            <input type="hidden" name="department[${date}][${index}]" value="${deptId}">
                        </div>
                    `;

                    // workSelect.closest('.col-md-3').after(html);
                    workSelect.closest('[class*="col-md-"]').after(html);
                }
            },
            error: function(xhr) {
                console.error('Error fetching client departments:', xhr);
            }
        });
    }
});
$('select[name^="work"]').each(function () {
    const selectedOption = $(this).find(':selected');
    if (selectedOption.val()) {
        $(this).trigger('change');
    }
});  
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
                // extra.slideUp().empty(); // Clear content and hide
                extra.slideUp();
                btn.text('More Information');
            } else {
                if (container.hasClass('madani-mashwara')) {
                    extra.html(madaniExtraFieldsHTML(date, index)).slideDown();
                } else if (container.hasClass('hierarchy-selected')) {
                    extra.html(herSelectedExtraFieldsHTML(date, index)).slideDown();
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
        // Get current selected option to detect meetingType and levelTask
        const selectedOption = $(`select[name="work[${date}][${index}]"]`).find(':selected');
        const meetingType = selectedOption.data('meeting-type');
        const levelTask = selectedOption.data('level-task');
        // Decide column size dynamically
        const colSize = (levelTask == 1) ? 'col-md-3' : 'col-md-4';
        return `
            <div class="row g-3">
                <div class="${colSize}">
                    <label>Start Time</label>
                    <input class="form-control" name="start_time[${date}][${index}]" type="time" value="${existingStartTime}">
                </div>
                <div class="${colSize}">
                    <label>End Time</label>
                    <input class="form-control" name="end_time[${date}][${index}]" type="time" value="${existingEndTime}">
                </div>
                <div class="${colSize}">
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
                <div class="col-md-4">
                    <label>Start Time</label>
                    <input class="form-control" name="madani_start_time[${date}][${index}]" type="time" value="${existingStartTime}" readonly>
                </div>
                <div class="col-md-4">
                    <label>End Time</label>
                    <input class="form-control" name="madani_end_time[${date}][${index}]" type="time" value="${existingEndTime}">
                </div>
                <div class="col-md-4">
                    <label>More Info</label>
                    <input class="form-control" name="madani_more_info[${date}][${index}]" type="text" value="${existingMoreInfo}" readonly>
                </div>
            </div>`;
    }
    function herSelectedExtraFieldsHTML(date, index) {
        const existingPlace = $('input[name="selected_place[' + date + '][' + index + ']"]').val() || '';
        const existingStartTime = $('input[name="selected_start_time[' + date + '][' + index + ']"]').val() || '';
        const existingEndTime = $('input[name="selected_end_time[' + date + '][' + index + ']"]').val() || '';
        const existingMoreInfo = $('input[name="selected_more_info[' + date + '][' + index + ']"]').val() || '';

        return `
            <div class="row g-3">
                <div class="col-md-4">
                    <label>Start Time</label>
                    <input class="form-control" name="selected_start_time[${date}][${index}]" type="time" value="${existingStartTime}" readonly>
                </div>
                <div class="col-md-4">
                    <label>End Time</label>
                    <input class="form-control" name="selected_end_time[${date}][${index}]" type="time" value="${existingEndTime}">
                </div>
                <div class="col-md-4">
                    <label>More Info</label>
                    <input class="form-control" name="selected_more_info[${date}][${index}]" type="text" value="${existingMoreInfo}" readonly>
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
                <div class="col-md-3">
                    <select class="form-control" name="work[${date}][${index}]">
                        <option value="" disabled selected>Select the work</option>
                        ${options}
                    </select>
                    <input type="hidden" name="task_id[${date}][${index}]" value="${defaultId}">
                </div>
                <div class="col-md-3">
                    <input class="form-control" name="place[${date}][${index}]" type="text" placeholder="Enter the place">
                </div>
                <div class="col-md-3">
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
    // $('#jadwalForm').on('submit', function (e) {
    //     e.preventDefault();
    //     let error = false;

    //     $('select[name^="work"]').each(function () {
    //         const place = $(this).closest('.field-row').find('input[name^="place"]');
    //         if ($(this).val() && !place.val()) {
    //             error = true;
    //             place.addClass('is-invalid');
    //             if (!place.next('.invalid-feedback').length) {
    //                 place.after('<div class="invalid-feedback">Please fill the place too.</div>');
    //             }
    //         } else {
    //             place.removeClass('is-invalid').next('.invalid-feedback').remove();
    //         }
    //     });

    //     if (!error) this.submit();
    // });
    $('#jadwalForm').on('submit', function (e) {
        e.preventDefault();
        let error = false;
    
        $('select[name^="work"]').each(function () {
            const $fieldRow = $(this).closest('.field-row');
            const place = $fieldRow.find('input[name^="place"]');
            const department = $fieldRow.find('input[name^="department"]');
            const workSelected = $(this).val();
            const placeValue = place.val();
            const departmentValue = department.val()?.trim(); // optional chaining + trim
    
            if (workSelected && !placeValue && (!departmentValue || departmentValue === '')) {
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
            //  sirf "html" property inject karo
            $('#formsContainer').html(res.html);

            $('#jadwalForm input[name="selected_month"]').val(month);
            initUI();

            // error message handle karo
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
});