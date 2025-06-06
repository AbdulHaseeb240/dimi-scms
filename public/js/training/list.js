$(document).ready(function () {
    var table = $("#training-table").DataTable({
        processing: false,
        serverSide: true,
        bDestroy: true,
        ajax: "/training",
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
            { data: "title_en", name: "title_en", title: "Title (EN)" },
            { data: "title_ur", name: "title_ur", title: "Title (UR)" },
            { data: "link", name: "link" },
            { data: "created_date", name: "created_date" },
            { data: "created_by", name: "created_by" },
            {
                data: "status",
                name: "status",
                orderable: false,
                searchable: false,
            },
            {
                data: "action",
                name: "action",
                orderable: false,
                searchable: false,
            },
        ],
        dom: "lfrtip",
        initComplete: function () {
            var searchBox = $("#training-table_filter input");

            // Remove default search label
            $("#training-table_filter label").remove();

            $("#training-table_filter").html(`
                <div class="input-group" style="max-width: 300px;">
                    <input type="search" class="form-control" placeholder="Search trainings..." 
                           style="border-radius: 25px 0 0 25px;">
                    <button id="searchBtn" class="btn btn-outline-primary" 
                            style="border-radius: 0 25px 25px 0;">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            `);

            searchBox = $("#training-table_filter input");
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
                $(this).css("box-shadow", "0 0 10px rgba(255, 255, 255, 0.3)");
            }).on("blur", function () {
                $(this).css("box-shadow", "none");
            });
        },
        columnDefs: [
            {
                targets: ["_all"],
                className: "align-middle",
            },
        ],
    });

    // Handle toggle switch changes
    $("#training-table").on("change", ".toggle", function () {
        var id = $(this).data("id");
        var status = $(this).is(":checked") ? 1 : 0;

        $.ajax({
            url: "/training/update-status",
            method: "POST",
            data: {
                id: id,
                status: status,
            },
            success: function (response) {
                const Toast = Swal.mixin({
                    toast: true,
                    position: "top-end",
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener("mouseenter", Swal.stopTimer);
                        toast.addEventListener("mouseleave", Swal.resumeTimer);
                    },
                });

                Toast.fire({
                    icon: "success",
                    title: response.message || "Status updated successfully",
                });
            },
            error: function () {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "Error updating status",
                    confirmButtonText: "OK",
                });
                // Revert the toggle if error occurs
                $(this).prop("checked", !status);
            },
        });
    });
});