$(document).ready(function () {
    var listUrl = $("#submission-table").data("list-url");
    var table = $("#submission-table").DataTable({
        processing: false,
        serverSide: false,
        bDestroy: true,

        ajax: {
            url: listUrl,
            error: function (xhr, error, thrown) {
                console.error("DataTables AJAX error:", xhr.responseText);
                alert(
                    "Error loading submission numbers: " +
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
            { data: "year_month", name: "year_month" },
            { data: "role_selection", name: "role_selection" },

            //  names are coming from backend
            { data: "country_name", name: "country_name" },
            { data: "client_name", name: "client_name" },
            { data: "department_name", name: "department_name" },
            { data: "level_name", name: "level_name" },

            { data: "jadwal_type_name", name: "jadwal_type_name" },
            {
                data: "status",
                name: "status",
                orderable: false,
                searchable: false,
            },
            { data: "created_at", name: "created_at" },
            { data: "created_by", name: "created_by" },
            {
                data: "action",
                name: "action",
                orderable: false,
                searchable: false,
            },
        ],

        columnDefs: [
            {
                targets: ["_all"],
                className: "align-middle",
            },
        ],

        dom: "lfrtip",

        initComplete: function () {
            var searchBox = $("#submission-table_filter input");

            $("#submission-table_filter label").remove();

            $("#submission-table_filter").html(`
                <div class="input-group" style="max-width: 300px;">
                    <input type="search" class="form-control" placeholder="Search submissions..." style="border-left:none;">
                    <button id="searchBtn" class="btn btn-outline-primary" style="border-right:none;margin-left:3px;">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            `);

            searchBox = $("#submission-table_filter input");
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

            searchBox
                .on("focus", function () {
                    $(this).css(
                        "box-shadow",
                        "0 0 10px rgba(255, 255, 255, 0.3)"
                    );
                })
                .on("blur", function () {
                    $(this).css("box-shadow", "none");
                });
        },
    });
    //  View details modal
    $("#submission-table").on("click", ".view-btn", function () {
        var rowData = table.row($(this).closest("tr")).data();
        var viewUrl = $("#submission-table")
            .data("view-url")
            .replace("__ID__", rowData.id);
        // Fill modal with rowData
        $("#submission-details").html(`
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <small class="text-muted">Year - Month</small>
                                <div class="fw-semibold">${rowData.year_month}</div>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted">Role</small>
                                <div class="fw-semibold">${rowData.role_selection}</div>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted">Country</small>
                                <div class="fw-semibold">${rowData.country_name}</div>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted">Client</small>
                                <div class="fw-semibold">${rowData.client_name}</div>
                            </div>
                            ${rowData.department_name ? `
                                <div class="col-md-4">
                                    <small class="text-muted">Department</small>
                                    <div class="fw-semibold">${rowData.department_name}</div>
                                </div>
                                ` : ''}
                            <div class="col-md-4">
                                <small class="text-muted">Level</small>
                                <div class="fw-semibold">${rowData.level_name}</div>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted">Jadwal Type</small>
                                <div class="fw-semibold">${rowData.jadwal_type_name}</div>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted">Status</small>
                                <div class="fw-semibold">${rowData.status}</div>
                            </div>
                        </div>
                    </div>
                </div> 
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Point Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group" id="point-settings-container">
                            <div class="list-group-item text-center text-muted">Loading...</div>
                        </div>
                    </div>
                </div>
            `);

        // Fetch point settings via AJAX
        $.ajax({
            url: viewUrl,
            method: "GET",
            success: function (response) {
                var container = $("#point-settings-container");
                container.empty();

                if (response.success) {
                    if (response.point_settings.length) {
                        response.point_settings.forEach(function (setting) {
                            let statusBadge =
                                {
                                    1: '<span class="badge bg-success">Excellent</span>',
                                    2: '<span class="badge bg-primary">Better</span>',
                                    3: '<span class="badge bg-warning text-dark">Satisfactory</span>',
                                    4: '<span class="badge bg-danger">Weak</span>',
                                }[setting.status] ??
                                '<span class="badge bg-secondary">Unknown</span>';

                            container.append(`
                                    <div class="list-group-item">
                                        ${setting.day_from} to ${setting.day_to} = ${setting.number_obtain} ${statusBadge}
                                    </div>
                                `);
                        });
                    } else {
                        container.html(
                            '<div class="list-group-item text-center text-muted">No data available</div>'
                        );
                    }
                } else {
                    container.html(
                        '<div class="list-group-item text-center text-danger">' +
                            response.message +
                            "</div>"
                    );
                }
            },
            error: function () {
                $("#point-settings-container").html(
                    '<div class="list-group-item text-center text-danger">Error loading point settings</div>'
                );
            },
        });

        $("#submissionDetailModal").modal("show");
    });
});
