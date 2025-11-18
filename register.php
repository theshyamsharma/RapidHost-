<?php
require_once 'includes/config.php';

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    if ($name === "" || $email === "" || $pass === "") {
        $error = "All fields are required.";
    } else {
        $hash = password_hash($pass, PASSWORD_BCRYPT);
        $stmt = mysqli_prepare($conn, "INSERT INTO users (name,email,password,role) VALUES (?,?,?,'customer')");
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hash);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: login.php?registered=1");
            exit;
        } else {
            $error = "Email already exists or some error occurred.";
        }
    }
}

require_once 'includes/header.php';
?>

<h1 class="page-title">Create your account</h1>
<?php if ($error): ?><p class="alert alert-error"><?php echo $error; ?></p><?php endif; ?>

<form method="post" class="form-card">
    <label>Full Name</label>
    <input type="text" name="name" placeholder="Your Name" required>

    <label>Email</label>
    <input type="email" name="email" placeholder="you@example.com" required>

    <label>Password</label>
    <input type="password" name="password" placeholder="Choose a strong password" required>

    <button type="submit" class="btn-primary full-width">Create Account</button>
    <p class="form-note">Already have an account? <a href="login.php">Login here</a></p>
</form>

<?php
require_once 'includes/footer.php';
?>
