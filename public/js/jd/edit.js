$(document).ready(function () {
    const $select = $('.select-basic-multiple-four').select2({
        placeholder: "Select Jadwal Work",
        allowClear: true
    });

    function calculateSum() {
        let sum = 0;
        $select.find('option:selected').each(function () {
            const dataValue = parseInt($(this).data('value')) || 0;
            sum += dataValue;
        });

        $('#selectedSum').text(sum);
        if (sum > 0) {
            $('#totalCount').css('display', 'block');
        } else {
            $('#totalCount').css('display', 'none');
        }
    }
    $select.on('change', function () {
        calculateSum();
    });

    calculateSum();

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
                if (xhr.status === 428) {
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