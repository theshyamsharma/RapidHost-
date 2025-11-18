<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/header.php';
?>

<h1 class="page-title">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></h1>

<?php if (isset($_GET['success'])): ?>
    <p class="alert alert-success">Your order was placed successfully.</p>
<?php endif; ?>

<h2>Your Orders</h2>
<div class="table-wrapper">
<table class="data-table">
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Plan</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $uid = $_SESSION['user_id'];
    $q = "SELECT o.id,o.total_amount,o.status,o.created_at, p.plan_name
          FROM orders o
          JOIN order_items oi ON o.id = oi.order_id
          JOIN hosting_plans p ON oi.plan_id = p.id
          WHERE o.user_id = $uid
          ORDER BY o.id DESC";
    $r = mysqli_query($conn, $q);
    if (mysqli_num_rows($r) === 0) {
        echo "<tr><td colspan='5' class='muted'>No orders yet.</td></tr>";
    }
    while ($row = mysqli_fetch_assoc($r)): ?>
        <tr>
            <td>#<?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['plan_name']); ?></td>
            <td>₹<?php echo $row['total_amount']; ?></td>
            <td><span class="status-badge status-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
            <td><?php echo $row['created_at']; ?></td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
</div>

<?php
require_once 'includes/footer.php';
?>
