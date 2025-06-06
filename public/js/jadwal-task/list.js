$(document).ready(function () {
    var listUrl = $('#task-table').data('list-url');
    var updateUrlTemplate = $('#task-table').data('update-url');
    var viewUrlTemplate = $('#task-table').data('view-url');

    var table = $('#task-table').DataTable({
        processing: false,
        serverSide: true,
        bDestroy: true,
        ajax: {
            url: listUrl,
            error: function (xhr, error, thrown) {
                console.error('DataTables AJAX error:', xhr.responseText);
                alert('Error loading task: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        },
        columns: [
            {
                data: 'id',
                name: 'id',
                render: function (data, type, row, meta) {
                    return meta.row + 1 + meta.settings._iDisplayStart;
                }
            }, 
            { data: 'heading', name: 'heading' },
            { data: 'work_type', name: 'work_type' },
            { data: 'work_time', name: 'work_time' },
            { data: 'created_by', name: 'created_by' },
            {
                data: 'status',
                name: 'status',
                orderable: false,
                searchable: false
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            },
            { data: 'created_at', name: 'created_at' },
        ],
        columnDefs: [{
            targets: ['_all'],
            className: 'align-middle'
        }],
        dom: "lfrtip",
        initComplete: function () {
            var searchBox = $("#task-table_filter input");

            // Remove default search label
            $("#task-table_filter label").remove();

            $("#task-table_filter").html(`
                <div class="input-group" style="max-width: 300px;">
                    <input type="search" class="form-control" placeholder="Search tasks..." 
                           style="border-radius: 25px 0 0 25px;">
                    <button id="searchBtn" class="btn btn-outline-primary" 
                            style="border-radius: 0 25px 25px 0;">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            `);

            searchBox = $("#task-table_filter input");
            searchBox.off();

            $("#searchBtn").on("click", function () {
                table.search(searchBox.val()).draw();
            });

            searchBox.on("keypress", function (e) {
                if (e.which === 13) {
                    table.search($(this).val()).draw();
                }
            });

            searchBox.on("search", function () {
                if ($(this).val() === "") {
                    table.search("").draw();
                }
            });

            searchBox.on("focus", function () {
                $(this).css("box-shadow", "0 0 10px rgba(255, 255, 255, 0.3)");
            }).on("blur", function () {
                $(this).css("box-shadow", "none");
            });
        }
    });

    $('#task-table').on('change', '.toggle', function () {
        var id = $(this).data('id');
        var status = $(this).is(':checked') ? 1 : 0;
        var $toggle = $(this);

        $.ajax({
            url: updateUrlTemplate.replace(':id', id),
            method: 'POST',
            data: {
                status: status,
            },
            success: function (response) {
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
                    title: response.message || 'Status updated successfully'
                });
            },
            error: function (xhr) {
                console.error('Error updating status:', xhr.responseText);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error updating status: ' + (xhr.responseJSON?.message || 'Unknown error'),
                    confirmButtonText: 'OK'
                });
                $toggle.prop('checked', !status);
            }
        });
    });

    // Handle view button click
    $('#task-table').on('click', '.view-btn', function () {
        var id = $(this).data('id');
        var viewUrl = viewUrlTemplate.replace(':id', id);

        $.ajax({
            url: viewUrl,
            method: 'GET',
            success: function (response) {
                if (response.success) {
                    var task = response.data;
                    $('#heading').text(task.heading);
                    $('#work-type').text(task.work_type);
                    $('#task-level').text(task.level_task);
                    $('#meeting-type').text(task.meeting_type);
                    $('#work-time').text(task.work_time);
                    $('#reply-option').text(task.reply_option);
                    $('#target').text(task.target);
                    $('#duration').text(task.duration);
                    $('#travel-expense').text(task.travel_expenses);
                    $('#numbering-formula').text(task.numbering_formula);
    
                    var pointSettings = task.point_settings || [];
                    var pointSettingItems = pointSettings.length ? pointSettings.map(setting => `
                        <div class="list-group-item">
                            ${setting.start} to ${setting.end} = ${setting.number} (${setting.status})
                        </div>
                    `).join('') : `
                        <div class="list-group-item text-center text-muted">
                            No data available
                        </div>
                    `;
                    
                    $('#point-settings').html(pointSettingItems);
                    $('#showTaskDetail').modal('show');
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function (xhr) {
                console.error('Error fetching task details:', xhr.responseText);
                alert('Error fetching task details: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        });
    });
});