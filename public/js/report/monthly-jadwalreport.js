// $(document).ready(function () {
//     // Populate Year Dropdown
//     const currentYear = new Date().getFullYear();
//     const yearDropdown = $("#year");
//     yearDropdown
//         .empty()
//         .append('<option value="" disabled>Select Year</option>');
//     years.forEach((year) => {
//         yearDropdown.append(`<option value="${year}">${year}</option>`);
//     });
//     yearDropdown
//         .val(currentYear)
//         .prop("disabled", false)
//         .trigger("change.select2");

//     function populateMonths(selectedYear) {
//         const currentMonth = new Date().getMonth() + 1;
//         const currentYear = new Date().getFullYear();
//         const monthDropdown = $("#month");
//         monthDropdown
//             .empty()
//             .append('<option value="" disabled>Select Month</option>');

//         // If selected year is the current year, show months from current month onwards
//         if (parseInt(selectedYear) === currentYear) {
//             for (
//                 let index = currentMonth - 1;
//                 index < monthNames.length;
//                 index++
//             ) {
//                 const monthValue = index + 1;
//                 monthDropdown.append(
//                     `<option value="${monthValue}">${monthNames[index]}</option>`
//                 );
//             }
//             monthDropdown
//                 .val(currentMonth)
//                 .prop("disabled", false)
//                 .trigger("change.select2");
//         } else if (parseInt(selectedYear) > currentYear) {
//             // If selected year is in the future, show all months
//             for (let index = 0; index < monthNames.length; index++) {
//                 const monthValue = index + 1;
//                 monthDropdown.append(
//                     `<option value="${monthValue}">${monthNames[index]}</option>`
//                 );
//             }
//             monthDropdown
//                 .val(1)
//                 .prop("disabled", false)
//                 .trigger("change.select2");
//         }
//     }

//     // Populate months on page load
//     populateMonths(yearDropdown.val());

//     // Update months when year changes
//     yearDropdown.on("change", function () {
//         const selectedYear = $(this).val();
//         populateMonths(selectedYear);
//     });

//     // Clear errors on change
//     $("select").on("change", function () {
//         $(`#${this.id}_error`).text("");
//         $("#validationError").addClass("d-none");
//     });
// });

// Clear search results

$(document).ready(function () {


    const currentYear = new Date().getFullYear();
    const startYear = currentYear - 4;
    const years = [];

    for (let y = startYear; y <= currentYear; y++) {
        years.push(y);
    }

    const yearDropdown = $("#year");
    yearDropdown
        .empty()
        .append('<option value="" disabled>Select Year</option>');
    years.forEach((year) => {
        yearDropdown.append(`<option value="${year}">${year}</option>`);
    });

    // Set Current Year as Selected 
    yearDropdown
        .val(currentYear)
        .prop("disabled", false)
        .trigger("change.select2");


    function populateMonths(selectedYear) {
        const monthDropdown = $("#month");
        const currentMonth = new Date().getMonth() + 1;

        monthDropdown
            .empty()
            .append('<option value="" disabled>Select Month</option>');

        // Always show full all months 
        for (let index = 0; index < monthNames.length; index++) {
            const monthValue = index + 1;
            monthDropdown.append(
                `<option value="${monthValue}">${monthNames[index]}</option>`
            );
        }

        // Set Current Month Automatically 
        monthDropdown
            .val(currentMonth)
            .prop("disabled", false)
            .trigger("change.select2");
    }

    // Populate months on page load
    populateMonths(yearDropdown.val());

    // Update months when year changes
    yearDropdown.on("change", function () {
        const selectedYear = $(this).val();
        populateMonths(selectedYear);
    });

    // Clear errors on change
    $("select").on("change", function () {
        $(`#${this.id}_error`).text("");
        $("#validationError").addClass("d-none");
    });
});

function clearSearchResults() {
    $("#searchResults").empty();
    $("#validationError").addClass("d-none");
}

// Validate Search form
function validateSearchForm() {
    $(".error-message").text("");
    $("#validationError").addClass("d-none");
    let isValid = true;

    const fields = [
        {
            id: "role_selection",
            message: "This field is required",
        },
        {
            id: "pms_country_id",
            message: "This field is required",
        },
        {
            id: "client_id",
            message: "This field is required",
        },
        {
            id: "department_id",
            message: "This field is required",
            skip: $("#role_selection").val() === "Nigran",
        },
        {
            id: "level",
            message: "This field is required",
        },
    ];

    fields.forEach((field) => {
        const fieldValue = $(`#${field.id}`).val();
        if (
            !field.skip &&
            (fieldValue === null ||
                fieldValue === "" ||
                fieldValue === undefined)
        ) {
            $(`#${field.id}_error`).text(field.message);
            isValid = false;
        }
    });

    return isValid;
}

