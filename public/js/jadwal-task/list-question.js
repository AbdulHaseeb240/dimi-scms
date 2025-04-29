$(document).ready(function () {
   
    var table = $('#question-table').DataTable({
        processing: true,
        serverSide: true,
        bDestroy: true,
        ajax: '/jadwal-task-list-question',
        columns: [
            {
                data: 'id',
                name: 'jadwal_questions.id'
            },
            {
                data: 'question',
                name: 'jadwal_questions.question'
            },
            {
                data: 'status',
                name: 'jadwal_questions.is_enable',
                orderable: true,
                searchable: false
            }
            
        ]
    });


    $('#question-table').on('change', '.toggle-status', function(e) {
        e.preventDefault();
        var $checkbox = $(this);
        var questionId = $checkbox.data('id');
        var isEnable = $checkbox.is(':checked') ? 1 : 0;

        $checkbox.prop('disabled', true);
        $.ajax({
            url: 'jadwal-question/toggle-status/' + questionId,
            type: 'POST',
            data: {
                is_enable: isEnable
            },
            success: function(response) {
                alert('Status updated successfully!'); // Show alert once
                $checkbox.prop('disabled', false); // Re-enable checkbox
            }
        });
    });
});