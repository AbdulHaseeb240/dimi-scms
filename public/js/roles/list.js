$(document).ready(function () {
    var table = $("#role-table").DataTable({
        processing: false,
        serverSide: true,
        bDestroy: true,
        ajax: "/roles",
        dom: "lfrtip",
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

            // Remove default search label
            $("#role-table_filter label").remove();

            $("#role-table_filter").html(`
                <div class="d-flex justify-content-center">
                    <div class="input-group" style="max-width: 100%; width: 300px;">
                        <input type="search" class="form-control" placeholder="Search roles..."
                               style="border-left:none;">
                        <button id="searchBtn" class="btn btn-outline-primary" 
                                style="border-right:none;margin-left:3px;">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            `);
            

            searchBox = $("#role-table_filter input");// Unbind default DataTable search
            searchBox.off();

            $("#searchBtn").on("click", function () {
                table.search(searchBox.val()).draw();
            });

            searchBox.on("keypress", function (e) {
                if (e.which === 13) {
                    table.search($(this).val()).draw();
                }
            });
     
            searchBox.on("search", function () {
                if ($(this).val() === "") {
                    table.search("").draw();
                }
            });

            searchBox.on("focus", function () {
                $(this).css("box-shadow", "0 0 10px rgba(255, 255, 255, 0)");
            }).on("blur", function () {
                $(this).css("box-shadow", "none");
            });
        },
    });
});