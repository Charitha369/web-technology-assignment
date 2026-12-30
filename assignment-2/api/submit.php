<?php
// Open the form if this page is visited directly
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../index.html");
    exit;
}

// Field names and the labels to display
$fields = array(
    "name"    => "Full Name",
    "email"   => "Email",
    "phone"   => "Phone Number",
    "dob"     => "Date of Birth",
    "gender"  => "Gender",
    "course"  => "Course",
    "address" => "Address"
);

$data = array();
$errors = array();

// Read each value and check that it is not empty
foreach ($fields as $key => $label) {
    $data[$key] = isset($_POST[$key]) ? trim($_POST[$key]) : "";
    if ($data[$key] == "") {
        $errors[] = $label . " is required";
    }
}

if ($data["email"] != "" && !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email is not valid";
}

if ($data["phone"] != "" && !preg_match("/^[0-9]{10}$/", $data["phone"])) {
    $errors[] = "Phone number must have 10 digits";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Details</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <div class="box">
    <h1>Registration Details</h1>

    <?php if (count($errors) > 0) { ?>
      <ul class="failure">
        <?php foreach ($errors as $error) { ?>
          <li><?php echo $error; ?></li>
        <?php } ?>
      </ul>
    <?php } else { ?>
      <p class="success">Registration Successful!</p>
      <table>
        <?php foreach ($fields as $key => $label) { ?>
          <tr>
            <th><?php echo $label; ?></th>
            <td><?php echo htmlspecialchars($data[$key]); ?></td>
          </tr>
        <?php } ?>
      </table>
    <?php } ?>

    <a class="button" href="../index.html">Back to Form</a>
  </div>
</body>
</html>
