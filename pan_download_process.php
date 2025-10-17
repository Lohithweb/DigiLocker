<?php
// Simple e-PAN download handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pan = $_POST['pan'] ?? '';
    $dob = $_POST['dob'] ?? '';

    // Here you would add code to verify PAN and DOB, and provide download link
    // For demo, just show a message
    echo "<h2>e-PAN Download Requested!</h2>";
    echo "<p>PAN Number: $pan</p>";
    echo "<p>Date of Birth: $dob</p>";
    echo '<p>(Demo: In production, you would provide a download link or file here.)</p>';
    echo '<a href=\"pan.html\">Back to PAN Services</a>';
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>e-PAN Download Processing</title>
</head>
<body>
    <h2>No data submitted.</h2>
    <a href="pan_download.html">Go back to download form</a>
</body>
</html>
