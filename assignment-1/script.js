$(document).ready(function () {

  // Highlight the current page in the menu
  var page = location.pathname.split("/").pop() || "index.html";
  $("nav a[href='" + page + "']").addClass("active");

  // Show or hide the extra text on the home page
  $("#moreText").hide();
  $("#moreBtn").click(function () {
    $("#moreText").slideToggle();
    $(this).text($(this).text() === "Read More" ? "Read Less" : "Read More");
  });

  // Print the resume
  $("#printBtn").click(function () {
    window.print();
  });

});
