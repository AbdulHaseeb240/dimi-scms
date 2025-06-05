$(document).ready(function () {
    var table = $("#role-table").DataTable({
        processing: true,
        serverSide: true,
        bDestroy: true,
        ajax: "/roles",
        dom: "lfrtip", // "f" = search box dikhana
        columns: [
            {
                data: null,
                name: "serial",
                orderable: false,
                searchable: false,
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                },
            },
            {
                data: "name",
                name: "roles.name",
            },
            {
                data: "action",
                name: "action",
                orderable: false,
                searchable: false,
            },
        ],
        initComplete: function () {
            var searchBox = $("#role-table_filter input");

            $("#role-table_filter").append(
                `<button id="searchBtn" class="btn btn-outline-primary b-r-22" style="margin-left: 8px;">Search</button>`
            );

            searchBox.off();

            $("#searchBtn").on("click", function () {
                $("#role-table").DataTable().search(searchBox.val()).draw();
            });
        },
    });
});
