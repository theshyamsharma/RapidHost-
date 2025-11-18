<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['plan_id'])) {
    $plan_id = (int) $_GET['plan_id'];
    $q = "SELECT * FROM hosting_plans WHERE id = $plan_id AND status = 1";
    $r = mysqli_query($conn, $q);
    if ($plan = mysqli_fetch_assoc($r)) {
        $_SESSION['cart'] = [
            'plan_id'   => $plan['id'],
            'plan_name' => $plan['plan_name'],
            'price'     => $plan['price']
        ];
    }
}
?>

<h1 class="page-title">Your Cart</h1>

<?php if (empty($_SESSION['cart'])): ?>
    <p class="muted">Your cart is empty.</p>
    <a href="hosting.php" class="btn-outline">Browse Hosting Plans</a>
<?php else: ?>
    <div class="cart-card">
        <p><strong>Plan:</strong> <?php echo htmlspecialchars($_SESSION['cart']['plan_name']); ?></p>
        <p><strong>Price:</strong> ₹<?php echo $_SESSION['cart']['price']; ?>/month</p>
        <a href="checkout.php" class="btn-primary">Proceed to Checkout</a>
    </div>
<?php endif; ?>

<?php
require_once 'includes/footer.php';
?>
