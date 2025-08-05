$(document).ready(function () {
    var listUrl = $("#jadwal-permission-table").data("list-url");
    var viewUrlTemplate = $("#jadwal-permission-table").data("view-url");

    var table = $("#jadwal-permission-table").DataTable({
        processing: false,
        serverSide: true,
        bDestroy: true,
        stateSave: true,
        searching: false,
        ajax: {
            url: listUrl,
            error: function (xhr, error, thrown) {
                console.error("DataTables AJAX error:", xhr.responseText);
                alert(
                    "Error loading data: " +
                        (xhr.responseJSON?.message || "Unknown error")
                );
            },
        },
        columns: [
            {
                data: "id",
                name: "id",
                render: function (data, type, row, meta) {
                    return meta.row + 1 + meta.settings._iDisplayStart;
                },
            },
            { data: "department_id", name: "department_id" },
            { data: "pms_country_id", name: "pms_country_id" },
            { data: "client_id", name: "client_id" },
            { data: "level", name: "level" },
            { data: "ad_month", name: "ad_month" },
            { data: "ad_year", name: "ad_year" },
            { data: "jadwal_permission", name: "jadwal_permission" },
            {
                data: "action",
                name: "action",
                orderable: false,
                searchable: false,
            },
            { data: "created_at", name: "created_at" },
        ],
        initComplete: function () {
            var searchBox = $("#jadwal-permission-table_filter input");

            $("#jadwal-permission-table_filter").append(
                `<button id="searchBtn" class="btn btn-outline-primary b-r-22" style="margin-left: 8px;">Search</button>`
            );

            searchBox.off();

            $("#searchBtn").on("click", function () {
                $("#jadwal-permission-table").DataTable().search(searchBox.val()).draw();
            });
        },
        columnDefs: [
            {
                targets: ["_all"],
                className: "align-middle",
            },
        ],
    });

    $("#jadwal-permission-table").on("click", ".view-btn", function () {
        var id = $(this).data("id");
        var viewUrl = viewUrlTemplate.replace(":id", id);

        $.ajax({
            url: viewUrl,
            method: "GET",
            success: function (response) {
                if (response.success) {
                    var permission = response.data;
                    $("#hierarchy").text(permission.hierarchy || "");

                    if (permission.reason && permission.reason.trim() !== "") {
                        $("#reason")
                            .text(permission.reason)
                            .closest(".reason-section")
                            .show();
                    } else {
                        $("#reason").text("").closest(".reason-section").hide();
                    }

                    $("#showPermissionDetail").modal("show");
                } else {
                    alert("Error: " + response.message);
                }
            },
            error: function (xhr) {
                console.error(
                    "Error fetching permission details:",
                    xhr.responseText
                );
                alert(
                    "Error fetching permission details: " +
                        (xhr.responseJSON?.message || "Unknown error")
                );
            },
        });
    });
});
