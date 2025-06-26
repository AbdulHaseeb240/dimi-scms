$(document).ready(function () {
    let rowIndex = $(".language-message-row").length > 0 ? $(".language-message-row").length : 1;

    // Toggle input fields and remove button based on language selection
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

        // Handle RTL for Urdu
        const titleInput = $row.find("input[name='title[]']");
        if ($language.val() === "URD") {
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
    }

    // Initialize existing rows
    $(".language-message-row").each(function () {
        toggleRowElements($(this));
    });

    // Handle language selection change
    $(document).on("change", ".language-selection", function () {
        toggleRowElements($(this).closest(".language-message-row"));
    });

    // Add new translation row
    $(".add-more").click(function () {
        const newRow = `
            <div class="language-message-row row mt-3" data-index="${rowIndex}">
                <div class="col-md-3">
                    <label class="form-label" for="language_${rowIndex}">Language:</label>
                    <select name="language[]" id="language_${rowIndex}" class="form-select language-selection">
                        <option value="">Select Language</option>
                        <option value="en">English</option>
                        <option value="ur">Urdu</option>
                    </select>
                    <span class="text-danger error-message" id="language_error_${rowIndex}"></span>
                </div>
                <div class="col-md-8 message-inputs" style="display: none;">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="title_${rowIndex}" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title_${rowIndex}" name="title[]" placeholder="Enter Title...">
                            <span class="text-danger error-message" id="title_error_${rowIndex}"></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-1 align-self-end">
                    <span class="btn btn-sm btn-outline-danger remove-row" style="display: none;">
                        <i class="ti ti-trash"></i>
                    </span>
                </div>
            </div>`;
        $("#language-message-container").append(newRow);
        toggleRowElements($(".language-message-row").last());
        rowIndex++;
    });

    // Remove translation row
    $(document).on("click", ".remove-row", function () {
        const $row = $(this).closest(".language-message-row");
        const id = $(this).data("id");
        if ($row.index() === 0) {
            alert("The first language cannot be deleted.");
            return;
        }
        if (confirm("Are you sure you want to delete this language?")) {
            if (id) {
                $.ajax({
                    url: "/training-language-remove",
                    type: "POST",
                    data: {
                        id: id,
                        _token: $('meta[name="csrf-token"]').attr("content"),
                    },
                    success: function (response) {
                        $row.remove();
                    },
                    error: function () {
                        alert("Failed to delete the language. Please try again.");
                    },
                });
            } else {
                $row.remove();
            }
        }
    });

    // Form validation
    $("#trainingForm").submit(function (e) {
        let isValid = true;
        const selectedLanguages = [];
        $(".error-message").text("");

        $(".language-message-row").each(function (index) {
            const $row = $(this);
            const $language = $row.find(".language-selection");
            const $title = $row.find("input[name='title[]']");
            const $link = $row.find("input[name='link']");
            const languageError = $row.find(`#language_error_${$row.data("index")}`);
            const titleError = $row.find(`#title_error_${$row.data("index")}`);
            const linkError = $row.find(`#link_error_${$row.data("index")}`);

            if (!$language.val()) {
                languageError.text("Please select a language.");
                isValid = false;
            } else if (selectedLanguages.includes($language.val())) {
                languageError.text("This language is already selected.");
                isValid = false;
            } else {
                selectedLanguages.push($language.val());
            }

            if ($language.val() && !$title.val().trim()) {
                titleError.text("Title is required.");
                isValid = false;
            }

            if (index === 0 && $language.val() && !$link.val().trim()) {
                linkError.text("Link is required.");
                isValid = false;
            }
        });

        if (!isValid) {
            e.preventDefault();
        }
    });
});
