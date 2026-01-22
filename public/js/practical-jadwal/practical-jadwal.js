$(document).ready(function () {
    const tasksTable = $('#tasks-table');
    const tasksBody = $('#tasks-body');
    const today = $('#tasks-table').data('today');
    const previousMonthStart = $('#tasks-table').data('previous-month-start');
    const getTasksUrl = $('#tasks-table').data('get-tasks-url');
    const updateTasksUrl = $('#tasks-table').data('update-tasks-url');
    const submitUrl = $('#tasks-table').data('submit-url');
    const eventAttendanceUrl = $('#tasks-table').data('event-attendance-url');
    const csrfToken = $('#tasks-table').data('csrf-token');
    const now = new Date();
    const currentMonth = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0');

    let selectedDate = localStorage.getItem('selectedDate') || today;
    $("#selected-date").text(selectedDate);

    let datePicker = flatpickr("#selected-date", {
        dateFormat: "Y-m-d",
        defaultDate: selectedDate,
        minDate: previousMonthStart,
        maxDate: today,
        onChange: function (dates, pickedDate, instance) {
            if (dates.length > 0) {
                selectedDate = pickedDate;
                $("#selected-date").text(pickedDate);
                localStorage.setItem('selectedDate', pickedDate);
                loadTasks(pickedDate);
                updateNavigationButtons(); // Update button states after date change
            }
        }
    });

    $("#selected-date").on("click", function () {
        datePicker.open();
    });

    function updateNavigationButtons() {
        const current = new Date(selectedDate);
        const min = new Date(previousMonthStart);
        const max = new Date(today);

        toggleBtn('#prev-date, #prev-date-top', current <= min);
        toggleBtn('#next-date, #next-date-top', current >= max);

        $('#table-date-display, #selected-date').text(selectedDate);
    }

    function toggleBtn(selector, disabled) {
        $(selector).prop('disabled', disabled)
                .toggleClass('disabled', disabled);
    }

    function changeDate(days) {
        let newDate = new Date(selectedDate);
        newDate.setDate(newDate.getDate() + days);

        if (newDate < new Date(previousMonthStart) || newDate > new Date(today)) return;

        selectedDate = newDate.toISOString().split('T')[0];
        localStorage.setItem('selectedDate', selectedDate);
        
        datePicker.setDate(selectedDate);

        loadTasks(selectedDate);
        updateNavigationButtons();
    }

    // All buttons handled in one place
    $('#next-date, #next-date-top').on('click', () => changeDate(1));
    $('#prev-date, #prev-date-top').on('click', () => changeDate(-1));

    // Init
    updateNavigationButtons();

    function loadTasks(date) {
        console.log('Loading tasks for date:', date);
        $.ajax({
            url: getTasksUrl,
            method: 'POST',
            data: {
                date: date,
                _token: csrfToken
            },
            success: function (res) {
                console.log('Tasks response:', res);
                if (res.success && res.tasks.length > 0) {
                    let rows = '';
                    res.tasks.forEach(function (task) {
                        let replyContent = '';
                        let showQuestions = false;
                        let isReadonly = '';
                        if (task.madni_mashwara_id) {
                            isReadonly = task.madni_mashwara_id !== null ? 'readonly' : '';
                            const hasReason = task.event_attendance_status === '0' && task.reason;
                            let uniqueId = task.id ?? task.madni_mashwara_id;
                            replyContent = `
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input f-s-18 reply-radio attendance-radio"
                                           id="yes_${uniqueId}"
                                           name="attendance_${uniqueId}"
                                           data-advance-jd-id="${uniqueId}" 
                                           data-mashwara-id="${task.madni_mashwara_id}"
                                           data-hierarchy-detail-id = "${window.lastOrgHierId}"
                                           type="radio" value="yes" ${task.event_attendance_status === '1' ? 'checked' : ''}>
                                    <label class="form-check-label" for="yes_${uniqueId}">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input f-s-18 reply-radio attendance-radio"
                                           id="no_${uniqueId}"
                                           name="attendance_${uniqueId}"
                                           data-advance-jd-id="${uniqueId}" 
                                           data-mashwara-id="${task.madni_mashwara_id}"
                                           data-hierarchy-detail-id = "${window.lastOrgHierId}"
                                           type="radio" value="no" ${task.event_attendance_status === '0' ? 'checked' : ''}>
                                   <label class="form-check-label" for="no_${uniqueId}">
                                        No 
                                    </label>

                                </div>
                                <div class="reason-box mt-2 ${task.event_attendance_status === '0' && task.reason ? '' : 'hidden'}">
                                <textarea class="form-control reason-input" placeholder="Enter reason">${task.event_attendance_status === '0' && task.reason ? `${task.reason}` : ''}</textarea>
                                </div>
                                <div class="error-message-attendance"></div> 
                              `;
                        } else if (task.reply_option == 1) {
                            isReadonly = task.event_attendance_status !== null ? 'disabled' : '';
                            replyContent = `
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input f-s-18 reply-radio task-attendance-radio" id="yes_${task.id}" name="reply_${task.id}" type="radio" value="yes" ${task.reply_value === '1' ? 'checked' : ''}  data-advance-jd-id="${task.id}" data-mashwara-id="${task.madni_mashwara_id}"
                                    data-hierarchy-detail-id = "${window.lastOrgHierId}" ${task.event_attendance_status === '1' ? 'checked' : ''}>
                                    <label class="form-check-label" for="yes_${task.id}">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input f-s-18 reply-radio" id="no_${task.id}" name="reply_${task.id}" type="radio" value="no" ${task.reply_value === '0' ? 'checked' : ''}>
                                    <label class="form-check-label" for="no_${task.id}">No</label>
                                </div>
                                <div class="error-message reply-error">Please select a reply</div>
                                <div class="error-message error-message-reply"></div>
                                <div class="switch-container ${task.reply_value === '0' ? '' : 'hidden'} mt-2">
                                    <div class="form-switch">
                                        <input class="form-check-input switch-toggle" type="checkbox" id="switch_${task.id}">
                                        <label class="form-check-label" for="switch_${task.id}">Add Alternate Work</label>
                                    </div>
                                </div>`;
                            showQuestions = task.reply_value === '1';
                        } else if (task.reply_option == 2) {
                            replyContent = `
                                <input type="text" class="form-control reply-input" value="${task.reply_value || ''}" placeholder="Enter reply">
                                <div class="error-message reply-error">Please enter a reply</div>
                                <div class="error-message error-message-reply"></div>
                                <div class="switch-container ${task.reply_value === '0' ? '' : 'hidden'} mt-2">
                                    <div class="form-switch">
                                        <input class="form-check-input switch-toggle" type="checkbox" id="switch_${task.id}">
                                        <label class="form-check-label" for="switch_${task.id}">Add Alternate Work</label>
                                    </div>
                                </div>
                                `;
                            showQuestions = task.reply_value && !isNaN(task.reply_value) && parseFloat(task.reply_value) > 0;
                            
                        } else if (task.reply_option == 3) {
                            replyContent = `
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="form-group" style="width:120px;">
                                        <label class="form-label">Total</label>
                                        <input type="number" class="form-control form-control-sm total-input" 
                                            placeholder="Total" value="${task.total || ''}">
                                        <div class="error-message error-message-total"></div>
                                    </div>
                                    <div class="form-group" style="width:120px;">
                                        <label class="form-label">Get</label>
                                        <input type="number" class="form-control form-control-sm get-input" 
                                            placeholder="Get" value="${task.get || ''}">
                                        <div class="error-message error-message-get"></div>
                                    </div>
                                </div>
                                <div class="switch-container ${task.get === '0' ? '' : 'hidden'} mt-2">
                                    <div class="form-switch">
                                        <input class="form-check-input switch-toggle" type="checkbox" id="switch_${task.id}">
                                        <label class="form-check-label" for="switch_${task.id}">Add Alternate Work</label>
                                    </div>
                                </div>
                                `;
                            showQuestions = task.total && task.get && !isNaN(task.total) && !isNaN(task.get) && parseFloat(task.total) > 0 && parseFloat(task.get) > 0;
                        }
                        const isHierarchyMatched = task.task_selected_hd_id != null && (task.task_selected_hd_id === 0 || task.task_selected_hd_id == window.lastOrgHierId);
                        const isSelfCreatedTask = task.task_selected_hd_id === 0 && task.hierarchy_details == window.lastOrgHierId;
                        const isShubaZimadar = window.role_selection === 'Shuba Zimadar';
                        let bgColor = 'transparent';
                        if (!isSelfCreatedTask && isHierarchyMatched && isShubaZimadar) {
                            bgColor = (task.role_id === RUKNE_SHURA || task.role_id === NIGRAN_RUKNE_SHURA) ? '#fab5ee' : '#f3f4c6';
                        }
                        const effectiveHdId = task.task_selected_hd_id ?? task.task_assigned_hd_id ?? '';
                        const isReadonlyHierarchyWise = isHierarchyMatched ? 'readonly' : '';
                        rows += `
                            <tr style="background-color: ${bgColor};" class="${task.mashwara_subject ? 'table-success' : ''}${task.task_selected_hd_id != null ? 'rukne-shura-assign' : ''}" data-task-id="${task.id}" data-reply-option="${task.reply_option}">
                                <input type="hidden" class="task_selected_hd_id" value="${effectiveHdId}"> 
                                <input type="hidden" class="pms_country_id" value="${task.pms_country_id ?? ''}">
                                <input type="hidden" class="client_id" value="${task.client_id ?? ''}">
                                <input type="hidden" class="level_id" value="${task.level ?? ''}">
                                <input type="hidden" class="level_task" value="${task.level_task ?? ''}">
                                <input type="hidden" class="meeting_type" value="${task.meeting_type ?? ''}">
                                <input type="hidden" class="department_id" value="${(task.department_ids || []).join(',')}">
                                <td data-label="Work">${task.work ?? task.mashwara_subject}</td>
                                <td data-label="Place">${task.place ?? ''}</td>
                                <td data-label="Start Time"><input type="time" class="form-control start-time" value="${task.start_time ?? ''}" ${isReadonly} ${isReadonlyHierarchyWise}></td>
                                <td data-label="End Time"><input type="time" class="form-control end-time" value="${task.end_time ?? ''}"></td>
                                <td data-label="More Info">
                                    <textarea rows="2" class="form-control more-info" placeholder="More Info" ${isReadonly} ${isReadonlyHierarchyWise}>${task.more_info ?? ''}</textarea>
                                    <div class="error-message error-message-more-info"></div>
                                </td>
                                <td data-label="Reply">${replyContent}</td>
                            </tr>
                        `;
    
                        // New row for alternate work using Bootstrap row and columns
                        if (task.reply_option == 1 || task.reply_option == 2 || task.reply_option == 3) {
                            rows += `
                                <tr class="alternate-row hidden" data-task-id="${task.id}">
                                    <td colspan="7">
                                        <div class="row">
                                            <div class="col-md-4 work-col">
                                                <select class="form-control select-work" name="select_work_${task.id}" data-task-id="${task.id}">
                                                    <option value="">Select the Work</option>
                                                    ${window.workTypes ? window.workTypes.map(work => `
                                                    <option value="${work.heading}" data-task-id="${work.id}"
                                                    data-client-id="${work.client_id || ''}"
                                                    data-country-id="${work.pms_country_id || ''}"
                                                    data-dept-id="${work.department_id || ''}"
                                                    data-level-id="${work.level || ''}"
                                                    data-meeting-type="${work.meeting_type || ''}"
                                                    data-level-task="${work.level_task || ''}"
                                                    data-task-selected-hd-id="${work.task_selected_hd_id || ''}">
                                                    ${work.heading} (Target: ${work.target})
                                                    </option>
                                                    `).join('') : ''}
                                                </select>
                                                <div class="error-message error-message-select-work-${task.id}"></div>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" class="form-control place-name" name="place_name_${task.id}" placeholder="Place name">
                                                <div class="error-message error-message-place-name-${task.id}"></div>
                                                 <!-- Hierarchy dropdown (hidden by default) -->
                                                <select class="form-control hierarchy-select" name="hierarchy_${task.id}" style="display:none;"></select>

                                            </div>
                                            <div class="col-md-2 dept-colom" style="display:none;">
                                            <input type="text" class="form-control department-name" name="department_${task.id}" placeholder="Department name" readonly>
                                            <input type="hidden" class="form-control dept-id" name="dept_id_${task.id}">
                                            </div>
                                            <div class="col-md-2">
                                                <input type="time" class="form-control start-time-new" name="start_time_new_${task.id}" placeholder="Start Time">
                                            </div>
                                            <div class="col-md-2">
                                                <input type="time" class="form-control end-time-new" name="end_time_new_${task.id}" placeholder="End Time">
                                            </div>
                                            <div class="col-md-2">
                                                <textarea class="form-control more-info-new" name="more_info_new_${task.id}" placeholder="More Info"></textarea>
                                            </div>
                                        </div>
                                    </td>
                                </tr>`;
                        }
    
                        let hasQuestions = task.questions && task.questions.length > 0;

                        if (hasQuestions) {
                            let questionsContent = `<ul class="list-unstyled questions-list">` +
                                task.questions.map((q, qIndex) => `
                                    <li class="d-flex align-items-center gap-2">
                                        <span class="question-text">${q}</span>
                                        <div class="form-check form-check-inline ms-3">
                                            <input class="form-check-input question-radio" type="radio" name="question_${task.id}_${qIndex}" value="1" ${task.question_answers && task.question_answers[qIndex] === '1' ? 'checked' : ''}>
                                            <label class="form-check-label">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input question-radio" type="radio" name="question_${task.id}_${qIndex}" value="0" ${task.question_answers && task.question_answers[qIndex] === '0' ? 'checked' : ''}>
                                            <label class="form-check-label">No</label>
                                        </div>
                                        <div class="error-message error-message-question-${task.id}-${qIndex}" style="display: none;">Please select an answer</div>
                                    </li>`).join('') +
                                `</ul>`;

                            rows += `
                                <tr class="questions-row ${!showQuestions ? 'hidden' : ''}" data-task-id="${task.id}">
                                    <td colspan="6">
                                        <button class="btn btn-link p-0 text-decoration-none" type="button" 
                                                data-bs-toggle="collapse" data-bs-target="#questions-row-${task.id}" 
                                                aria-expanded="false" aria-controls="questions-row-${task.id}">
                                            View Questions
                                        </button>
                                        <div class="collapse questions-list-container" id="questions-row-${task.id}">
                                            ${questionsContent}
                                        </div>
                                    </td>
                                </tr>`;
                        }
                    });
                    $('#tasks-body').html(rows);
                    disableHierarchyAndDepartment();
                    if (res.isJadwalSubmitted === true) {
                        $('.jadwal-submiited-alert').removeClass('d-none');
                        $('.submitted-jadwal-msg').text('Jadwal Submitted');
                        if (res.scheduleDelayPerms === false) {
                            $('#tasks-body').find('input, textarea, select, button').prop('disabled', true).addClass('readonly-lock');
                            $('.save-all-btn').prop('disabled', true);
                            $('.submit-jadwal-btn').prop('disabled', true);
                        }
                    } else {
                        if (res.jadwalSubmittedDateCross === true && res.scheduleDelayPerms === false) {
                            $('#tasks-body').find('input, textarea, select, button').prop('disabled', true).addClass('readonly-lock');
                            $('.save-all-btn').prop('disabled', true);
                        } 
                    }
                } else {
                    $('#tasks-body').html('<tr><td colspan="6" class="no-tasks">No advance jadwal received on this date</td></tr>');
                }
            },
            error: function (xhr) {
                console.error('Error loading tasks:', xhr.responseJSON);
                $('#tasks-body').html('<tr><td colspan="6" class="no-tasks">Error loading tasks</td></tr>');
            }
        });
    }

    $('#work').on('change', function () {
        $('#task_id').val($(this).find('option:selected').data('task-id'));
    });
    // disabled hierarchy on list 
    function disableHierarchyAndDepartment() {
        $('#tasks-body tr').each(function () {
            const row = $(this);
            const hlId        = row.find('.level_id').val();
            const clientId    = row.find('.client_id').val();
            const countryId   = row.find('.pms_country_id').val();
            const deptIds     = row.find('.department_id').val();
            const meetingType = row.find('.meeting_type').val();
            const placeTd     = row.find('td[data-label="Place"]');
            const task_selected_hd_id = row.find('.task_selected_hd_id').val();
            /* ================= DEPARTMENT COLUMN ================= */
    
            if (!row.find('.dept-td').length) {
                placeTd.after('<td class="dept-td">-</td>');
            }
    
            if (deptIds && clientId && meetingType == 1) {
                const firstDeptId = deptIds.split(',')[0];
                $.get(`/client-departments?clientId=${clientId}`, function (res) {
                    row.find('.dept-td').text(res?.data?.[firstDeptId] ?? '-');
                });
            } else {
                row.find('.dept-td').text('');
            }
    
            /* ================= HIERARCHY IN PLACE COLUMN ================= */
            if (hlId && clientId && countryId && meetingType == 1 && task_selected_hd_id) {
                $.get(`/orgHierDetail?hl_id=${hlId}&clientId=${clientId}&countryId=${countryId}`, function (res) {
                    if (res?.hlDetails && res.hlDetails[task_selected_hd_id]) {
                        const selectedName = res.hlDetails[task_selected_hd_id];
                        // Only show selected hierarchy, disabled
                        placeTd.html(`
                            <select class="form-control hierarchy-select" disabled>
                                <option value="${task_selected_hd_id}" selected>${selectedName}</option>
                            </select>
                        `);
                    } else {
                        // fallback if hierarchy not found
                        placeTd.text('-');
                    }
                });
            } 
    
        });
    }
    //hierarchy on new task on modal
    $('#work').on('change', function () {
        let selectedOption = $(this).find('option:selected');
        let taskId = selectedOption.data('task-id');
        let clientId = selectedOption.data('client-id');
        let countryId = selectedOption.data('country-id');
        let deptId = selectedOption.data('dept-id'); 
        let hlId = selectedOption.data('level-id');
        let meetingType = selectedOption.data('meeting-type');
    
        $('#task_id').val(taskId);
    
        // ================== HIERARCHY ==================
        if (hlId && clientId && countryId && meetingType == 1) {
            $.get(`/orgHierDetail?hl_id=${hlId}&clientId=${clientId}&countryId=${countryId}`, function (res) {
                if (res?.hlDetails && Object.keys(res.hlDetails).length) {
                    let options = '';
                    $.each(res.hlDetails, function (id, name) {
                        options += `<option value="${id}">${name}</option>`;
                    });
                    $('#hd_id').html(options);
                    $('#hierarchy-container').show();
                    $('#place').closest('.mb-3').hide(); // hide place input
                } else {
                    $('#hierarchy-container').hide();
                    $('#place').closest('.mb-3').show();
                }
            });
        } else if (meetingType == 2) {
            $('#hierarchy-container').hide();
            $('#place').closest('.mb-3').show();
            // everyone
            $('#hd_id').html('<option value="0">Everyone</option>');
            $('#hd_id').val(0);
            $('#task_dept_id').val(deptId);
        } else {
            $('#hierarchy-container').hide();
            $('#place').closest('.mb-3').show();
        }
    
        // ================== DEPARTMENT ==================
        if (deptId && clientId && meetingType == 1) {
            $('#task_dept_id').val(deptId);
            $.get(`/client-departments?clientId=${clientId}`, function (res) {
                let deptName = res?.data?.[deptId] ?? '';
                if (deptName) {
                    $('#department').val(deptName);
                    $('#department-container').show();
                } else {
                    $('#department-container').hide();
                }
            });
        } else {
            $('#department-container').hide();
        }
    });
    // hierarchy on alternative 
    $('#tasks-body').on('change', '.select-work', function () {
        const selectedOption = $(this).find('option:selected');
        const row = $(this).closest('tr');
        const taskId = $(this).data('task-id');
    
        const hlId = selectedOption.data('level-id');
        const clientId = selectedOption.data('client-id');
        const countryId = selectedOption.data('country-id');
        const deptIds = selectedOption.data('dept-id');
        const meetingType = selectedOption.data('meeting-type');
        const taskSelectedHdId = selectedOption.data('task-selected-hd-id');
    
        const hierarchySelect = row.find('.hierarchy-select');
        const placeInput = row.find('.place-name');
        const departmentInput = row.find('.department-name');
        const dept_id = row.find('.dept-id');
        const workCol = row.find('.work-col');      
        const deptCol = row.find('.dept-colom');   
        // ================= HIERARCHY / PLACE =================
        if (hlId && clientId && countryId && meetingType == 1) {
            // hierarchy available → show dropdown, hide place
            $.get(`/orgHierDetail?hl_id=${hlId}&clientId=${clientId}&countryId=${countryId}`, function(res) {
                if (res?.hlDetails && Object.keys(res.hlDetails).length) {
                    let options = '';
                    $.each(res.hlDetails, function(id, name) {
                        options += `<option value="${id}" ${id == taskSelectedHdId ? 'selected' : ''}>${name}</option>`;
                    });
                    hierarchySelect.html(options).show();
                    placeInput.hide(); // hide place input
                } else {
                    hierarchySelect.hide();
                    placeInput.show(); // fallback: show place
                }
            });
        } else if (meetingType == 2) {
            // Everyone 
            hierarchySelect.hide();
            placeInput.show();
            hierarchySelect.html('<option value="0">Everyone</option>');
            hierarchySelect.val(0);
        } else {
            hierarchySelect.hide();
            placeInput.show(); 
        }
    
        // ================= DEPARTMENT =================
        if (deptIds && clientId && meetingType == 1) {
            const firstDeptId = deptIds.toString().split(',')[0];
            $.get(`/client-departments?clientId=${clientId}`, function(res) {
                const deptName = res?.data?.[firstDeptId] ?? '';
                if (deptName) {
                    departmentInput.val(deptName).show();
                    dept_id.val(firstDeptId); 
                    workCol.removeClass('col-md-4').addClass('col-md-2');
                    deptCol.show();
                } else {
                    departmentInput.hide();
                }
            });
        } else if (deptIds && clientId && meetingType  && meetingType == 2) {
            // Everyone 
            departmentInput.hide();
            workCol.removeClass('col-md-2').addClass('col-md-4');
            deptCol.hide();
            // deptIds may be "1,2,3"
            dept_id.val(deptIds ?? '');
        } else {
            departmentInput.hide();
            workCol.removeClass('col-md-2').addClass('col-md-4');
            deptCol.hide();
        }
    });
    $(document).on('change', '.reply-radio', function () {
        let taskId = $(this).closest('tr').data('task-id');
        let replyValue = $(this).val();
        let questionsRow = $(`tr.questions-row[data-task-id="${taskId}"]`);
        let switchContainer = $(this).closest('tr').find('.switch-container');
        let alternateRow = $(`tr.alternate-row[data-task-id="${taskId}"]`);
        if (replyValue === 'yes') {
            questionsRow.removeClass('hidden');
            switchContainer.addClass('hidden');
            alternateRow.addClass('hidden');
            alternateRow.find('.select-work, .place-name, .start-time-new, .end-time-new, .more-info-new').val('');
            $(`#switch_${taskId}`).prop('checked', false); // Reset switch
        } else {
            questionsRow.addClass('hidden');
            switchContainer.removeClass('hidden');
            questionsRow.find('.question-radio').prop('checked', false);
        }
    });

    $(document).on('change', '.switch-toggle', function () {
        let taskId = $(this).closest('tr').data('task-id');
        let alternateRow = $(`tr.alternate-row[data-task-id="${taskId}"]`);
        if ($(this).prop('checked')) {
            alternateRow.removeClass('hidden');
        } else {
            alternateRow.addClass('hidden');
            alternateRow.find('.select-work, .place-name, .start-time-new, .end-time-new, .more-info-new').val('');
        }
    });

    $(document).on('input', '.reply-input', function () {
        let taskId = $(this).closest('tr').data('task-id');
        let replyValue = $(this).val().trim();
        let questionsRow = $(`tr.questions-row[data-task-id="${taskId}"]`);
        let switchContainer = $(this).closest('tr').find('.switch-container');
        if (!isNaN(replyValue) && parseFloat(replyValue) > 0) {
            questionsRow.removeClass('hidden');
            switchContainer.addClass('hidden'); 
        } else if (!isNaN(replyValue) && parseFloat(replyValue) === 0) {
            questionsRow.addClass('hidden');
            switchContainer.removeClass('hidden'); 
        } else {
            questionsRow.addClass('hidden');
            questionsRow.find('.question-radio').prop('checked', false);
            switchContainer.addClass('hidden'); 
        }
    });

    $(document).on('input', '.total-input, .get-input', function () {
        let taskId = $(this).closest('tr').data('task-id');
        let row = $(this).closest('tr');
        let total = row.find('.total-input').val().trim();
        let get = row.find('.get-input').val().trim();
        let questionsRow = $(`tr.questions-row[data-task-id="${taskId}"]`);
        if (!isNaN(total) && parseFloat(total) > 0 && !isNaN(get) && parseFloat(get) > 0) {
            questionsRow.removeClass('hidden');
        } else {
            questionsRow.addClass('hidden');
            questionsRow.find('.question-radio').prop('checked', false);
        }
    });
    $(document).on('input', '.get-input', function () {
        let replyValue = $(this).val().trim();
        let switchContainer = $(this).closest('tr').find('.switch-container');
        if (!isNaN(replyValue) && parseFloat(replyValue) === 0) {
            switchContainer.removeClass('hidden'); 
        }
    });    

    $(document).on('click', '.save-all-btn', function () {
    let tasksMap = new Map(); // Use Map to ensure unique task_id
    let hasError = false;
    $('.reply-error, .error-message-total, .error-message-get, .error-message-more-info, .error-message-reply, [class*="error-message-question"], [class*="error-message-select-work"], [class*="error-message-place-name"] , .error-message-attendance').hide().text('');
    let attendanceValue = null;
    $('#tasks-body tr[data-task-id]').each(function () {
        let row = $(this);
        let taskId = row.data('task-id');
        console.log(taskId);
        let replyOption = row.data('reply-option');
        //code for attendace implementation
        let attendance = row.find('.attendance-radio:checked, .task-attendance-radio:checked');
        let reason = row.find('.reason-input').val() || '';
        let task_selected_hd_id = row.find('.task_selected_hd_id').val();
        // Case 1: Normal attendance
        if (row.find('.attendance-radio').length > 0 && replyOption !== 2 && replyOption !== 3) {
            if (attendance.length === 0) {
                hasError = true;
                row.find('.error-message-attendance').text('Please mark attendance').show();
                return;
            }
            attendanceValue = attendance.val();

            if (attendanceValue === 'no') {
                if (!reason || reason.trim() === '') {
                    hasError = true;
                    row.find('.error-message-attendance').text('Reason is required').show();
                    return;
                }
            }
        }
        // Case 2: Task attendance (just required to pick yes/no, no reason check)
        if (row.find('.task-attendance-radio').length > 0 && replyOption !== 2 && replyOption !== 3) {
            if (attendance.length === 0 && attendance.val() === 'yes') {
                hasError = true;
                row.find('.error-message-attendance').text('Please mark attendance').show();
                return;
            }
            attendanceValue = attendance.val(); 
        }
        // Skip if task_id already processed
        if (tasksMap.has(taskId)) {
            console.log(`Skipping duplicate task_id: ${taskId}`); // Debug log
            return;
        }

        let startTime = row.find('.start-time').val();
        let endTime = row.find('.end-time').val();
        let moreInfo = row.find('.more-info').val();
        let replyValue = null;
        let total = null;
        let get = null;
        let questions = [];
        let alternateWork = null;

        if (replyOption == 1) {
            replyValue = row.find('.reply-radio:checked').val();
            if (!replyValue) {
                row.find('.reply-error').text('Please select a reply').show();
                hasError = true;
                return;
            }
            if (replyValue) {
                replyValue = replyValue === 'yes' ? '1' : '0';
            }
            if (replyValue === '0' && row.find('.switch-toggle').prop('checked')) {
                let alternateRow = $(`tr.alternate-row[data-task-id="${taskId}"]`);
                let selectWork = alternateRow.find('.select-work').val();
                let placeName = alternateRow.find('.place-name').val().trim();
                let startTimeNew = alternateRow.find('.start-time-new').val();
                let endTimeNew = alternateRow.find('.end-time-new').val();
                let moreInfoNew = alternateRow.find('.more-info-new').val();
                let hierarchyVal = alternateRow.find('.hierarchy-select').val();
                let departmentVal = alternateRow.find('.dept-id').val();
                let isHierarchyBased = (hierarchyVal && hierarchyVal !== '') || (departmentVal && departmentVal.trim() !== '');
                if (!selectWork) {
                    alternateRow.find(`.error-message-select-work-${taskId}`).text('Please select a work').show();
                    hasError = true;
                }
                if (!isHierarchyBased && !placeName) {
                    alternateRow.find(`.error-message-place-name-${taskId}`).text('Please enter a place').show();
                    hasError = true;
                }
                if (!hasError) {
                    alternateWork = {
                        work: selectWork,
                        task_id: alternateRow.find('.select-work option:selected').data('task-id'),
                        place: placeName,
                        start_time: startTimeNew || null,
                        end_time: endTimeNew || null,
                        more_info: moreInfoNew || null,
                        task_selected_hd_id: hierarchyVal || null,
                        task_dept_id: departmentVal || null,
                    };
                }
            }
        } else if (replyOption == 2) {
            replyValue = row.find('.reply-input').val().trim();
            if (!replyValue) {
                row.find('.reply-error').text('Please enter a reply').show();
                hasError = true;
                return;
            }
            if (replyValue === '0' && row.find('.switch-toggle').prop('checked')) {
                let alternateRow = $(`tr.alternate-row[data-task-id="${taskId}"]`);
                let selectWork = alternateRow.find('.select-work').val();
                let placeName = alternateRow.find('.place-name').val().trim();
                let startTimeNew = alternateRow.find('.start-time-new').val();
                let endTimeNew = alternateRow.find('.end-time-new').val();
                let moreInfoNew = alternateRow.find('.more-info-new').val();
                let hierarchyVal = alternateRow.find('.hierarchy-select').val();
                let departmentVal = alternateRow.find('.dept-id').val();
                let isHierarchyBased = (hierarchyVal && hierarchyVal !== '') || (departmentVal && departmentVal.trim() !== '');
                if (!selectWork) {
                    alternateRow.find(`.error-message-select-work-${taskId}`).text('Please select a work').show();
                    hasError = true;
                }
                if (!isHierarchyBased && !placeName) {
                    alternateRow.find(`.error-message-place-name-${taskId}`).text('Please enter a place').show();
                    hasError = true;
                }
                if (!hasError) {
                    alternateWork = {
                        work: selectWork,
                        task_id: alternateRow.find('.select-work option:selected').data('task-id'),
                        place: placeName,
                        start_time: startTimeNew || null,
                        end_time: endTimeNew || null,
                        more_info: moreInfoNew || null,
                        task_selected_hd_id: hierarchyVal || null,
                        task_dept_id: departmentVal || null,
                    };
                }
            }
        } else if (replyOption == 3) {
            total = row.find('.total-input').val().trim();
            get = row.find('.get-input').val().trim();
            if (!total || isNaN(total) || parseFloat(total) <= 0) {
                row.find('.error-message-total').text('Total is required and must be a positive number').show();
                hasError = true;
                return;
            }
            if (!get || isNaN(get) || parseFloat(get) < 0) {
                row.find('.error-message-get').text('Get is required and must be a non-negative number').show();
                hasError = true;
                return;
            }
            if (parseFloat(get) > parseFloat(total)) {
                row.find('.error-message-get').text('Get cannot exceed Total').show();
                hasError = true;
                return;
            }
            total = parseFloat(total);
            get = parseFloat(get);
            if (get === 0 && row.find('.switch-toggle').prop('checked')) {
                let alternateRow = $(`tr.alternate-row[data-task-id="${taskId}"]`);
                let selectWork = alternateRow.find('.select-work').val();
                let placeName = alternateRow.find('.place-name').val().trim();
                let startTimeNew = alternateRow.find('.start-time-new').val();
                let endTimeNew = alternateRow.find('.end-time-new').val();
                let moreInfoNew = alternateRow.find('.more-info-new').val();
                let hierarchyVal = alternateRow.find('.hierarchy-select').val();
                let departmentVal = alternateRow.find('.dept-id').val();
                let isHierarchyBased = (hierarchyVal && hierarchyVal !== '') || (departmentVal && departmentVal.trim() !== '');
                if (!selectWork) {
                    alternateRow.find(`.error-message-select-work-${taskId}`).text('Please select a work').show();
                    hasError = true;
                }
                if (!isHierarchyBased && !placeName) {
                    alternateRow.find(`.error-message-place-name-${taskId}`).text('Please enter a place').show();
                    hasError = true;
                }
                if (!hasError) {
                    alternateWork = {
                        work: selectWork,
                        task_id: alternateRow.find('.select-work option:selected').data('task-id'),
                        place: placeName,
                        start_time: startTimeNew || null,
                        end_time: endTimeNew || null,
                        more_info: moreInfoNew || null,
                        task_selected_hd_id: hierarchyVal || null,
                        task_dept_id: departmentVal || null,
                    };
                }
            }
        }

        let showQuestions = false;
        if (replyOption == 1 && replyValue === '1') {
            showQuestions = true;
        } else if (replyOption == 2 && !isNaN(replyValue) && parseFloat(replyValue) > 0) {
            showQuestions = true;
        } else if (replyOption == 3 && !isNaN(total) && total > 0 && !isNaN(get) && get > 0) {
            showQuestions = true;
        }

        if (showQuestions) {
            let questionRow = $(`tr.questions-row[data-task-id="${taskId}"]`);
            questionRow.find('.question-radio:checked').each(function () {
                let name = $(this).attr('name');
                let qIndex = parseInt(name.split('_')[2]);
                let answer = $(this).val();
                questions.push({
                    question_index: qIndex,
                    answer: answer
                });
            });

            questionRow.find('.questions-list li').each(function (index) {
                let name = `question_${taskId}_${index}`;
                if (!questionRow.find(`input[name="${name}"]:checked`).length) {
                    questionRow.find(`.error-message-question-${taskId}-${index}`).text('Please select an answer').show();
                    hasError = true;
                }
            });
        }

        tasksMap.set(taskId, {
            task_id: taskId ?? attendance.data('mashwara-id'),
            start_time: startTime || null,
            end_time: endTime || null,
            more_info: moreInfo || null,
            reply_value: replyValue,
            total: total,
            get: get,
            questions: questions,
            alternate_work: alternateWork,
            madni_mashwara_id: attendance.length ? attendance.data('mashwara-id') : null,
            hierarchy_detail_id : attendance.length ? attendance.data('hierarchy-detail-id') : null,
            attendance_status: attendance.length ? (attendance.val() === 'yes' ? 1 : 0) : null,
            attendance_reason: (attendance.length && attendance.val() === 'no') ? reason : null,
            task_selected_hd_id: task_selected_hd_id.length ? task_selected_hd_id : null,
        });
    });
    if (hasError) {
        return;
    }

    let tasks = Array.from(tasksMap.values());
    console.log('Final tasks payload:', tasks); // Debug log

    $.ajax({
        url: updateTasksUrl,
        method: 'POST',
        data: {
            tasks: tasks,
            _token: csrfToken
        },
        success: function (res) {
            console.log(res);
            if (res.success) {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer);
                        toast.addEventListener('mouseleave', Swal.resumeTimer);
                    }
                });
                Toast.fire({
                    icon: 'success',
                    title: res.message || 'All tasks updated successfully!'
                });
                loadTasks(selectedDate);
            } else {
                Swal.fire({
                    title: 'Error',
                    text: res.message || 'Failed to update tasks',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    buttonsStyling: false,
                    customClass: {
                        confirmButton: 'btn btn-primary b-r-22'
                    }
                });
            }
        },
        error: function (xhr) {
            $('.error-message-more-info, .error-message-reply, .error-message-total, .error-message-get, [class*="error-message-question"], [class*="error-message-select-work"], [class*="error-message-place-name"]').hide().text('');
            if (xhr.responseJSON && xhr.responseJSON.errors) {
                let errors = xhr.responseJSON.errors;
                Object.keys(errors).forEach(function (taskId) {
                    let taskErrors = errors[taskId];
                    let row = $(`tr[data-task-id="${taskId}"]`);
                    if (taskErrors.start_time) {
                        row.find('.error-message-start-time').text(taskErrors.start_time).show();
                    }
                    if (taskErrors.end_time) {
                        row.find('.error-message-end-time').text(taskErrors.end_time).show();
                    }
                    if (taskErrors.more_info) {
                        row.find('.error-message-more-info').text(taskErrors.more_info).show();
                    }
                    if (taskErrors.reply_value) {
                        row.find('.error-message-reply').text(taskErrors.reply_value).show();
                    }
                    if (taskErrors.total) {
                        row.find('.error-message-total').text(taskErrors.total).show();
                    }
                    if (taskErrors.get) {
                        row.find('.error-message-get').text(taskErrors.get).show();
                    }
                    if (taskErrors.questions) {
                        Object.keys(taskErrors.questions).forEach(function (qIndex) {
                            $(`tr .error-message-question-${taskId}-${qIndex}`).text(taskErrors.questions[qIndex]).show();
                        });
                    }
                    if (taskErrors.alternate_work) {
                        let alternateRow = $(`tr.alternate-row[data-task-id="${taskId}"]`);
                        if (taskErrors.alternate_work.work) {
                            alternateRow.find(`.error-message-select-work-${taskId}`).text(taskErrors.alternate_work.work).show();
                        }
                        if (taskErrors.alternate_work.place) {
                            alternateRow.find(`.error-message-place-name-${taskId}`).text(taskErrors.alternate_work.place).show();
                        }
                    }
                });
            } else {
                Swal.fire({
                    title: 'Error',
                    text: 'Failed to update tasks: ' + (xhr.responseJSON?.message || 'Unknown error'),
                    icon: 'error',
                    confirmButtonText: 'OK',
                    buttonsStyling: false,
                    customClass: {
                        confirmButton: 'btn btn-primary b-r-22'
                    }
                });
            }
        }
    });
});

    $(document).on('click', '.submit-jadwal-btn', function () {
        let dateText = $("#selected-date").text(); 
        let [year, month] = dateText.split("-");
        let yearMonth = year + '-' + month;
        Swal.fire({
            title: 'Follow',
            text: 'Stop! Please confirm your practice Jadwal. Editing will not be possible after uploading.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes',
            cancelButtonText: 'No',
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: submitUrl,
                    method: 'POST',
                    data: {
                        month: yearMonth,
                        _token: csrfToken
                    },
                    success: function (res) {
                        if (res.success) {
                            $('.jadwal-submiited-alert').removeClass('d-none');
                            $('.submitted-jadwal-msg').text('Jadwal Submitted');
                            const Toast = Swal.mixin({
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 2000,
                                timerProgressBar: true,
                                didOpen: (toast) => {
                                    toast.addEventListener('mouseenter', Swal.stopTimer);
                                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                                }
                            });
                            Toast.fire({
                                icon: 'success',
                                title: res.message || 'Practical Jadwal submitted successfully!'
                            });
                        } else {
                            Swal.fire({
                                title: res.title || 'Error',
                                text: res.message,
                                icon: 'error',
                                confirmButtonText: 'OK',
                                buttonsStyling: false,
                                customClass: {
                                    confirmButton: 'btn btn-primary b-r-22'
                                }
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            title: 'Error',
                            text: 'Failed to submit Practical Jadwal.',
                            icon: 'error',
                            confirmButtonText: 'OK',
                            buttonsStyling: false,
                            customClass: {
                                confirmButton: 'btn btn-primary b-r-22'
                            }
                        });
                    }
                });
            }
        });
    });

    $('#addTaskModal').on('show.bs.modal', function () {
        console.log('Selected date from calendar:', selectedDate);
        $('#selectedDateInput').val(selectedDate);
        console.log("Hidden input set on modal open:", $('#selectedDateInput').val());
    });
    
    $('#addTaskForm').submit(function (e) {
        e.preventDefault();

        $('#selectedDateInput').val(selectedDate);

        var valid = true;
        $('#work-error').hide();
        $('#place-error').hide();

        if ($('#work').val() === '') {
            $('#work-error').show();
            valid = false;
        }
        if ($('#place').is(':visible') && $('#place').val() === '') {
            $('#place-error').show();
            valid = false;
        } else {
            $('#place-error').hide();
        }
        if (!valid) return;

        var formData = new FormData(this);

        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                location.reload();

                if (response.success) {
                    loadTasks(selectedDate);

                    var tbody = $('.tasks-table tbody');
                    var newRow = `
                    <tr>
                        <td data-label="Work">${response.work}</td>
                        <td data-label="Place">${response.place}</td>
                        <td data-label="Start Time">${response.start_time || ''}</td>
                        <td data-label="End Time">${response.end_time || ''}</td>
                        <td data-label="More Info">${response.more_info || ''}</td>
                        <td data-label="Reply">${response.reply_value || ''}</td>
                    </tr>
                `;
                    tbody.append(newRow);
                    $('#addTaskModal').modal('hide');
                    $('#addTaskForm')[0].reset();
                    $('#task_id').val('');

                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000,
                        timerProgressBar: true,
                        didOpen: (toast) => {
                            toast.addEventListener('mouseenter', Swal.stopTimer);
                            toast.addEventListener('mouseleave', Swal.resumeTimer);
                        }
                    });
                    Toast.fire({
                        icon: 'success',
                        title: 'Task added successfully'
                    });
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: response.message || 'This task already exists for the selected date.',
                        icon: 'error',
                        confirmButtonText: 'OK',
                        buttonsStyling: false,
                        customClass: {
                            confirmButton: 'btn btn-primary b-r-22'
                        }
                    });
                }
            },
            error: function (xhr) {
                console.error('Error:', xhr.responseJSON);
                var errors = xhr.responseJSON.errors || {};

                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer);
                        toast.addEventListener('mouseleave', Swal.resumeTimer);
                    }
                });
                Toast.fire({
                    icon: 'error',
                    title: Object.values(errors)[0][0]
                });
            }
        });
    });

    // Ensure tasks load on page refresh
    loadTasks(selectedDate);
    updateNavigationButtons(); // Update button states after initial load
    $(document).on('change', '.attendance-radio, .task-attendance-radio', function () {
        let $this = $(this);
        let status        = $this.val() === "yes" ? 1 : 0;
        let reasonBox     = $this.closest('td').find('.reason-box');
    
        // For "attendance-radio"
        if ($this.hasClass('attendance-radio')) {
            if (status === 0) {
                reasonBox.removeClass('hidden');
            } else {
                reasonBox.addClass('hidden');
                reasonBox.find('.reason-input').val('');
            }
        }
    
        // For "task-attendance-radio"
        if ($this.hasClass('task-attendance-radio')) {
            if (status === 1) {
                reasonBox.addClass('hidden');
                reasonBox.find('.reason-input').val('');
            }
        }
    });
});

document.getElementById('addTaskForm').addEventListener('submit', function () {
    document.getElementById('addwork').disabled = true;
    document.getElementById('addwork').innerText = 'Submitting...';
});
