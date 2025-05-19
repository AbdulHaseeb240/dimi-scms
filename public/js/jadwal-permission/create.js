function toggleRemarks() {
    if ($("#jadwal_permission").val() === "2") {
        $("#reasonContainer").show();
        $("#reason").attr("required", true);
    } else {
        $("#reasonContainer").hide();
        $("#reason").removeAttr("required").val("");
        $("#reason").removeClass("is-invalid");
        $("#reason").closest(".col-md-6").find(".invalid-feedback").text("");
    }
}

// Initial check on page load
toggleRemarks();

// On change
$("#jadwal_permission").change(function () {
    toggleRemarks();
});