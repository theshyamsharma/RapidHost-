<?php
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

<section class="hero">
    <div class="hero-text">
        <h1>Lightning Fast <span>Web Hosting</span> for Your Business</h1>
        <p>Secure, scalable and developer-friendly hosting with instant activation.</p>
        <div class="hero-actions">
            <a href="hosting.php" class="btn-primary">View Hosting Plans</a>
            <a href="#" class="btn-ghost">Check Domains</a>
        </div>
        <div class="hero-badges">
            <span>99.9% Uptime</span>
            <span>24/7 Support</span>
            <span>Free SSL</span>
        </div>
    </div>
    <div class="hero-card">
        <h2>Start at just <span>₹99/mo</span></h2>
        <p>Perfect for small businesses, blogs and portfolios.</p>
        <ul>
            <li>1 Website</li>
            <li>10 GB SSD Storage</li>
            <li>Unlimited Bandwidth</li>
            <li>Free SSL Certificate</li>
        </ul>
        <a href="hosting.php" class="btn-primary full-width">Get Started</a>
    </div>
</section>

<section class="section">
    <h2 class="section-title">Popular Hosting Plans</h2>
    <p class="section-subtitle">Pick a plan that grows with your idea.</p>
    <div class="plans-grid">
        <?php
        $q = "SELECT * FROM hosting_plans WHERE status = 1 LIMIT 3";
        $r = mysqli_query($conn, $q);
        if (mysqli_num_rows($r) === 0) {
            echo "<p class='muted'>No plans added yet. Login to admin and create some plans.</p>";
        }
        while ($row = mysqli_fetch_assoc($r)): ?>
            <article class="plan-card">
                <h3><?php echo htmlspecialchars($row['plan_name']); ?></h3>
                <p class="plan-desc"><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                <p class="plan-price">
                    <span class="currency">₹</span><?php echo $row['price']; ?><span class="per">/month</span>
                </p>
                <ul class="plan-features">
                    <li><?php echo htmlspecialchars($row['disk_space']); ?> SSD Storage</li>
                    <li><?php echo htmlspecialchars($row['bandwidth']); ?> Bandwidth</li>
                    <li><?php echo (int)$row['domains_allowed']; ?> Websites</li>
                </ul>
                <a href="cart.php?plan_id=<?php echo $row['id']; ?>" class="btn-outline">Choose Plan</a>
            </article>
        <?php endwhile; ?>
    </div>
</section>

<section class="section section-alt">
    <h2 class="section-title">Why choose RapidHost?</h2>
    <div class="features-grid">
        <div class="feature-item">
            <h3>Blazing Performance</h3>
            <p>Optimized stack with SSD storage ensures your website loads in milliseconds.</p>
        </div>
        <div class="feature-item">
            <h3>Secure by Default</h3>
            <p>Free SSL, malware scanning and regular security patches keep your data safe.</p>
        </div>
        <div class="feature-item">
            <h3>24/7 Human Support</h3>
            <p>Real engineers available on chat, email and tickets whenever you need help.</p>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>
