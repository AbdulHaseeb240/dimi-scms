$(document).ready(function () {
    $('#changeRole').on('change', function () {
        var roleId = $(this).val();
        $.ajax({
            url: '/switch-role',
            method: 'POST',
            data: {
                "role_id": roleId,
                "_token" :_token
            },
            success: function (response) {
                location.href = '/dashboard';
            },
            error: function () {
                alert('Error occurred while changing the user role');
            }
        });
    });

});