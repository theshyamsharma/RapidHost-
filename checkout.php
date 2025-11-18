<?php
require_once 'includes/config.php';
require_once 'includes/auth.php'; // customer login required
require_once 'includes/header.php';

if (empty($_SESSION['cart'])) {
    header("Location: hosting.php");
    exit;
}

$cart = $_SESSION['cart'];
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Payment integration placeholder
    // For now, mark as paid directly
    $total = $cart['price'];

    $stmt = mysqli_prepare($conn, "INSERT INTO orders (user_id,total_amount,status) VALUES (?,?, 'paid')");
    mysqli_stmt_bind_param($stmt, "id", $user_id, $total);
    mysqli_stmt_execute($stmt);
    $order_id = mysqli_insert_id($conn);

    $plan_id = $cart['plan_id'];
    $stmt2 = mysqli_prepare($conn, "INSERT INTO order_items (order_id,plan_id,price,billing_cycle) VALUES (?,?,?,'monthly')");
    mysqli_stmt_bind_param($stmt2, "iid", $order_id, $plan_id, $total);
    mysqli_stmt_execute($stmt2);

    unset($_SESSION['cart']);

    header("Location: client-dashboard.php?success=1");
    exit;
}
?>

<h1 class="page-title">Checkout</h1>
<div class="checkout-card">
    <p><strong>Plan:</strong> <?php echo htmlspecialchars($cart['plan_name']); ?></p>
    <p><strong>Amount:</strong> ₹<?php echo $cart['price']; ?>/month</p>

    <form method="post">
        <p class="muted">(Demo mode) Click confirm to place your order as paid.</p>
        <button type="submit" class="btn-primary full-width">Confirm Order</button>
    </form>
</div>

<?php
require_once 'includes/footer.php';
?>
