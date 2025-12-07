$(function(){
  $("#studentForm").on("submit", function(e){
    e.preventDefault();
    $("#msg").text("");

    $.ajax({
      url: "submit.php",
      type: "POST",
      data: $(this).serialize(),
      success: function(response){
        response = response.trim();

        // If response is a number → it is the inserted ID
        if(/^\d+$/.test(response)){
          // OPEN SINGLE RECORD PAGE
          window.open("view.php?id=" + response, "_blank");

          $("#msg").text("Submitted successfully!");
          $("#studentForm")[0].reset();
        }
        else{
          $("#msg").text("Server Error: " + response).addClass("error");
        }
      },
      error: function(){
        $("#msg").text("AJAX Error!").addClass("error");
      }
    });
  });
});
