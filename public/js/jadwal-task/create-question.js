$(document).ready(function() {
    $('#questionForm').on('submit', async function(e) {
        e.preventDefault();
        const $form = $(this);
        const $button = $form.find('button[type="submit"]');
 
        if ($form[0].checkValidity()) {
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
                window.location.href = '/question';
            } catch (error) {
                $button.html('Save');
            }
        } else {
            $form[0].reportValidity();
        }
    });
});