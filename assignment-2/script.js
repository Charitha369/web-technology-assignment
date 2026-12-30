$(document).ready(function () {

  // Show an error message below the given field
  function showError(id, message) {
    $("#" + id).next(".error").text(message);
  }

  $("#regForm").submit(function (event) {
    var valid = true;
    $(".error").text("");

    // Check that no field is empty
    $("#regForm").find("input, select, textarea").each(function () {
      if ($.trim($(this).val()) === "") {
        showError(this.id, "This field is required");
        valid = false;
      }
    });

    // Check the email format
    var email = $.trim($("#email").val());
    if (email !== "" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      showError("email", "Enter a valid email");
      valid = false;
    }

    // Check that the phone number has 10 digits
    var phone = $.trim($("#phone").val());
    if (phone !== "" && !/^[0-9]{10}$/.test(phone)) {
      showError("phone", "Enter a 10 digit phone number");
      valid = false;
    }

    // Stop the form if there is any error
    if (!valid) {
      event.preventDefault();
    }
  });

  // Remove error messages when the form is cleared
  $("#regForm").on("reset", function () {
    $(".error").text("");
  });

});
