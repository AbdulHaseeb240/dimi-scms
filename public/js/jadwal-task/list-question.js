$(document).ready(function () {
   
    var listUrl = $('#question-table').data('list-url');
    var updateUrlTemplate = $('#question-table').data('update-url');

    var table = $('#question-table').DataTable({
        processing: false,
        serverSide: true,
        bDestroy: true,
        ajax: {
            url: listUrl,
            error: function (xhr, error, thrown) {
                console.error('DataTables AJAX error:', xhr.responseText);
                alert('Error loading questions: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        },
        columns: [
            {
                data: 'id',
                name: 'id',
                render: function (data, type, row, meta) {
                  return meta.row + 1 + meta.settings._iDisplayStart;
                }
              },              
            { data: 'question', name: 'question' },
            {
                data: 'status',
                name: 'status',
                orderable: false,
                searchable: false
            },
        ],
        columnDefs: [{
            targets: ['_all'],
            className: 'align-middle'
        }]
    });

    // Handle toggle switch changes
    $('#question-table').on('change', '.toggle', function () {
        var id = $(this).data('id');
        var status = $(this).is(':checked') ? 1 : 0;
        var $toggle = $(this);

        $.ajax({
            url: updateUrlTemplate.replace(':id', id),
            method: 'POST',
            data: {
                status: status
            },
            success: function (response) {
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
            
                Toast.fire({
                    icon: 'success',
                    title: response.message || 'Status updated successfully'
                });
            },
            
            error: function (xhr) {
                console.error('Error updating status:', xhr.responseText);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error updating status: ' + (xhr.responseJSON?.message || 'Unknown error'),
                    confirmButtonText: 'OK'
                });
                // Revert the toggle if error occurs
                $toggle.prop('checked', !status);
            }
        });
    });
});