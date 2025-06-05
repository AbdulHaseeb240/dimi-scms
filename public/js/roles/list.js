$(document).ready(function () {
    var table = $('#role-table').DataTable({
        processing: true,
        serverSide: true,
        bDestroy: true,
        ajax: '/roles',
        dom: 'lfrtip', // "f" = search box dikhana
        columns: [
            {
                data: null,
                name: 'serial',
                orderable: false,
                searchable: false,
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {
                data: 'name',
                name: 'roles.name'
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ],
        initComplete: function () {
            // Default search input ko select karo
            var searchBox = $('#role-table_filter input');

            // Search box ke baad button add karo
            $('#role-table_filter').append(
                `<button id="searchBtn" class="btn btn-outline-primary b-r-22" style="margin-left: 8px;">Search</button>`
            );

            // Default search disable karo (Enter key se)
            searchBox.off();

            // Button click par search trigger karo
            $('#searchBtn').on('click', function () {
                table.search(searchBox.val()).draw();
            });
        }
    });
});
