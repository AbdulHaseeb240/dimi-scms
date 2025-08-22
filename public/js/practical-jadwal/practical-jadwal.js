$(document).ready(function () {
    // Get Laravel values from data attributes
    const today = $('#tasks-table').data('today');
    const previousMonthStart = $('#tasks-table').data('previous-month-start');
    const getTasksUrl = $('#tasks-table').data('get-tasks-url');
    const updateTasksUrl = $('#tasks-table').data('update-tasks-url');
    const csrfToken = $('#tasks-table').data('csrf-token');

    let selectedDate = localStorage.getItem('selectedDate') || today;
    $("#selected-date").text(selectedDate);

    let datePicker = flatpickr("#selected-date", {
        dateFormat: "Y-m-d",
        defaultDate: selectedDate,
        minDate: previousMonthStart,
        maxDate: today,
        onChange: function(dates, pickedDate, instance) {
            if (dates.length > 0) {
                selectedDate = pickedDate; // Update selectedDate
                $("#selected-date").text(pickedDate);
                localStorage.setItem('selectedDate', pickedDate);
                loadTasks(pickedDate);
            }
        }
    });

    $("#selected-date").on("click", function() {
        datePicker.open();
    });

    function loadTasks(date) {
        $.ajax({
            url: getTasksUrl,
            method: 'POST',
            data: {
                date: date,
                _token: csrfToken
            },
            success: function(res) {
                if (res.success && res.tasks.length > 0) {
                    let rows = '';
                    res.tasks.forEach(function(task) {
                        let replyContent = '';
                        if (task.reply_option == 1) {
                            replyContent = `
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input f-s-18 reply-radio" id="yes_${task.id}" name="reply_${task.id}" type="radio" value="yes" ${task.reply_value === '1' ? 'checked' : ''}>
                                    <label class="form-check-label" for="yes_${task.id}">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input f-s-18 reply-radio" id="no_${task.id}" name="reply_${task.id}" type="radio" value="no" ${task.reply_value === '0' ? 'checked' : ''}>
                                    <label class="form-check-label" for="no_${task.id}">No</label>
                                </div>
                                <div class="error-message reply-error">Please select a reply</div>
                                <div class="error-message error-message-reply"></div>`;
                        } else if (task.reply_option == 2) {
                            replyContent = `
                                <input type="text" class="form-control reply-input" value="${task.reply_value || ''}" placeholder="Enter reply">
                                <div class="error-message reply-error">Please enter a reply</div>
                                <div class="error-message error-message-reply"></div>`;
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
                                </div>`;
                        }
                        rows += `
                            <tr data-task-id="${task.id}" data-reply-option="${task.reply_option}">
                                <td data-label="Work">${task.work ?? ''}</td>
                                <td data-label="Place">${task.place ?? ''}</td>
                                <td data-label="Start Time"><input type="time" class="form-control start-time" value="${task.start_time ?? ''}"></td>
                                <td data-label="End Time"><input type="time" class="form-control end-time" value="${task.end_time ?? ''}"></td>
                                <td data-label="More Info">
                                    <textarea rows="2" class="form-control more-info" placeholder="More Info">${task.more_info ?? ''}</textarea>
                                    <div class="error-message error-message-more-info"></div>
                                </td>
                                <td data-label="Reply">${replyContent}</td>
                            </tr>
                        `;
                    });
                    $('#tasks-body').html(rows);
                } else {
                    $('#tasks-body').html('<tr><td colspan="6" class="no-tasks">No advance jadwal received on this date</td></tr>');
                }
            },
            error: function() {
                $('#tasks-body').html('<tr><td colspan="6" class="no-tasks">Error loading tasks</td></tr>');
            }
        });
    }

    // Save All handler
    $(document).on('click', '.save-all-btn', function() {
        let tasks = [];
        let hasError = false;

        // Reset all error messages
        $('.reply-error').hide();

        // Collect data from all rows
        $('#tasks-body tr').each(function() {
            let row = $(this);
            let taskId = row.data('task-id');
            let replyOption = row.data('reply-option');
            let startTime = row.find('.start-time').val();
            let endTime = row.find('.end-time').val();
            let moreInfo = row.find('.more-info').val();
            let replyValue = null;
            let total = null;
            let get = null;

            // Validate reply
            if (replyOption == 1) {
                replyValue = row.find('.reply-radio:checked').val();
                if (!replyValue) {
                    row.find('.reply-error').show();
                    hasError = true;
                    return;
                }
                replyValue = replyValue === 'yes' ? '1' : '0';
            } else if (replyOption == 2) {
                replyValue = row.find('.reply-input').val().trim();
                if (!replyValue) {
                    row.find('.reply-error').show();
                    hasError = true;
                    return;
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
            }

            tasks.push({
                task_id: taskId,
                start_time: startTime,
                end_time: endTime,
                more_info: moreInfo,
                reply_value: replyValue,
                total: total,
                get: get,
            });
        });

        if (hasError) {
            return;
        }

        $.ajax({
            url: updateTasksUrl,
            method: 'POST',
            data: {
                tasks: tasks,
                _token: csrfToken
            },
            success: function(res) {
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
                    loadTasks(selectedDate); // Refresh table with current selected date
                } else {
                    alert('Error: ' + res.message);
                }
            },
            error: function(xhr) {
                $('.error-message-more-info, .error-message-reply').hide().text('');
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    let errors = xhr.responseJSON.errors;
                    Object.keys(errors).forEach(function(taskId) {
                        let taskErrors = errors[taskId];
                        let row = $(`tr[data-task-id="${taskId}"]`);
                        if (taskErrors.more_info) {
                            row.find('.error-message-more-info').text(taskErrors.more_info).show();
                        }
                        if (taskErrors.reply_value) {
                            row.find('.error-message-reply').text(taskErrors.reply_value).show();
                        }
                    });
                } else {
                    alert('Error updating tasks');
                }
            }
        });
    });

    // Initial load
    loadTasks(selectedDate);

    // Inside $(document).ready, after existing code, add this
    const submitUrl = $('#tasks-table').data('submit-url');
    const now = new Date();
    const currentMonth = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0');

    $(document).on('click', '.submit-jadwal-btn', function() {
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
                        month: currentMonth,
                        _token: csrfToken
                    },
                    success: function(res) {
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
                                title: res.message || 'Practical Jadwal submitted successfully!'
                            });
                        } else {
                            Swal.fire({
                                title: 'Incomplete Jadwal',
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
                    error: function() {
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
});