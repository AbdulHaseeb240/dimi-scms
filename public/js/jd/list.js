$(document).ready(function () {
    $('#jadwal-table').DataTable({
        processing: true,
        serverSide: true,
        bDestroy: true,
        ajax: '/jadwal',
        columns: [
            {
                data: 'id',
                name: 'id',
                width: '5%'
            },
            {
                data: 'jadwal_title',
                name: 'jadwal_title',
                width: '15%'
            },
            {
                data: 'user_name',
                name: 'user_name',
                width: '10%'
            },
            {
                data: 'created_at',
                name: 'created_at',
                width: '10%',
                render: function (data) {
                    return new Date(data).toLocaleDateString(); // Format date
                }
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false,
                width: '10%'
            }
        ]
    });
});