<?php
// Registration not needed - use simple admin login
header('Location: login.php');
exit();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Mgahawa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>Mgahawa wa Mtaani</h2>
    <div>
        <a href="index.php">Nyumbani</a>
        <a href="available_orders.php">Available Orders</a>
        <a href="login.php">Admin</a>
    </div>
</div>

<div class="container">
    <div class="order-form" style="max-width:520px;margin:20px auto;">
        <h2>Admin Register</h2>
        <?php if ($error): ?>
            <div class="success" style="background:#f8d7da;color:#721c24; border-color:#f5c6cb;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Username (e.g. 14325132/T.24)</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password (at least 8 digits and 1 lowercase letter)</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Create Account</button>
        </form>
        <p style="margin-top:20px;">Already have an account? <a href="login.php">Login</a></p>
    </div>
</div>

<div class="footer">
    <p>Mgahawa wa Mtaani</p>
</div>

</body>
</html>
