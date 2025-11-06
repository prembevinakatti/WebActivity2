<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = htmlspecialchars($_POST['fullname']);
    $dob = htmlspecialchars($_POST['dob']);
    $gender = htmlspecialchars($_POST['gender']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $alt_phone = htmlspecialchars($_POST['alt_phone']);
    $nationality = htmlspecialchars($_POST['nationality']);
    $address = htmlspecialchars($_POST['address']);
    $city = htmlspecialchars($_POST['city']);
    $state = htmlspecialchars($_POST['state']);
    $postalcode = htmlspecialchars($_POST['postalcode']);
    $country = htmlspecialchars($_POST['country']);
    $qualification = htmlspecialchars($_POST['qualification']);
    $institution = htmlspecialchars($_POST['institution']);
    $graduation_year = htmlspecialchars($_POST['graduation_year']);
    $field = htmlspecialchars($_POST['field']);
    $course = htmlspecialchars($_POST['course']);
    $mode = htmlspecialchars($_POST['mode']);
    $start_date = htmlspecialchars($_POST['start_date']);
    $experience = htmlspecialchars($_POST['experience']);
    $employer = htmlspecialchars($_POST['employer']);
    $position = htmlspecialchars($_POST['position']);
    $skills = htmlspecialchars($_POST['skills']);
    $reason = htmlspecialchars($_POST['reason']);
    $referral = htmlspecialchars($_POST['referral']);
    $contact_time = htmlspecialchars($_POST['contact_time']);
    $portfolio = htmlspecialchars($_POST['portfolio']);
} else {
    echo "Invalid Request!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Form Submission</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Registration Successful 🎉</h2>
    <p><strong>Name:</strong> <?= $fullname ?></p>
    <p><strong>Date of Birth:</strong> <?= $dob ?></p>
    <p><strong>Gender:</strong> <?= $gender ?></p>
    <p><strong>Email:</strong> <?= $email ?></p>
    <p><strong>Phone:</strong> <?= $phone ?></p>
    <p><strong>Alternate Phone:</strong> <?= $alt_phone ?></p>
    <p><strong>Nationality:</strong> <?= $nationality ?></p>
    <p><strong>Address:</strong> <?= $address ?>, <?= $city ?>, <?= $state ?>, <?= $postalcode ?>, <?= $country ?></p>
    <p><strong>Qualification:</strong> <?= $qualification ?></p>
    <p><strong>Institution:</strong> <?= $institution ?></p>
    <p><strong>Graduation Year:</strong> <?= $graduation_year ?></p>
    <p><strong>Field:</strong> <?= $field ?></p>
    <p><strong>Course:</strong> <?= $course ?></p>
    <p><strong>Mode:</strong> <?= $mode ?></p>
    <p><strong>Start Date:</strong> <?= $start_date ?></p>
    <p><strong>Experience:</strong> <?= $experience ?></p>
    <p><strong>Employer:</strong> <?= $employer ?></p>
    <p><strong>Position:</strong> <?= $position ?></p>
    <p><strong>Skills:</strong> <?= $skills ?></p>
    <p><strong>Reason for Joining:</strong> <?= $reason ?></p>
    <p><strong>Referral:</strong> <?= $referral ?></p>
    <p><strong>Preferred Contact Time:</strong> <?= $contact_time ?></p>
    <p><strong>Portfolio:</strong> <?= $portfolio ?></p>
  </div>
</body>
</html>
