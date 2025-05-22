$(document).ready(function () {
    let rowIndex = $('.language-message-row').length > 0 ? $('.language-message-row').length : 1;

    function toggleRowElements($row) {
        const $language = $row.find('.language-selection');
        const $textarea = $row.find('.message-textarea');
        const $removeBtn = $row.find('.remove-row');

        if ($language.val()) {
            $textarea.show();
            $removeBtn.show();
        } else {
            $textarea.hide();
            $removeBtn.hide();
        }
    }

    $('.language-message-row').each(function () {
        toggleRowElements($(this));
    });

    $(document).on('change', '.language-selection', function () {
        toggleRowElements($(this).closest('.language-message-row'));
    });

    $('.add-more').click(function () {
        const newRow = `
            <div class="language-message-row row mt-5" data-index="${rowIndex}">
                <div class="col-md-3">
                    <label class="form-label" for="language_selection_${rowIndex}">Language:</label>
                    <select name="messages[${rowIndex}][language]" id="language_selection_${rowIndex}"
                        class="form-select language-selection">
                        <option value="">Select Language</option>
                        <option value="en">English</option>
                        <option value="ur">Urdu</option>
                    </select>
                    <span class="text-danger error-message" id="language_error_${rowIndex}"></span>
                </div>
                <div class="col-md-8 message-textarea" style="display: none;">
                    <label for="message_${rowIndex}" class="form-label">Message</label>
                    <textarea class="form-control" id="message_${rowIndex}" name="messages[${rowIndex}][message]"
                        placeholder="Write Your Message..." rows="4"></textarea>
                    <span class="text-danger error-message" id="message_error_${rowIndex}"></span>
                </div>
                <div class="col-md-1 align-self-end">
                    <span class="btn btn-sm btn-danger remove-row" style="display: none;">
                        <i class="ti ti-trash"></i>
                    </span>
                </div>
            </div>`;
        $('#language-message-container').append(newRow);
        toggleRowElements($('.language-message-row').last());
        rowIndex++;
    });

    $(document).on('click', '.remove-row', function () {
        if ($('.language-message-row').length > 1) {
            $(this).closest('.language-message-row').remove();
        }
    });

    $('#welcomeMessageForm').submit(function (e) {
        let isValid = true;
        const selectedLanguages = [];
        $('.error-message').text('');

        $('.language-message-row').each(function () {
            const $row = $(this);
            const $language = $row.find('.language-selection');
            const $message = $row.find('textarea');
            const languageError = $row.find('.error-message').first();
            const messageError = $row.find('.error-message').last();

            if (!$language.val()) {
                languageError.text('Please select a language.');
                isValid = false;
            } else {
                if (selectedLanguages.includes($language.val())) {
                    languageError.text('This language is already selected.');
                    isValid = false;
                } else {
                    selectedLanguages.push($language.val());
                }
            }

            if ($language.val() && !$message.val().trim()) {
                messageError.text('Message is required.');
                isValid = false;
            }
        });

        if (!isValid) {
            e.preventDefault();
        }
    });
});