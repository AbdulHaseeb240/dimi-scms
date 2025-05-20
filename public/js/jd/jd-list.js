$(document).ready(function () {
    // Initialize DataTable
    if (!window.AppRoutes || !window.AppRoutes.jadwalIndex || !window.AppRoutes.jadwalView) {
        console.error('Configuration error: Routes not defined.');
        alert('Configuration error: Routes not defined.');
        return;
    }

    $('#jadwal-table').DataTable({
        processing: true,
        serverSide: true,
        bDestroy: true,
        ajax: window.AppRoutes.jadwalIndex,
        columns: [
            {
                data: null,
                searchable: false,
                orderable: false,
                render: function (data, type, row, meta) {
                    return meta.row + 1 + meta.settings._iDisplayStart;
                }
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
                width: '15%'
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false,
                width: '15%'
            }
        ]
    });

    // View Button Click
    $(document).on('click', '.view-jadwal', function () {
        var jadwalId = $(this).data('id');
        console.log('View button clicked, jadwalId:', jadwalId);

        if (!jadwalId || isNaN(jadwalId)) {
            console.error('Invalid or missing jadwalId:', jadwalId);
            alert('Invalid Jadwal ID. Please try again.');
            return;
        }

        $.ajax({
            url: window.AppRoutes.jadwalView.replace(':id', jadwalId),
            method: 'GET',
            success: function (response) {
                if (response.error) {
                    alert(response.error);
                    return;
                }

                console.log('Backend Response:', response);

                var worksList = $('#modal-jadwal-works');
                worksList.empty();
                if (response.jadwal && response.jadwal.works && response.jadwal.works.length > 0) {
                    let totalNumber = 0;
                    response.jadwal.works.forEach(function (work, index) {
                        var srNo = index + 1;
                        var jadwalWork = work.heading ? work.heading : 'N/A';
                        var number = work.point && work.point.length > 0 ?
                            Math.max(...work.point.map(point => parseInt(point.number_obtain) || 0)) : 'N/A';
                        var rowTotal = (typeof number === 'number' && !isNaN(number)) ? number : 0;
                        totalNumber += rowTotal;

                        worksList.append(`
                            <tr>
                                <td>${srNo}</td>
                                <td>${jadwalWork}</td>
                                <td>${number}</td>
                            </tr>
                        `);
                    });
                    worksList.append(`
                        <tr>
                            <td></td>
                            <td><strong>Total</strong></td>
                            <td><strong>${totalNumber}</strong></td>
                        </tr>
                    `);
                } else {
                    worksList.append(`
                        <tr>
                            <td colspan="3">No jadwal works found.</td>
                        </tr>
                    `);
                }

                $('#jadwalModal').modal('show');
            },
            error: function (xhr) {
                console.error('AJAX Error:', xhr);
                var errorMessage = xhr.responseJSON && xhr.responseJSON.error ? xhr.responseJSON.error : 'Unknown error';
                alert('Error loading jadwal details: ' + errorMessage);
            }
        });
    });

    $('.btn-secondary, .close').on('click', function () {
        $('#jadwalModal').modal('hide');
    });

    $('#jadwalModal').on('hidden.bs.modal', function () {
        $('#modal-jadwal-works').empty();
    });
});