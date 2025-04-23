$(document).ready(function () {

    var table = $('#training-table').DataTable({
        processing: true,
        processing: true,
        serverSide: true,
        bDestroy: true,
        ajax: '/training',
        columns: [
            { data: 'id', name: 'id' },
            { data: 'title', name: 'title' },
            { data: 'link', name: 'link' },
            { data: 'created_date', name: 'created_date' },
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
            }
        ],
        columnDefs: [{
            targets: ['_all'], // Apply to all columns
            className: 'align-middle' // For vertical alignment
        }]
    });

    // Handle toggle switch changes
    $('#training-table').on('change', '.toggle', function () {
        var id = $(this).data('id');
        var status = $(this).is(':checked') ? 1 : 0;

        $.ajax({
            url: '/training/update-status',
            method: 'POST',
            data: {
                id: id,
                status: status,
            },

            success: function (response) {
                toastr.success('Status updated successfully');
            },
            error: function () {
                toastr.error('Error updating status');
                // Revert the toggle if error occurs
                $(this).prop('checked', !status);
            }
        });
    });
});