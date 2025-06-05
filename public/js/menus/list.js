$(document).ready(function () {
    var table = $("#menu-table").DataTable({
        processing: true,
        serverSide: true,
        processing: true,
        bDestroy: true,
        ajax: "/menus",
        columns: [
            { data: "title", name: "title" },
            { data: "route", name: "route" },
            { data: "permission_name", name: "permission_name" },
            { data: "parent_title", name: "parent.title" }, // Important!
            { data: "icon", name: "icon" }, // Important!
            {
                data: "action",
                name: "action",
                orderable: false,
                searchable: false,
            },
        ],
        initComplete: function () {
            var searchBox = $("#menu-table_filter input");

            $("#menu-table_filter").append(
                `<button id="searchBtn" class="btn btn-outline-primary b-r-22" style="margin-left: 8px;">Search</button>`
            );

            searchBox.off();

            $("#searchBtn").on("click", function () {
                $("#menu-table").DataTable().search(searchBox.val()).draw();
            });
        },
    });
});
