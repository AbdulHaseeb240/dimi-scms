$(document).ready(function () {
    $('#header_role_id').on('change', function () {
        const selected = $('#header_role_id option:selected');

        const formData = {
            role_id: $('#header_role_id').val(),
            org_hier_level_id: selected.data('org-hier-level-id'),
            client_id: selected.data('client-id'),
            country_id: selected.data('country-id'),
            user_type: selected.data('user-type'),
            user_dept_id: selected.data('user-dept-id')
        };


        $.ajax({
            url: '/select-role',
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.status === 'success') {
                    window.location.href = response.redirect_url;
                }
            },
            error: function (xhr) {
                console.error(xhr.responseText);
            }
        });
    });

    // $.ajax({
    //     url: '/check-keycloak-session',
    //     method: 'GET',
    //     success: function (response) {
    //         // Session is valid
    //         console.log('Keycloak session valid');
    //     },
    //     error: function (xhr) {
    //         if (xhr.status === 401) {
    //             // Keycloak session expired, log out from Laravel too
    //             window.location.href = '/logout';
    //         }
    //     }
    // });
    // Role Change AJAX Request
    $('#changeRole').on('change', function () {
        const roleId = $(this).val();

        $.ajax({
            url: '/switch-role',
            method: 'POST',
            data: {
                role_id: roleId,
                _token: _token
            },
            success: function () {
                location.href = '/dashboard';
            },
            error: function () {
                alert('Error occurred while changing the user role');
            }
        });
    });

    // SweetAlert Toast Notifications
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });

    // Show toast if any message is available
    if (window.successMessage) {
        Toast.fire({ icon: 'success', title: window.successMessage });
    }

    if (window.errorMessage) {
        Toast.fire({ icon: 'error', title: window.errorMessage });
    }

    if (window.warningMessage) {
        Toast.fire({ icon: 'warning', title: window.warningMessage });
    }
});

// Global AJAX loader visibility
$(document).ajaxStart(function () {
    $('#loader').show(); // Show loader on any AJAX start
});

$(document).ajaxStop(function () {
    $('#loader').hide(); // Hide loader when all AJAX complete
});
document.addEventListener('input', function (e) {
    if (e.target.classList.contains('max-length-255')) {
        const remaining = 255 - e.target.value.length;
        const counter = e.target.nextElementSibling;
        if (counter && counter.classList.contains('char-count')) {
            counter.textContent = `${remaining} characters remaining`;
        }
    }
});
