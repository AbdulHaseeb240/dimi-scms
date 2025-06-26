$(document).on("change", ".language-selection", function () {
    const selectedLang = $(this).val(); // Get selected language
    const row = $(this).closest(".language-message-row"); // Find parent row
    const titleInput = row.find("input[name='title[]']"); // Find title input in the same row
    if (selectedLang === "URD") {
        titleInput.css({
            direction: "rtl",
            "text-align": "right",
        });
    } else {
        titleInput.css({
            direction: "ltr",
            "text-align": "left",
        });
    }
});

$(document).ready(function () {
    var rowIndex =
        $(".language-message-row").length > 0
            ? $(".language-message-row").length
            : 1;

    function toggleRowElements($row) {
        const $language = $row.find(".language-selection");
        const $inputs = $row.find(".message-inputs");
        const $removeBtn = $row.find(".remove-row");

        if ($language.val()) {
            $inputs.show();
            $removeBtn.show();
        } else {
            $inputs.hide();
            $removeBtn.hide();
        }
    }

    $(".language-message-row").each(function () {
        toggleRowElements($(this));
    });

    $(document).on("change", ".language-selection", function () {
        toggleRowElements($(this).closest(".language-message-row"));
    });

    // $(".add-more").click(function () {
    //     const newRow = `
    //         <div class="language-message-row row mt-5" data-index="${rowIndex}">
    //             <div class="col-md-3">
    //                 <label class="form-label" for="language_selection_${rowIndex}">Language:</label>
    //                 <select name="language[]" id="language_selection_${rowIndex}"
    //                     class="form-select language-selection">
    //                     <option value="">Select Language</option>
    //                     <option value="en">English</option>
    //                     <option value="ur">Urdu</option>
    //                 </select>
    //                 <span class="text-danger error-message" id="language_error_${rowIndex}"></span>
    //             </div>
    //             <div class="col-md-8 message-inputs" style="display: none;">
    //                 <div class="row">
    //                     <div class="col-md-6">
    //                         <label for="title_${rowIndex}" class="form-label">Title</label>
    //                         <input type="text" class="form-control" id="title_${rowIndex}" name="title[]"
    //                             placeholder="Enter Title...">
    //                         <span class="text-danger error-message" id="title_error_${rowIndex}"></span>
    //                     </div>
    //                 </div>
    //             </div>
    //             <div class="col-md-1 align-self-end">
    //                 <span class="btn btn-sm btn-outline-danger remove-row" style="display: none;">
    //                     <i class="ti ti-trash"></i>
    //                 </span>
    //             </div>
    //         </div>`;
    //     $("#language-message-container").append(newRow);
    //     toggleRowElements($(".language-message-row").last());
    //     rowIndex++;
    // });


    var rowIndex = 0;

    $(".add-more").click(function () {
        const currentIndex = rowIndex + 1;

        const newRow = `
        <div class="language-message-row row mt-5" data-index="${currentIndex}">
            <div class="col-md-3">
                <label class="form-label" for="language_selection_${currentIndex}">Language:</label>
                <select name="language[]" id="language_selection_${currentIndex}"
                        class="form-select language-selection">
                    <option value="">Loading…</option>
                </select>
                <span class="text-danger error-message" id="language_error_${currentIndex}"></span>
            </div>

            <div class="col-md-8 message-inputs" style="display:none;">
                <div class="row">
                    <div class="col-md-6">
                        <label for="title_${currentIndex}" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title_${currentIndex}" name="title[]"
                               placeholder="Enter Title...">
                        <span class="text-danger error-message" id="title_error_${currentIndex}"></span>
                    </div>
                </div>
            </div>

            <div class="col-md-1 align-self-end">
                <span class="btn btn-sm btn-outline-danger remove-row" style="display:none;">
                    <i class="ti ti-trash"></i>
                </span>
            </div>
        </div>`;
        $("#language-message-container").append(newRow);

        toggleRowElements($(".language-message-row").last());
        rowIndex++;


        $.ajax({
            url: window.AppRoutes.getLanguages,
            method: "POST",
            dataType: "json",
            success: function (langs) {

                const $select = $("#language_selection_" + currentIndex);

                if ($select.length > 0) {
                    $select.empty().append('<option value="">Select Language</option>');

                    const languages = langs?.data?.data || [];
                    languages.forEach(lang => {
                        console.log('Appending:', lang.lang, lang.name);
                        $select.append('<option value="' + lang.lang + '">' + lang.name + '</option>');
                    });
                } else {
                    console.warn("Select element not found for index", currentIndex);
                }
            },
            error: function (xhr) {
                console.error("AJAX error", xhr.responseText);
            }
        });

    });

    $(document).on("click", ".remove-row", function () {
        if ($(".language-message-row").length > 1) {
            $(this).closest(".language-message-row").remove();
        }
    });

    $("#trainingForm").submit(function (e) {
        let isValid = true;
        const selectedLanguages = [];
        $(".error-message").text("");

        $(".language-message-row").each(function () {
            const $row = $(this);
            const $language = $row.find(".language-selection");
            const $title = $row.find('input[name$="[title]"]');
            const $link = $row.find('input[name$="[link]"]');
            const languageError = $row.find(".error-message").eq(0);
            const titleError = $row.find(".error-message").eq(1);
            const linkError = $row.find(".error-message").eq(2);

            if (!$language.val()) {
                languageError.text("Please select a language.");
                isValid = false;
            } else {
                if (selectedLanguages.includes($language.val())) {
                    languageError.text("This language is already selected.");
                    isValid = false;
                } else {
                    selectedLanguages.push($language.val());
                }
            }

            if ($language.val() && !$title.val().trim()) {
                titleError.text("Title is required.");
                isValid = false;
            }

            if ($language.val() && !$link.val().trim()) {
                linkError.text("Link is required.");
                isValid = false;
            }
        });

        if (!isValid) {
            e.preventDefault();
        }
    });
});
