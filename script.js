$(document).ready(function () {
  $("#regForm").on("submit", function (e) {
    let name = $("input[name='fullname']").val().trim();
    let email = $("input[name='email']").val().trim();
    let course = $("select[name='course']").val();
    let password = $("input[name='password']").val();
    let confirmPassword = $("input[name='confirm_password']").val();

    if (!name || !email || !course) {
      alert("Please fill in all required fields!");
      e.preventDefault();
    }

    if (password !== confirmPassword) {
      alert("Passwords do not match!");
      e.preventDefault();
    }
  });
});
