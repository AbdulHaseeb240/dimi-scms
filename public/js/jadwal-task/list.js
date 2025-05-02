$(document).ready(function () {
   
    var listUrl = $('#task-table').data('list-url');
    var updateUrlTemplate = $('#task-table').data('update-url');

    var table = $('#task-table').DataTable({
        processing: true,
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
            { data: 'id', name: 'id' },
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
        ],
        columnDefs: [{
            targets: ['_all'],
            className: 'align-middle'
        }]
    });

    // Handle toggle switch changes
    $('#task-table').on('change', '.toggle', function () {
        var id = $(this).data('id');
        var status = $(this).is(':checked') ? 1 : 0;
        var $toggle = $(this);

        $.ajax({
            url: updateUrlTemplate.replace(':id', id),
            method: 'POST',
            data: {
                status: status
            },
            success: function (response) {
                alert(response.message || 'Status updated successfully');
            },
            error: function (xhr) {
                console.error('Error updating status:', xhr.responseText);
                alert('Error updating status: ' + (xhr.responseJSON?.message || 'Unknown error'));
                // Revert the toggle if error occurs
                $toggle.prop('checked', !status);
            }
        });
    });
});