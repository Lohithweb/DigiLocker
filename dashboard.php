<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - DigiLocker</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="modern-header">
        <h1><i class="fa-solid fa-vault"></i> DigiLocker Portal</h1>
        <nav>
            <a href="index.html">Home</a>
            <a href="pan.html">PAN</a>
            <a href="aadhaar.html">Aadhaar</a>
            <a href="fastag.html">FASTag</a>
            <a href="php/logout.php">Logout</a>
        </nav>
    </header>
    <main>
        <section class="dashboard">
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
            <div class="service-cards">
                <div class="card">
                    <i class="fa-solid fa-id-card"></i>
                    <h3>PAN Document</h3>
                    <p>View and manage your PAN documents securely.</p>
                    <a href="php/pan_service.php" class="btn">View PAN</a>
                </div>
                <div class="card">
                    <i class="fa-solid fa-address-card"></i>
                    <h3>Aadhaar Document</h3>
                    <p>Access your Aadhaar details and documents.</p>
                    <a href="php/aadhaar_service.php" class="btn">View Aadhaar</a>
                </div>
                <div class="card">
                    <i class="fa-solid fa-car"></i>
                    <h3>FASTag Document</h3>
                    <p>Manage your FASTag for seamless travel.</p>
                    <a href="php/fastag_service.php" class="btn">View FASTag</a>
                </div>
            </div>
        </section>
    </main>
    <footer>
        <p>&copy; 2025 DigiLocker Portal</p>
    </footer>
</body>
</html>
