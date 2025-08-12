$(document).ready(function () {
    // Function to initialize toggle and add-field button functionality
    function initializeButtons() {
        // Toggle button for additional fields
        $('.toggle-btn').off('click').on('click', function () {
            const $button = $(this);
            const $fieldContainer = $button.closest('.field-container');
            const $additionalFields = $fieldContainer.find('.additional-fields');
            const isVisible = $additionalFields.is(':visible');
            const date = $fieldContainer.data('date');
            const index = $fieldContainer.data('index');

            if (!isVisible) {
                $additionalFields.show().html(`
                    <div class="row g-3 additional-fields-group">
                        <div class="col-md-4">
                            <label class="form-label">Start Time</label>
                            <input class="form-control" name="start_time[${date}][${index}]" type="time">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">End Time</label>
                            <input class="form-control" name="end_time[${date}][${index}]" type="time">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">More Information</label>
                            <input class="form-control" name="more_info[${date}][${index}]" type="text" placeholder="More Information">
                        </div>
                    </div>
                `);
                $button.text('Hide More Information');
            } else {
                const $fieldsGroup = $additionalFields.find('.additional-fields-group');
                if ($fieldsGroup.length) {
                    $fieldsGroup.addClass('hiding').one('animationend', function () {
                        $additionalFields.hide().empty();
                        $button.text('More Information');
                    });
                }
            }
        });

        // Add field button for appending new field-container
        $('.add-field-btn').off('click').on('click', function () {
            const $button = $(this);
            const $dateHeader = $button.closest('.date-header');
            const $lastField = $dateHeader.next('.field-container');
            const date = $lastField.find('select[name^="work"]').attr('name').match(/\[(.*?)\]/)[1];
        
            const workOptions = window.workTypes.map(type => 
                `<option value="${type.heading}" data-id="${type.id}">${type.heading.charAt(0).toUpperCase() + type.heading.slice(1)} (Target: ${type.target})</option>`
            ).join('');
            const defaultTaskId = window.workTypes.length > 0 ? window.workTypes[0].id : ''; // Pehla id default ke liye
        
            const newIndex = $dateHeader.nextUntil('.date-header').length;
            const newField = `
                <div class="col-12 field-container mt-2 animating" data-date="${date}" data-index="${newIndex}">
                    <div class="row g-3 field-row">
                        <div class="col-md-4">
                            <select class="form-control" name="work[${date}][${newIndex}]">
                                <option value="" disabled selected>Select the work</option>
                                ${workOptions}
                            </select>
                            <input type="hidden" name="task_id[${date}][${newIndex}]" id="task_id_${date}_${newIndex}" value="${defaultTaskId}"> 
                        </div>
                        <div class="col-md-4">
                            <input class="form-control" name="place[${date}][${newIndex}]" type="text" placeholder="Enter the place">
                        </div>
                        <div class="col-md-4">
                            <button type="button" class="btn btn-outline-secondary b-r-22 toggle-btn">More Information</button>
                        </div>
                    </div>
                    <div class="additional-fields" style="display: none;"></div>
                </div>
            `;
            $dateHeader.nextUntil('.date-header').last().after(newField);
            const $newContainer = $dateHeader.nextUntil('.date-header').last().next('.field-container');
            $newContainer.one('animationend', function () {
                $(this).removeClass('animating');
            });
            initializeButtons();
        });
        $('select[name^="work"]').on('change', function () {
            const $select = $(this);
            const $taskIdInput = $select.closest('.field-row').find('input[name^="task_id"]');
            const selectedOption = $select.find('option:selected');
            const taskId = selectedOption.data('id');
            $taskIdInput.val(taskId);
            console.log('Task ID set to:', taskId); // Add this for debugging
        });
        
    }
    $(document).on('click', '.delete-entry', function () {
        const $button = $(this);
        const entryId = $button.data('id');
        const date = $button.data('date');
        const index = $button.data('index');

        Swal.fire({
            title: 'Are you sure?',
            text: "Do you really want to delete this entry?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/jadwal/delete-advance', // Adjust as per your app
                    method: 'POST',
                    data: {
                        id: entryId,
                        date: date,
                        index: index,
                        _token: window.csrfToken
                    },
                    success: function (response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Deleted!',
                                text: 'Entry deleted successfully!',
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: 'Failed!',
                                text: 'Failed to delete entry. Please try again.',
                                icon: 'error'
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error:', status, error);
                        Swal.fire({
                            title: 'Error!',
                            text: 'Error deleting entry. Please try again.',
                            icon: 'error'
                        });
                    }
                });
            }
        });
    });
    // Update save button handler to use is-invalid class
    $('#jadwalForm').on('submit', function (e) {
        e.preventDefault(); // Prevent default form submission

        let hasError = false;
        $('select[name^="work"]').each(function () {
            const $workSelect = $(this);
            const $placeInput = $workSelect.closest('.field-row').find('input[name^="place"]');
            const workValue = $workSelect.val();
            const placeValue = $placeInput.val();

            if (workValue && !placeValue) {
                hasError = true;
                $placeInput.addClass('is-invalid'); // Apply is-invalid class
                // Optional: Add a custom message near the input
                if (!$placeInput.next('.invalid-feedback').length) {
                    $placeInput.after('<div class="invalid-feedback">Please fill the place too.</div>');
                }
            } else {
                $placeInput.removeClass('is-invalid'); // Remove if valid
                $placeInput.next('.invalid-feedback').remove(); // Remove feedback if exists
            }
        });

        if (!hasError) {
            // If no errors, submit the form
            this.submit();
        }
    });

    // Initialize buttons and other logic
    initializeButtons();

    // Month selection change handler
    $('#monthSelect').on('change', function () {
        const selectedMonth = $(this).val();
        window.history.pushState({}, '', '?month=' + selectedMonth);
        $.ajax({
            url: window.jadwalGetDatesUrl,
            method: 'POST',
            data: {
                month: selectedMonth,
                _token: window.csrfToken
            },
            dataType: 'html',
            success: function (response) {
                $('#formsContainer').html(response);
                $('#jadwalForm input[name="selected_month"]').val(selectedMonth);
                initializeButtons();
            },
            error: function (xhr, status, error) {
                console.error('Error:', status, error);
                alert('Error loading dates. Please try again.');
            }
        });
    });
    
});