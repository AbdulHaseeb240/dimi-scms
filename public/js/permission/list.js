$(document).ready(function () {
  var table =  $("#permission-table").DataTable({
        processing: true,
        serverSide: true,
        processing: true,
        bDestroy: true,

        ajax: "/permissions",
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
                name: "name",
            },
            {
                data: "action", // Action column for edit/delete buttons
                name: "action",
                orderable: false, // Make sure this column is not sortable
                searchable: false, // Prevent search functionality for action column
            },
        ],
        initComplete: function () {
            var searchBox = $("#permission-table_filter input");

            $("#permission-table_filter").append(
                `<button id="searchBtn" class="btn btn-outline-primary b-r-22" style="margin-left: 8px;">Search</button>`
            );

            searchBox.off();

            $("#searchBtn").on("click", function () {
                $("#permission-table").DataTable().search(searchBox.val()).draw();
            });
        },
    });
});
