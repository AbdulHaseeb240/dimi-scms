$(document).ready(function () {
    var table = $("#users-table").DataTable({
        processing: false,
        serverSide: true,
        bDestroy: true,
        ajax: "/users", // Your route to fetch users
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
            { data: "account_title", name: "users.account_title" },
            { data: "kc_username", name: "kc_username" },
            { data: "role_name", name: "roles.name" },
            {
                data: "action",
                name: "action",
                orderable: false,
                searchable: false,
            },
        ],
        initComplete: function () {
            var searchBox = $("#users-table_filter input");

            $("#users-table_filter").append(
                `<button id="searchBtn" class="btn btn-outline-primary b-r-22" style="margin-left: 8px;">Search</button>`
            );

            searchBox.off();

            $("#searchBtn").on("click", function () {
                $("#users-table")
                    .DataTable()
                    .search(searchBox.val())
                    .draw();
            });
        },
    });
    var keycloakTable = $("#keycloak-users-table").DataTable({
        processing: true,
        serverSide: true,
        bDestroy: true,
        ajax: {
            url: "/keycloak-users-list", // Your controller URL
            type: "GET",
            data: function (d) {
                // Adding extra parameters to send in the AJAX request
                d.username = $("#username-search").val(); // Search value
            },
        },
        columns: [
            { data: "id" }, // ID column
            { data: "username" },
            {
                data: "action",
                name: "action",
                orderable: false,
                searchable: false,
            }, // Username column
        ],
    });

    // Listen for the submit button click
    $("#add-user-btn").on("click", function () {
        keycloakTable.ajax.reload(); // Reload the table with updated search query
    });

    // Handle delete button click
    $("#users-table").on("click", ".delete-btn", function () {
        var userId = $(this).data("id");

        // Show a confirmation dialog before deleting
        if (confirm("Are you sure you want to delete this user?")) {
            // Make an AJAX request to delete the user
            $.ajax({
                url: "/user/delete/" + userId, // Adjust this URL to match your delete route
                method: "DELETE",
                success: function (response) {
                    if (response.success) {
                        alert("User deleted successfully");
                        table.ajax.reload(); // Reload DataTable to reflect the changes
                    } else {
                        alert("Error deleting user");
                    }
                },
                error: function () {
                    alert("Error occurred while deleting the user");
                },
            });
        }
    });
});

$("body").on("click", ".add_to_database", function () {
    var keycloak_id = $(this).data("id");
    var username = $(this).data("username");
    Swal.fire({
        title: "Are you sure?",
        text: "You won't to Add this In your Database!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, add it!",
    }).then((result) => {
        if (result.isConfirmed) {
            // AJAX request
            $.ajax({
                url: "/keycloak-users-list/update", // Replace this with your actual route
                method: "POST",
                data: {
                    keycloak_id: keycloak_id,
                    username: username,
                    _token: $('meta[name="csrf-token"]').attr("content"), // important for Laravel
                },
                success: function (response) {
                    if (response.status === "exists") {
                        Swal.fire(
                            response.message,
                            "User is already in the database.",
                            "info"
                        );
                    } else if (response.status === "success") {
                        Swal.fire(
                            "Success!",
                            "User has been added to the database.",
                            "success"
                        );

                        // Optional: Remove row or reload table
                        // $('#user_row_' + keycloak_id).remove();
                    }
                },
                error: function (xhr) {
                    Swal.fire("Error!", "Something went wrong.", "error");
                },
            });
        }
    });
});
