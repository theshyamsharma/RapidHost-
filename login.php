<?php
require_once 'includes/config.php';

$msg = "";
if (isset($_GET['registered'])) {
    $msg = "Registration successful, please login.";
}
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT id,name,password,role FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($res)) {
        if (password_verify($pass, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name']    = $row['name'];
            $_SESSION['role']    = $row['role'];

            if ($row['role'] === 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: client-dashboard.php");
            }
            exit;
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No user found with this email.";
    }
}

require_once 'includes/header.php';
?>

<h1 class="page-title">Login</h1>

<?php if ($msg): ?><p class="alert alert-success"><?php echo $msg; ?></p><?php endif; ?>
<?php if ($error): ?><p class="alert alert-error"><?php echo $error; ?></p><?php endif; ?>

<form method="post" class="form-card">
    <label>Email</label>
    <input type="email" name="email" placeholder="you@example.com" required>

    <label>Password</label>
    <input type="password" name="password" placeholder="Your password" required>

    <button type="submit" class="btn-primary full-width">Login</button>
    <p class="form-note">New here? <a href="register.php">Create an account</a></p>
</form>

<?php
require_once 'includes/footer.php';
?>
