$(document).ready(function () {
    var table = $('#users-table').DataTable({
        processing: false,
        processing: true,
        serverSide: true,
        bDestroy: true,
        ajax: '/user_list',  // Your route to fetch users
        columns: [
            { data: 'id', name: 'users.id' },
            { data: 'account_title', name: 'users.account_title' },
            { data: 'username', name: 'users.username' },
            { data: 'role_name', name: 'roles.name' },
            { data: 'province_title', name: 'users.province_title' },
            { data: 'division_title', name: 'users.division_title' },
            { data: 'district_title', name: 'users.district_title' },
            { data: 'tehsil_title', name: 'users.tehsil_title' },
            { data: 'city_title', name: 'users.city_title' },
            { data: 'is_enable', name: 'users.is_enable' },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ]
    });

    // Handle delete button click
    $('#users-table').on('click', '.delete-btn', function () {
        var userId = $(this).data('id');

        // Show a confirmation dialog before deleting
        if (confirm('Are you sure you want to delete this user?')) {
            // Make an AJAX request to delete the user
            $.ajax({
                url: '/user/delete/' + userId,  // Adjust this URL to match your delete route
                method: 'DELETE',
                success: function (response) {
                    if (response.success) {
                        alert('User deleted successfully');
                        table.ajax.reload();  // Reload DataTable to reflect the changes
                    } else {
                        alert('Error deleting user');
                    }
                },
                error: function () {
                    alert('Error occurred while deleting the user');
                }
            });
        }
    });
});