// Search function
// $("#jdTable").hide();
// $("body")
//     .off("submit", "#searchForms")
//     .on("submit", "#searchForms", function (e) {
//         e.preventDefault();
//         if (!validateSearchForm()) return;

//         var form = $(this);
//         var actionUrl = form.attr("action");
//         var formSerialize = form.serialize();

//         const Toast = Swal.mixin({
//             toast: true,
//             position: "top-end",
//             showConfirmButton: false,
//             timer: 2000,
//             timerProgressBar: true,
//             didOpen: (toast) => {
//                 toast.addEventListener("mouseenter", Swal.stopTimer);
//                 toast.addEventListener("mouseleave", Swal.resumeTimer);
//             },
//         });

//         $.ajax({
//             url: actionUrl,
//             type: "POST",
//             data: formSerialize,
//             success: function (response) {
//                 if (response.success) {
//                     // clear old results
//                     $("#jdTableBody").empty();
//                     $("#jdTable").show();
//                     // loop through response.data and append to #jdTableBody
//                     Object.values(response.data).forEach(function (item) {
//                         $("#jdTableBody").append(`
//                         <tr>
//                             <td>
//                                 <span class="copyable-text">${item.jadwal_title}</span>
//                                 <button class="copy-btn" data-value="${item.jadwal_title}">
//                                     <i class="fas fa-copy"></i>
//                                 </button>
//                             </td>
//                                 <td>
//                                     <span class="copyable-text">${item.created_at}</span>
//                                 </td>
//                         </tr>
//                     `);
//                     });
//                     // Add copy functionality
//                     $(".copy-btn").on("click", function (e) {
//                         e.stopPropagation();
//                         e.preventDefault();

//                         const btn = $(this);
//                         const originalHTML = btn.html();
//                         const value = btn.data("value");

//                         btn.addClass("copying");

//                         navigator.clipboard
//                             .writeText(value)
//                             .then(async () => {
//                                 btn.html('<i class="fas fa-check"></i>');
//                                 btn.addClass("copied");

//                                 setTimeout(() => {
//                                     btn.removeClass("copying");
//                                 }, 300);

//                                 setTimeout(() => {
//                                     btn.html(originalHTML);
//                                     btn.removeClass("copied");
//                                 }, 2000);
//                             })
//                             .catch((err) => {
//                                 console.error("Failed to copy text: ", err);
//                                 btn.html(
//                                     '<i class="fas fa-exclamation-circle"></i>'
//                                 );
//                                 btn.addClass("copy-error");

//                                 setTimeout(() => {
//                                     btn.html(originalHTML);
//                                     btn.removeClass("copy-error");
//                                 }, 2000);
//                             });
//                     });
//                 } else {
//                     $("#jdTable").show();
//                     $("#jdTableBody").empty();
//                     $("#jdTableBody").html(`
//                     <tr>
//                         <td colspan="2">
//                             <span class="copyable-text">No results found</span>
//                         </td>
//                     </tr>
//                 `);
//                 }
//             },
//             error: function (xhr) {
//                 $("#validationErrorMessage").text(
//                     xhr.responseJSON?.message ||
//                     "Failed to fetch search results."
//                 );
//                 $("#validationError").removeClass("d-none");
//             },
//         });
//     });

// Toggle select all
// function toggleSelectAll() {
//     const isChecked = $("#selectAllSwitch").is(":checked");
//     const checkboxes = $("#searchResults .result-checkbox");
//     const batchSize = 50;

//     if (checkboxes.length > 100) {
//         let index = 0;
//         const processBatch = () => {
//             const end = Math.min(index + batchSize, checkboxes.length);
//             for (let i = index; i < end; i++) checkboxes[i].checked = isChecked;
//             index += batchSize;
//             if (index < checkboxes.length) setTimeout(processBatch, 0);
//         };
//         processBatch();
//     } else {
//         checkboxes.prop("checked", isChecked);
//     }
// }
