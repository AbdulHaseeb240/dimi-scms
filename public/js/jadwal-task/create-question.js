$(document).ready(function() {
    const $form = $('#questionForm');
    const $button = $form.find('button[type="submit"]');
    const $questionInput = $('#validationCustom01');
    const $clientError = $questionInput.siblings('.client-error');
    const $serverError = $questionInput.siblings('.server-error');

    $form.on('submit', async function(e) {
        e.preventDefault();

        // Clear previous errors
        $questionInput.removeClass('is-invalid');
        $clientError.hide();
        $serverError.empty();

        // Check client-side validation (empty input only)
        if (!$form[0].checkValidity()) {
            $questionInput.addClass('is-invalid');
            $clientError.show();
            $form[0].reportValidity();
            return;
        }

        $button.prop('disabled', true);
        $button.html('Saving...');

        try {
            const response = await $.ajax({
                url: $form.attr('action'),
                type: $form.attr('method'),
                data: new FormData($form[0]),
                processData: false,
                contentType: false
            });

            $button.html('Saved');

            // Show SweetAlert2 toast
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 1000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });

            Toast.fire({
                icon: 'success',
                title: response.message || 'Question added successfully!'
            });

            // Redirect after toast
            setTimeout(() => {
                window.location.href = response.redirect || '/question';
            }, 1000);

        } catch (error) {
            $button.prop('disabled', false);
            $button.html('Save');

            if (error.status === 422) {
                const errors = error.responseJSON.errors;
                if (errors.question) {
                    $questionInput.addClass('is-invalid');
                    $serverError.html('<span style="font-size: small; color: #F00AC8;">' + errors.question[0] + '</span>');
                }
            } else {
                console.error('Error:', error.responseText);
                alert('Something went wrong');
            }
        }
    });
});