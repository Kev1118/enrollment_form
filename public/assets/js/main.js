$(function () {
  // Initialize Dialogs
  $("#user_info_dialog").dialog({
    autoOpen: false,
  });
  $("#student_enrollment").dialog({
    autoOpen: false,
  });

  $("#edit_student_enrollment").dialog({
    autoOpen: false,
  });
  $("#view_request_dialog").dialog({
    autoOpen: false,
    maxWidth: 600,
    minWidth: 400,
  });

  // button click dialog open
  $("#btnOpenInfoDialog").on("click", function () {
    $("#user_info_dialog").dialog("open");
  });

  $("#btnOpenStudentDialog").on("click", function () {
    $("#student_enrollment").dialog("open");
  });

  $(".btnEditStudent").on("click", function () {
    console.log("Edit button clicked");
    $("#editStudentId").val($(this).data("user-id"));
    $("#editStudentName").val($(this).data("user-name"));
    $("#editStudentBirthDay").val($(this).data("user-birthday"));
    $("#edit_student_enrollment").dialog("close");
    $("#edit_student_enrollment").dialog("open");
  });

  $(".btnViewRequest").on("click", function () {
    console.log($(this).data("user-id"));

    let dataStr = "user_id=" + $(this).data("user-id");
    $.ajax({
      url: "staff/getOneData",
      type: "POST",
      data: dataStr,
      dataType: "json",
      success: function (response) {
        console.log(response);
        let birthdate = new Date(response.birthdate);
        const formattedDate = birthdate.toLocaleDateString("en-US", {
          month: "short",
          day: "numeric",
          year: "numeric",
        });

        $("#vStudID").text(response.student_id);
        $("#vStudID_hidden").val(response.student_id);
        $("#vStudName").text(response.name);
        $("#vStudBirthdate").text(formattedDate);

        $("#vParName").text(response.parent_name);
        $("#vParContact").text(response.contact_number);
        $("#vParEmail").text(response.email);
        $("#vParRelation").text(response.relation);
        if (response.status == "PENDING") {
          $("#formActionRequest").attr("hidden", false);
        } else {
          $("#formActionRequest").attr("hidden", true);
        }
        $("#view_request_dialog").dialog("open");
      },
      error: function (jqXHR, textStatus, errorThrown) {
        // Code to run on error
        $("#result").html("An error occurred: " + textStatus);
      },
    });
  });

  console.log("Main JS laoded");
});
