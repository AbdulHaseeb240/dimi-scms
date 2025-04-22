$(document).ready(function () {
    $('#permission-table').DataTable({
        processing: true,
        serverSide: true,
        processing: true,        
        bDestroy: true,

        ajax: '/permissions',
        columns: [{
            data: 'id',
            name: 'id'
        },
        {
            data: 'name',
            name: 'name'
        },
        {
            data: 'action',  // Action column for edit/delete buttons
            name: 'action',
            orderable: false,  // Make sure this column is not sortable
            searchable: false  // Prevent search functionality for action column
        }
        ]
    });
});
