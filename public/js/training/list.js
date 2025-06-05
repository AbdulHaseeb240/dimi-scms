$(document).ready(function () {
    var table = $("#training-table").DataTable({
        processing: true,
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
        initComplete: function () {
            var searchBox = $("#training-table_filter input");

            $("#training-table_filter").append(
                `<button id="searchBtn" class="btn btn-outline-primary b-r-22" style="margin-left: 8px;">Search</button>`
            );

            searchBox.off();

            $("#searchBtn").on("click", function () {
                $("#training-table").DataTable().search(searchBox.val()).draw();
            });
        },
        columnDefs: [
            {
                targets: ["_all"], // Apply to all columns
                className: "align-middle", // For vertical alignment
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
