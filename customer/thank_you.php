<?php
require_once __DIR__ . '/../includes/csrf.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You - ThriftX</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="<?= (($_SESSION['theme'] ?? 'dark') === 'light') ? 'light-theme' : '' ?>">
    <!-- Header Section -->
    <header class="header">
        <div class="logo">
            <a href="dashboard.php">
                <h1>ThriftX</h1>
            </a>
        </div>
    </header>

    <!-- Thank You Message -->
    <section class="thank-you">
        <h2>Thank you for your order!</h2>
        <p>Your order has been placed successfully.</p>
        <p><a href="dashboard.php">Go back to homepage</a></p>
    </section>

    <!-- Footer Section -->
    <footer class="footer">
        <p>&copy; 2025 ThriftX. All rights reserved.</p>
    </footer>
</body>
</html>
