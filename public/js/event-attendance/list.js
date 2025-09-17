$(document).ready(function () {
    let table = $('#attendanceTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: ajaxUrl,
            error: function (xhr, error, thrown) {
                console.error('DataTable AJAX error:', {
                    status: xhr.status,
                    response: xhr.responseText,
                    error: error,
                    thrown: thrown
                });
                let message = 'Failed to load data. Please try again or check server logs.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = 'Failed to load data: ' + xhr.responseJSON.message;
                }
                toastr.error(message);
            }
        },
        rowId: 'responsibility_id',
        order: [[0, 'asc']],
        columnDefs: [
            {
                targets: [1, 2, 3, 4, 5],
                orderable: false
            }
        ],
        columns: [
            {
                data: 'row_index',
                render: (data, type, row) => {
                    return data;
                }
            },
            {
                data: "placement_profile_name"
            },
            { data: "responsibility_name" },
            { data: "level_name" },
            {
                data: "responsibility_id",
                render: (data, type, row) => {
                    let baseUrl = window.location.origin;
                    let eventAttendanceUrl = `${baseUrl}/event-attendance/${mashwaraId}/${row.responsibility_id}/scan`;
                    return `<img style="height:90px;" 
                 src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=${eventAttendanceUrl}" 
                 title="Qr Code" />`;
                }
            },
            {
                data: "attendance_status",
                render: function (data, type, row) {
                    if (data === null) {
                        return `
                            <label><input type="radio" name="attendance_${row.responsibility_id}" value="yes"> Yes</label>
                            <label><input type="radio" name="attendance_${row.responsibility_id}" value="no"> No</label>
                        `;
                    } else {
                        return data == 1 ? 'Yes' : `No (${row.clarification || ''})`;
                    }
                }
            }
        ]
    });

    // Event for radio change
    $('body').on('change', 'input[name^="attendance_"]', function () {
        let value = $(this).val();
        let tr = $(this).closest('tr');
        let row = table.row(tr);
        let rdata = row.data();
        let respId = rdata.responsibility_id;
        let attCell = $(table.cell(tr, 5).node());

        if (value === 'yes') {
            $.ajax({
                url: '/event-attendance/update-attendance',
                method: 'POST',
                data: {
                    _token: _token,
                    madani_mashwara_id: mashwaraId,
                    responsibility_id: respId,
                    status: 1,
                    reason: ''
                },
                beforeSend: function () {
                    console.log('Sending AJAX for Yes:', {
                        _token: _token,
                        madani_mashwara_id: mashwaraId,
                        responsibility_id: respId,
                        status: 1
                    });
                },
                success: function (res) {
                    console.log('Success Response:', res);
                    if (res.success) {
                        rdata.attendance_status = 1;
                        rdata.clarification = '';
                        row.data(rdata).draw(false);
                        toastr.success(res.message || 'Attendance saved successfully');
                    } else {
                        toastr.error(res.message || 'Error saving attendance');
                    }
                },
                error: function (xhr) {
                    console.log('AJAX Error:', xhr.responseText, xhr.status);
                    toastr.error('Error saving attendance: ' + (xhr.responseJSON?.message || 'Server error'));
                }
            });
        } else if (value === 'no') {
            attCell.html(`
                <textarea id="reason_${respId}" rows="2" class="form-control" placeholder="Enter reason"></textarea>
                <button class="btn btn-outline-primary mt-1 save-reason" data-resp-id="${respId}">Save</button>
            `);
        }
    });

    $('body').on('click', '.save-reason', function () {
        let respId = $(this).data('resp-id');
        let reason = $('#reason_' + respId).val().trim();
        if (!reason) {
            toastr.error('Please enter a reason!');
            return;
        }
        let tr = $(this).closest('tr');
        let row = table.row(tr);
        let rdata = row.data();

        $.ajax({
            url: '/event-attendance/update-attendance',
            method: 'POST',
            data: {
                _token: _token,
                madani_mashwara_id: mashwaraId,
                responsibility_id: respId,
                status: 0,
                reason: reason
            },
            beforeSend: function () {
                console.log('Sending AJAX for No:', {
                    _token: _token,
                    madani_mashwara_id: mashwaraId,
                    responsibility_id: respId,
                    status: 0,
                    reason: reason
                });
            },
            success: function (res) {
                console.log('Success Response:', res);
                if (res.success) {
                    rdata.attendance_status = 0;
                    rdata.clarification = reason;
                    row.data(rdata).draw(false);
                    toastr.success(res.message || 'Attendance saved successfully');
                } else {
                    toastr.error(res.message || 'Error saving attendance');
                }
            },
            error: function (xhr) {
                console.log('AJAX Error:', xhr.responseText, xhr.status);
                toastr.error('Error saving attendance: ' + (xhr.responseJSON?.message || 'Server error'));
            }
        });
    });
});