$(document).ready(function () {
    $('#jadwal_work').select2();

    $('.select-basic-multiple-four').select2({
        placeholder: "Select Jadwal Work",
        allowClear: false,
        multiple: true,
        ajax: {
            delay: 250,
            minimumInputLength: 2,
            transport: function (params, success, failure) {
                $.ajax({
                    url: '/jadwal-task-search',
                    data: { q: params.data.term },
                    dataType: 'json',
                    success: function (data) {
                        let results = data.map(function (item) {
                            const maxNumber = parseInt(item.number_obtain) || 0;
                            return {
                                id: item.id,
                                text: `${item.heading} (${maxNumber})`,
                                number_obtain: maxNumber
                            };
                        });
                        success({ results: results });
                    },
                    error: failure
                });
            },
            cache: true
        },
        width: '100%',
        templateSelection: function (data) {
            if (!data.number_obtain && data.element) {
                data.number_obtain = parseInt($(data.element).data('number_obtain')) || 0;
            }
            return data.text || `${data.heading} (${data.number_obtain})`;
        }
    });

    function calculateTotal() {
        let total = 0;
        let selectedItems = $('.select-basic-multiple-four').select2('data');

        selectedItems.forEach(function (item) {
            let val = parseFloat(item.number_obtain) || 0;
            total += val;
        });

        console.log('Total:', total);
        $('#selectedSum').text(total);

        if (total > 0) {
            $('#totalCount').show();
        } else {
            $('#totalCount').hide();
        }
    }

    $('.select-basic-multiple-four').on('change', calculateTotal);

    calculateTotal();
});

