<?php
require_once '../includes/config.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = mysqli_real_escape_string($conn, $_POST['plan_name']);
    $desc   = mysqli_real_escape_string($conn, $_POST['description']);
    $price  = (float) $_POST['price'];
    $disk   = mysqli_real_escape_string($conn, $_POST['disk_space']);
    $band   = mysqli_real_escape_string($conn, $_POST['bandwidth']);
    $dom    = (int) $_POST['domains_allowed'];

    $sql = "INSERT INTO hosting_plans (plan_name,description,price,disk_space,bandwidth,domains_allowed)
            VALUES ('$name','$desc',$price,'$disk','$band',$dom)";
    if (mysqli_query($conn, $sql)) {
        $msg = "Plan added successfully.";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}

$plans = mysqli_query($conn, "SELECT * FROM hosting_plans ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Plans - RapidHost</title>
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
        <h1 class="page-title">Hosting Plans</h1>
        <?php if ($msg): ?><p class="alert alert-success"><?php echo $msg; ?></p><?php endif; ?>

        <section class="section">
            <h2 class="section-title">Add New Plan</h2>
            <form method="post" class="form-card">
                <label>Plan Name</label>
                <input type="text" name="plan_name" placeholder="Starter, Business, Pro..." required>

                <label>Description</label>
                <textarea name="description" placeholder="Short description"></textarea>

                <label>Price (per month)</label>
                <input type="number" step="0.01" name="price" placeholder="99.00" required>

                <label>Disk Space (e.g., 10GB SSD)</label>
                <input type="text" name="disk_space" required>

                <label>Bandwidth (e.g., 100GB)</label>
                <input type="text" name="bandwidth" required>

                <label>Websites / Domains Allowed</label>
                <input type="number" name="domains_allowed" required>

                <button type="submit" class="btn-primary full-width">Save Plan</button>
            </form>
        </section>

        <section class="section">
            <h2 class="section-title">Existing Plans</h2>
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Plan</th>
                            <th>Price</th>
                            <th>Disk</th>
                            <th>Bandwidth</th>
                            <th>Websites</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($p = mysqli_fetch_assoc($plans)): ?>
                        <tr>
                            <td><?php echo $p['id']; ?></td>
                            <td><?php echo htmlspecialchars($p['plan_name']); ?></td>
                            <td>₹<?php echo $p['price']; ?>/mo</td>
                            <td><?php echo $p['disk_space']; ?></td>
                            <td><?php echo $p['bandwidth']; ?></td>
                            <td><?php echo $p['domains_allowed']; ?></td>
                            <td><?php echo $p['status'] ? 'Active' : 'Inactive'; ?></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
