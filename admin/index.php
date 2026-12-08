<?php
session_start();

// Simple authentication (change these credentials)
$admin_username = 'admin';
$admin_password = 'admin123';

if(isset($_POST['login'])) {
    if($_POST['username'] === $admin_username && $_POST['password'] === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid credentials';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Jost:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body class="login-page">
    <div class="login-box glass-light">
        <h1>Admin Login</h1>
        <?php if(isset($error)): ?>
            <div class="error" role="alert"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label for="field-username">Username</label>
                <input id="field-username" type="text" name="username" autocomplete="username" required>
            </div>
            <div class="form-group">
                <label for="field-password">Password</label>
                <input id="field-password" type="password" name="password" autocomplete="current-password" required>
            </div>
            <button type="submit" name="login" class="btn">Login</button>
        </form>
    </div>
</body>
</html>
