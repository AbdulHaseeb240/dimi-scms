$(document).ready(function () {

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
        let task_selected_hd_id = selectedOption.data('task-selected-hl-id');
        if (!task_selected_hd_id) {
            task_selected_hd_id = container.find(`input[name="task_selected_hd_id[${date}][${index}]"]`).val();
        }
        const assign_task_other_user = selectedOption.data('assign-task')
        container.find('.org-hier-select, .dept-display').remove();
        container.find('input[name^="place"]').closest('.col-md-3').show();

        const fieldRow = container.find('.field-row');
        if (levelTask == 2 || (levelTask == 1 && meetingType == 2)) {
            fieldRow.find('.col-md-3, .col-md-6, .col-md-12, .col-md-4')
                .removeClass('col-md-3 col-md-6 col-md-12')
                .addClass('col-md-4');
        }
        // Common department loader promise
        const deptPromise = new Promise((resolve) => {
            const placeCol = container.find('input[name^="place"]').closest('[class*="col-md-"]');
            // Everyone case (single hidden input with all dept IDs)
            if (meetingType == 2 && levelTask == 1) {
                placeCol.show(); // keep place visible
                // Always add hidden department field (inside field-row)
                if (deptId) {
                    // deptId may be "121,124,129"
                    const hiddenDept = `<input type="hidden" name="department[${date}][${index}]" value="${deptId}">`;
                    //  make sure it’s inside the .field-row
                    const existing = fieldRow.find(`input[name="department[${date}][${index}]"]`);
                    if (!existing.length) {
                        fieldRow.append(hiddenDept);
                    }
                }
                // No AJAX required
                resolve();
                return;
            }
            //  Normal case — fetch and show department name
            if (deptId && clientId) {
                $.ajax({
                    url: `/client-departments?clientId=${clientId}`,
                    method: 'GET',
                    success: function (res) {
                        if (res && res.data && res.data[deptId]) {
                            const deptName = res.data[deptId];
                            fieldRow.find('.col-md-4, .col-md-6, .col-md-12')
                                .removeClass('col-md-4 col-md-6 col-md-12')
                                .addClass('col-md-3');
                            placeCol.hide();

                            const html = `
                            <div class="col-md-3 dept-display">
                                <input type="text" class="form-control" value="${deptName}" readonly>
                                <input type="hidden" name="department[${date}][${index}]" value="${deptId}">
                            </div>
                        `;
                            workSelect.closest('[class*="col-md-"]').after(html);
                        }
                        resolve();
                    },
                    error: function () {
                        console.error('Error fetching client departments');
                        resolve();
                    }
                });
            } else {
                resolve();
            }
        });

        // Case 1: Everyone
        if (meetingType == 2 && levelTask == 1) {
            deptPromise.then(() => {
                const html = `<input type="hidden" name="org_hierarchy[${date}][${index}]" value="everyone">`;
                const fieldRow = container.find('.field-row');
                // remove old duplicate input if exists
                fieldRow.find(`input[name="org_hierarchy[${date}][${index}]"]`).remove();
                fieldRow.append(html);
            });
            return;
        }

        // Case 2: Normal hierarchy
        if (meetingType == 1 && levelTask == 1) {
            deptPromise.then(() => {
                if (!hlId || !clientId || !countryId) return;

                const url = `/orgHierDetail?hl_id=${hlId}&clientId=${clientId}&countryId=${countryId}`;
                $.ajax({
                    url: url,
                    method: 'GET',
                    success: function (response) {
                        if (response && response.hlDetails && Object.keys(response.hlDetails).length > 0) {
                            const isDisabled = assign_task_other_user ? 'disabled' : '';
                            let html = `
                            <div class="col-md-3 org-hier-select">
                                <select name="org_hierarchy[${date}][${index}]" class="form-control" ${isDisabled}>
                        `;
                            $.each(response.hlDetails, function (key, value) {
                                const selected = (task_selected_hd_id != null && task_selected_hd_id == key)
                                    ? 'selected'
                                    : '';
                                html += `<option value="${key}" ${selected}>${value}</option>`;
                            });
                            html += `</select></div>`;
                            const insertAfter = container.find('.dept-display').length
                                ? container.find('.dept-display')
                                : workSelect.closest('.col-md-3');
                            insertAfter.after(html);
                        }
                    },
                    error: function (xhr) {
                        console.error('Error fetching orgHierDetail:', xhr);
                    }
                });
            });
        }
    });
    // Trigger change for already-selected values
    $('select[name^="work"]').each(function () {
        const selectedOption = $(this).find(':selected');
        if (selectedOption.val()) $(this).trigger('change');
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
            const colSize = (levelTask == 1 && meetingType == 1) ? 'col-md-3' : 'col-md-4';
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
            // Get current selected option to detect meetingType and levelTask
            const selectedOption = $(`select[name="work[${date}][${index}]"]`).find(':selected');
            const meetingType = selectedOption.data('meeting-type');
            const levelTask = selectedOption.data('level-task');
            // Decide column size dynamically   
            const colSize = (levelTask == 1 && meetingType == 1) ? 'col-md-3' : 'col-md-4';
            return `
            <div class="row g-3">
                <div class="${colSize}">
                    <label>Start Time</label>
                    <input class="form-control" name="selected_start_time[${date}][${index}]" type="time" value="${existingStartTime}" readonly>
                </div>
                <div class="${colSize}">
                    <label>End Time</label>
                    <input class="form-control" name="selected_end_time[${date}][${index}]" type="time" value="${existingEndTime}">
                </div>
                <div class="${colSize}">
                    <label>More Info</label>
                    <input class="form-control" name="selected_more_info[${date}][${index}]" type="text" value="${existingMoreInfo}" readonly>
                </div>
            </div>`;
        }
        // New row HTML
        function newFieldHTML(date, index) {
            const options = window.workTypes.map(t => `
                <option
                  value="${t.heading}"
                  data-id="${t.id}"
                  data-client-id="${t.client_id ?? ''}"
                  data-country-id="${t.pms_country_id ?? ''}"
                  data-dept-id="${t.department_id ?? ''}"
                  data-meeting-type="${t.meeting_type ?? ''}"
                  data-level-task="${t.level_task ?? ''}"
                  data-level-id="${t.level ?? ''}"
                >
                  ${t.heading} (Target: ${t.target})
                </option>
              `).join('');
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
                const orgHierarchy = $fieldRow.find('input[name^="org_hierarchy"]');
                const workSelected = $(this).val();
                const placeValue = place.val();
                const departmentValue = department.val(); // optional chaining + trim
                const hierarchyValue = orgHierarchy.val();
                if (workSelected && !placeValue && (hierarchyValue === 'everyone' || !departmentValue || departmentValue === '')) {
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
                $('#bulk_entry').html('<a href="' + window.BulkJadwalEntry + '" class="btn btn-primary">Bulk Entries</a>');
                $('#bulk_entry').show();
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
                    $('#bulk_entry').html('');
                    $('#bulk_entry').hide();
                }
            }).fail(() => alert('Error loading dates.'));
        });
        initUI();
    });
});