$(document).ready(function () {

    $('.select-basic-multiple-four').select2({
        placeholder: "Select Jadwal Work",
        minimumInputLength: 0,
        ajax: {
            url: '/jadwal-task-search',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    q: params.term || ''
                };
            },
            processResults: function (data) {
                return {
                    results: data.map(function (item) {
                        const maxNumber = parseInt(item.number_obtain) || 0;
                        return {
                            id: item.id,
                            text: `${item.heading} (${maxNumber})`,
                            number_obtain: maxNumber
                        };
                    })
                };
            },
            cache: true
        }
    }).on('change', function () {
        let sum = 0;
        const selectedData = $(this).select2('data');
        selectedData.forEach(function (item) {
            sum += parseInt(item.number_obtain) || 0;
        });
        $('#selectedSum').text(sum);
        $('#totalCount').toggle(sum > 0);
    });
});
document.getElementById('saveForm').addEventListener('submit', function () {
    document.getElementById('saveButton').disabled = true;
    document.getElementById('saveButton').innerText = 'Submitting...';
});


