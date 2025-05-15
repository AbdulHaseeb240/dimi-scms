$(document).ready(function () {
    $('.select-basic-multiple-four').select2({
        placeholder: "Select Jadwal Work",
        allowClear: true
    }).on('change', function () {
        let sum = 0;

        $(this).find('option:selected').each(function () {
            const dataValue = parseInt($(this).data('value')) || 0;
            sum += dataValue;
        });

        $('#selectedSum').text(sum);
        if (sum > 0) {
            $('#totalCount').css('display', 'block');
        } else {
            $('#totalCount').css('display', 'none');
        }

    });

    $('#searchForm').on('submit', function (e) {
        e.preventDefault();

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            success: function (response) {
                if (response.success) {
                    alert(response.message);
                    $('#searchForm')[0].reset();
                    $('.select-basic-multiple-four').val(null).trigger('change');
                    $('#totalCount').css('display', 'none');
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    $('#jadwalTitleError').text(errors.jadwal_title ? errors
                        .jadwal_title[0] : '');
                    $('#jadwalWorkError').text(errors.jadwal ? errors.jadwal[0] : '');
                } else {
                    alert('An error occurred: ' + xhr.responseJSON.message);
                }
            }
        });
    });
});