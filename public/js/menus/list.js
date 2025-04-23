$(document).ready(function () {
    $('#menu-table').DataTable({
        processing: true,
        serverSide: true,
        processing: true,
        bDestroy: true,
        ajax: '/menus',
        columns: [
            { data: 'title', name: 'title' },
            { data: 'route', name: 'route' },
            { data: 'permission_name', name: 'permission_name' },
            { data: 'parent_title', name: 'parent.title' }, // Important!
            { data: 'icon', name: 'icon' }, // Important!
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ]
    });
});
