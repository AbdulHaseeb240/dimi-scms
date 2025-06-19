$(document).ready(function () {
    var table = $("#menu-table").DataTable({
        processing: false,
        serverSide: true,
        bDestroy: true,
        ajax: "/menus",
        columns: [
            { data: "title", name: "title" },
            { data: "route", name: "route" },
            { data: "permission_name", name: "permission_name" },
            { data: "parent_title", name: "parent.title" },
            { data: "icon", name: "icon" },
            {
                data: "action",
                name: "action",
                orderable: false,
                searchable: false,
            },
        ],
        dom: "lfrtip",
        initComplete: function () {
            var searchBox = $("#menu-table_filter input");

            // Remove default search label
            $("#menu-table_filter label").remove();

            // Add search input with native clear button and button with icon
            $("#menu-table_filter").html(`
                <div class="input-group" style="max-width: 300px;">
                    <input type="search" class="form-control" placeholder="Search menus..." 
                           style="border-radius: 25px 0 0 25px;">
                    <button id="searchBtn" class="btn btn-outline-primary" 
                            style="border-radius: 0 25px 25px 0;">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            `);

            // Rebind searchBox to new input
            searchBox = $("#menu-table_filter input");

            // Unbind default DataTable search
            searchBox.off();

            // Trigger search on button click
            $("#searchBtn").on("click", function () {
                table.search(searchBox.val()).draw();
            });

            // Trigger search on Enter key
            searchBox.on("keypress", function (e) {
                if (e.which === 13) {
                    table.search($(this).val()).draw();
                }
            });

            // Handle native clear button click
            searchBox.on("search", function () {
                if ($(this).val() === "") {
                    table.search("").draw();
                }
            });
            
            searchBox.on("focus", function () {
                $(this).css("box-shadow", "0 0 10px rgba(255, 255, 255, 0.3)");
            }).on("blur", function () {
                $(this).css("box-shadow", "none");
            }); 
        },
    });
});