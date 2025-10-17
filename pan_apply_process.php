<?php
// Simple PAN application form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $email = $_POST['email'] ?? '';
    $mobile = $_POST['mobile'] ?? '';
    $address = $_POST['address'] ?? '';

    // Here you would add code to save to a database or call an external API
    // For demo, just show a success message
    echo "<h2>Application Submitted!</h2>";
    echo "<p>Name: $fullname</p>";
    echo "<p>Date of Birth: $dob</p>";
    echo "<p>Email: $email</p>";
    echo "<p>Mobile: $mobile</p>";
    echo "<p>Address: $address</p>";
    echo '<a href="pan.html">Back to PAN Services</a>';
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PAN Application Processing</title>
</head>
<body>
    <h2>No data submitted.</h2>
    <a href="pan_apply.html">Go back to application form</a>
</body>
</html>
