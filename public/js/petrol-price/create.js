$(document).ready(function () {
    $('#month-select').on('change', function () {
        const selectedMonth = $(this).val();

        $.ajax({
            url: "/petrol-price/create",
            type: 'GET',
            data: {
                selected_month: selectedMonth,
                ajax: true
            },
            success: function (response) {
                // Update form content
                $('#price-form-content').html(response.html);
                // Update hidden input for selected_month
                $('input[name="selected_month"]').val(selectedMonth);
            },
            error: function (xhr) {
                console.error('Error:', xhr.responseText);
                alert('something went wrong');
            }
        });
    });
});
