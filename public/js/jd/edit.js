
$(document).ready(function () {
    $('#jadwal_work').select2();

    $('.select-basic-multiple-four').select2({
        placeholder: "Select Jadwal Work",
        allowClear: true,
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
                            return {
                                id: item.id,
                                text: item.heading + ' (' + item.number_obtain + ')',
                                number_obtain: item.number_obtain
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
                data.number_obtain = $(data.element).data('number_obtain');
            }
            return data.text;
        }
    });


    // Calculate total function
    function calculateTotal() {
        let total = 0;

        // Select2 selected items ka data lo
        let selectedItems = $('.select-basic-multiple-four').select2('data');

        selectedItems.forEach(function (item) {
            let val = parseFloat(item.number_obtain) || 0;
            total += val;
        });


        console.log(total);

        $('#selectedSum').text(total);

        if (total > 0) {
            $('#totalCount').show();
        } else {
            $('#totalCount').hide();
        }
    }

    // Jab selection change ho to calculateTotal call karo
    $('.select-basic-multiple-four').on('change', calculateTotal);

    // Page load par bhi calculateTotal call karo
    $(document).ready(function () {
        calculateTotal();
    });

});


