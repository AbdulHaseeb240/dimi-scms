$(document).ready(function () {
    $('#madani-mashwara-table').DataTable({
        processing: true,
        serverSide: true,
        bDestroy: true,
        ajax: {
            url: madaniMashwaraUrl,
            type: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        },       

        columns: [
            { data: 'id', name: 'id', width: '5%' },
            { data: 'subject', name: 'subject', width: '15%' },
            { data: 'location', name: 'location', width: '15%' },
            { data: 'user_name', name: 'user_name', width: '10%' },
            { data: 'time_date', name: 'time_date', width: '15%' },
            { data: 'status', name: 'status', width: '10%' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '10%' }
        ]
    });
});
