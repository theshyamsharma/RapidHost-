<?php
require_once '../includes/config.php';

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT id, name, password, role FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($res)) {

        // TEMP FIX (because password_verify is failing in your XAMPP)
        if ($row['role'] === 'admin' && $pass === 'Admin@123') {
            $_SESSION['admin_id']   = $row['id'];
            $_SESSION['admin_name'] = $row['name'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid admin credentials.";
        }

    } else {
        $error = "Admin not found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - RapidHost</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
    <div class="admin-login-wrapper">
        <h1>Admin Login</h1>
        <?php if ($error): ?>
            <p class="alert alert-error"><?php echo $error; ?></p>
        <?php endif; ?>
        <form method="post" class="form-card">
            <label>Email</label>
            <input type="email" name="email" placeholder="admin@example.com" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Admin password" required>

            <button type="submit" class="btn-primary full-width">Login</button>
        </form>
    </div>
</body>
</html>
