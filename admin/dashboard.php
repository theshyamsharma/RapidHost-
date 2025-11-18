<?php
require_once '../includes/config.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$users  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE role='customer'"))[0];
$plans  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM hosting_plans"))[0];
$orders = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM orders"))[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - RapidHost</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
    <header class="admin-topbar">
        <div class="logo">Rapid<span>Host</span> Admin</div>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="plans.php">Plans</a>
            <a href="logout.php" class="btn-small">Logout</a>
        </nav>
    </header>

    <main class="content">
        <h1 class="page-title">Dashboard</h1>
        <p class="section-subtitle">Quick overview of your hosting business.</p>

        <div class="cards-grid">
            <div class="stat-card">
                <h3>Total Customers</h3>
                <p class="stat-number"><?php echo $users; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Plans</h3>
                <p class="stat-number"><?php echo $plans; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Orders</h3>
                <p class="stat-number"><?php echo $orders; ?></p>
            </div>
        </div>
    </main>
</body>
</html>
