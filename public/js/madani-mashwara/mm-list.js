$(document).ready(function () {
    if (!window.AppRoutes || !window.AppRoutes.madaniMashwaraIndex) {
        console.error('Configuration error: Routes not defined.');
        alert('Configuration error: Routes not defined.');
        return;
    }

    var table = $('#madanimashwara-table').DataTable({
        processing: true,
        serverSide: true,
        bDestroy: true,

        ajax: {
            url: window.AppRoutes["madaniMashwaraIndex"],
            type: 'GET',
            dataType: 'json',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        },

        columns: [
            {
                data: null,
                searchable: false,
                orderable: false,
                render: function (data, type, row, meta) {
                    return meta.row + 1 + meta.settings._iDisplayStart;
                },
                width: '5%'
            },
            { data: 'subject', name: 'subject', width: '15%' },
            { data: 'location', name: 'location', width: '15%' },
            { data: 'user_name', name: 'user_name', width: '15%' },
            { data: 'time_date', name: 'time_date', width: '15%' },
            { data: 'is_enable', name: 'is_enable', width: '15%' },

            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false,
                width: '15%'
            }
        ],

        dom: "lfrtip",
        initComplete: function () {
            $("#madanimashwara_filter").hide();
            var searchBox = $("#madanimashwara_filter input");
            $("#madanimashwara_filter label").remove();
            $("#madanimashwara_filter").html(`
                <div class="input-group" style="max-width: 300px;">
                    <input type="search" class="form-control" placeholder="Search madani mashwara..." 
                           style="border-left:none;">
                    <button id="searchBtn" class="btn btn-outline-primary" 
                            style="border-right:none;margin-left:3px;">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            `);
            searchBox = $("#madanimashwara_filter input");
            searchBox.off();
            $("#searchBtn").on("click", function () {
                console.log("Search button clicked, value:", searchBox.val());
                table.search(searchBox.val()).draw();
            });
            searchBox.on("keypress", function (e) {
                if (e.which === 13) {
                    console.log("Enter key pressed, value:", $(this).val());
                    table.search($(this).val()).draw();
                }
            });
            searchBox.on("search", function () {
                console.log("Clear button clicked, value:", $(this).val());
                if ($(this).val() === "") {
                    table.search("").draw();
                }
            });
            searchBox.on("focus", function () {
                $(this).css("box-shadow", "0 0 10px rgba(255, 255, 255, 0.3)");
            }).on("blur", function () {
                $(this).css("box-shadow", "none");
            });
            $("#madanimashwara_filter").show();
        }
    });

    // Handle toggle switch changes
    $("#madanimashwara-table").on("change", ".toggle", function () {

        var id = $(this).data("id");
        var status = $(this).is(":checked") ? 1 : 0;

        $.ajax({
            url: "/madani-mashwara/update-status",
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": window.csrfToken
            },
            data: {
                id: id,
                status: status,
                _token: window.CSRF_TOKEN,
            },
            success: function (response) {
                console.log(response);
                const Toast = Swal.mixin({
                    toast: true,
                    position: "top-end",
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener("mouseenter", Swal.stopTimer);
                        toast.addEventListener("mouseleave", Swal.resumeTimer);
                    },
                });

                Toast.fire({
                    icon: "success",
                    title: response.message || "Status updated successfully",
                });
            },
            error: function () {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "Error updating status",
                    confirmButtonText: "OK",
                });
                $(this).prop("checked", !status);
            },
        });
    });
});
