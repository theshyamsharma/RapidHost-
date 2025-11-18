<?php
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

<h1 class="page-title">All Hosting Plans</h1>
<p class="section-subtitle">Transparent pricing. No hidden charges.</p>

<div class="plans-grid">
<?php
$q = "SELECT * FROM hosting_plans WHERE status = 1";
$r = mysqli_query($conn, $q);
if (mysqli_num_rows($r) == 0) {
    echo "<p class='muted'>No plans available. Please check back later.</p>";
}
while ($row = mysqli_fetch_assoc($r)): ?>
    <article class="plan-card">
        <h3><?php echo htmlspecialchars($row['plan_name']); ?></h3>
        <p class="plan-desc"><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
        <p class="plan-price">
            <span class="currency">₹</span><?php echo $row['price']; ?><span class="per">/month</span>
        </p>
        <ul class="plan-features">
            <li>Disk Space: <?php echo htmlspecialchars($row['disk_space']); ?></li>
            <li>Bandwidth: <?php echo htmlspecialchars($row['bandwidth']); ?></li>
            <li>Websites: <?php echo (int)$row['domains_allowed']; ?></li>
        </ul>
        <a href="cart.php?plan_id=<?php echo $row['id']; ?>" class="btn-outline">Add to Cart</a>
    </article>
<?php endwhile; ?>
</div>

<?php
require_once 'includes/footer.php';
?>
