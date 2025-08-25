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
                data: "schedule_delay",
                name: null,
                render: function (data, type, row, meta) {
                    let uniqueId = 'check_' + row.id;
                    let isChecked = (parseInt(row.schedule_delay) == 1 && (row.deactivated_at == null || row.deactivated_at == "" || row.deactivated_at == "null"))
                        ? 'checked'
                        : '';

                    return `
                        <div class="card-body main-switch main-switch-color switch-unchecked switch_border">
                            <div class="switch-primary switch-unchecked-primary switch-border-primary my-3">
                                <input class="toggle m-3 check5" 
                                    data-id="${row.id}" 
                                    id="${uniqueId}" 
                                    type="checkbox" 
                                    ${isChecked}>
                                <label for="${uniqueId}"></label>
                            </div>
                        </div>
                    `;
                }
            },

            {
                data: "action",
                name: "action",
                orderable: false,
                searchable: false,
            },
        ],
        initComplete: function () {
            var searchBox = $("#users-table_filter input");

            // Remove default search label
            $("#users-table_filter label").remove();

            // Add search input with native clear button and button with icon
            $("#users-table_filter").html(`
                <div class="input-group" style="max-width: 300px;">
                    <input type="search" class="form-control" placeholder="Search users..." 
                           style="border-left:none;">
                    <button id="searchBtn" class="btn btn-outline-primary" 
                            style="border-right:none;margin-left:3px;">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            `);

            // Rebind searchBox to new input
            searchBox = $("#users-table_filter input");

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
    var keycloakTable = $("#keycloak-users-table").DataTable({
        processing: false,
        serverSide: true,
        bDestroy: true,
        searching: false,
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

let selectedRowId = null;

$('#users-table').on('change', '.toggle', function () {
    let isChecked = $(this).is(':checked');
    selectedRowId = $(this).attr('id').replace('check_', '');

    if (isChecked) {
        // Modal khol do
        $('#dateModal').modal('show');
    } else {
        let currentTime = new Date().toISOString().split('T')[0]; // sirf date bhejny k liye
        saveToggleData(selectedRowId, 0, null, currentTime);
    }
});

// Save button in modal
$('#saveDateBtn').on('click', function () {
    let chosenDate = $('#chosenDate').val();
    if (chosenDate) {
        saveToggleData(selectedRowId, 1, chosenDate, null);
        $('#dateModal').modal('hide');
    }
});

// Agar modal date select kiye bagair band hua to toggle unchecked kar do
$('#dateModal').on('hidden.bs.modal', function () {
    if (!$('#chosenDate').val()) {
        $('#check_' + selectedRowId).prop('checked', false);
    }
});

// Function to save data
function saveToggleData(rowId, status, activatedAt, deactivatedAt) {
    $.ajax({
        url: '/update-schedule-delay',
        method: 'POST',
        data: {
            id: rowId,
            status: status,
            activated_at: activatedAt,
            deactivated_at: deactivatedAt,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (res) {
            console.log("Saved:", res);
        }
    });
}
