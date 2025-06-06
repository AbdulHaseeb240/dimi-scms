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
        }],
        dom: "lfrtip",
        initComplete: function () {
            var searchBox = $("#question-table_filter input");

            // Remove default search label
            $("#question-table_filter label").remove();

            $("#question-table_filter").html(`
                <div class="input-group" style="max-width: 300px;">
                    <input type="search" class="form-control" placeholder="Search questions..." 
                           style="border-radius: 25px 0 0 25px;">
                    <button id="searchBtn" class="btn btn-outline-primary" 
                            style="border-radius: 0 25px 25px 0;">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            `);

            searchBox = $("#question-table_filter input");
            searchBox.off();

            $("#searchBtn").on("click", function () {
                table.search(searchBox.val()).draw();
            });

            searchBox.on("keypress", function (e) {
                if (e.which === 13) {
                    table.search($(this).val()).draw();
                }
            });

            searchBox.on("search", function () {
                if ($(this).val() === "") {
                    table.search("").draw();
                }
            });

            searchBox.on("focus", function () {
                $(this).css("box-shadow", "0 0 10px rgba(255, 255, 255, 0.3)");
            }).on("blur", function () {
                $(this).css("box-shadow", "none");
            });
        }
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