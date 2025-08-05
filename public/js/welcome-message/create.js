
$(document).ready(function () {
    $(".language-selection").each(function () {
        setDirection($(this));
    });

    $(document).on("change", ".language-selection", function () {
        setDirection($(this));
    });

    function setDirection($select) {
        const selectedLang = ($select.val() || "").toUpperCase();
        const row = $select.closest(".language-message-row");
        const messageTextarea = row.find("textarea");

        if (selectedLang === "URD") {
            messageTextarea.css({
                direction: "rtl",
                "text-align": "right",
            });
        } else {
            messageTextarea.css({
                direction: "ltr",
                "text-align": "left",
            });
        }
    }
});
$(document).ready(function () {
    let rowCount = $('.language-message-row').length;

    function getAvailableLanguages() {
        const languages = [];
        $('.language-selection').first().find('option').each(function () {
            if ($(this).val()) {
                languages.push({
                    value: $(this).val(),
                    text: $(this).text()
                });
            }
        });
        return languages;
    }
    const availableLanguages = getAvailableLanguages();

    $('.language-message-row').each(function (index) {
        const $row = $(this);
        const $languageSelect = $row.find('.language-selection');
        const $messageField = $row.find('.message-textarea');
        const $removeBtn = $row.find('.remove-row');

        if ($languageSelect.val()) {
            $messageField.show();
            if (index > 0) {
                $removeBtn.show();
            }
        }

        $languageSelect.attr('name', `messages[${index}][language]`);
        $row.find('textarea').attr('name', `messages[${index}][message]`);
    });

    $(document).on('click', '.add-more', function () {
        let optionsHtml = '<option value="">Select Language</option>';
        availableLanguages.forEach(lang => {
            optionsHtml += `<option value="${lang.value}">${lang.text}</option>`;
        });

        const newRow = `
            <div class="language-message-row row mt-3" data-index="${rowCount}">
                <div class="col-md-3">
                    <label class="form-label">Language:</label>
                    <select class="form-select language-selection">
                        ${optionsHtml}
                    </select>
                    <span class="text-danger error-message"></span>
                </div>
                <div class="col-md-8 message-textarea" style="display:none;">
                    <label class="form-label">Message</label>
                    <textarea class="form-control" rows="4" placeholder="Write message here..."></textarea>
                    <span class="text-danger error-message"></span>
                </div>
                <div class="col-md-1 align-self-end">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-row" style="display:none;">
                        <i class="ti ti-trash"></i>
                    </button>
                </div>
            </div>`;

        $('#language-message-container').append(newRow);

        const $newRow = $('#language-message-container').children().last();
        $newRow.find('.language-selection').attr('name', `messages[${rowCount}][language]`);
        $newRow.find('textarea').attr('name', `messages[${rowCount}][message]`);

        rowCount++;
    });

    $(document).on('change', '.language-selection', function () {
        const $row = $(this).closest('.language-message-row');
        const $messageField = $row.find('.message-textarea');
        const $removeBtn = $row.find('.remove-row');
        const hasSelection = $(this).val() !== '';

        $messageField.toggle(hasSelection);
        if ($row.index() > 0) {
            $removeBtn.toggle(hasSelection);
        }
    });

    $(document).on('click', '.remove-row', function () {
        if ($('.language-message-row').length > 1) {
            $(this).closest('.language-message-row').remove();
            $('.language-message-row').each(function (index) {
                $(this).find('.language-selection').attr('name', `messages[${index}][language]`);
                $(this).find('textarea').attr('name', `messages[${index}][message]`);
            });
            rowCount = $('.language-message-row').length;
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

            if (!$language.val()) {
                $row.find('.error-message').first().text('Please select a language');
                isValid = false;
            } else if (selectedLanguages.includes($language.val())) {
                $row.find('.error-message').first().text('Language already selected');
                isValid = false;
            } else {
                selectedLanguages.push($language.val());
            }

            if ($language.val() && !$message.val().trim()) {
                $row.find('.error-message').last().text('Message is required');
                isValid = false;
            }
        });

        if (!isValid) {
            e.preventDefault();
        }
    });
});

document.getElementById('welcomeMessageForm').addEventListener('submit', function () {
    document.getElementById('saveButton').disabled = true;
    document.getElementById('saveButton').innerText = 'Submitting...';
});
