$(document).ready(function () {
    $('#role-table').DataTable({
        processing: true,
        processing: true,
        serverSide: true,
        bDestroy: true,
        ajax: '/roles',
        columns: [{
            data: 'id',
            name: 'roles.id'
        },
        {
            data: 'name',
            name: 'roles.name'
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
