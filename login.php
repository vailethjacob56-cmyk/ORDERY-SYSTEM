<?php
session_start();

if(isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}

$error = "";

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if($username === 'admin' && $password === '123') {
        $_SESSION['admin'] = true;
        header("Location: admin.php");
        exit();
    }

    $error = "Username au password si sahihi!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - Mgahawa</title>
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
    <div class="order-form">
        <h2>Admin Login</h2>

        <?php if ($error): ?>
            <div class="success" style="background:#f8d7da;color:#721c24; border-color:#f5c6cb;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Username:</label>
                <input type="text" name="username" required>
            </div>

            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit">Login</button>
        </form>

        <p style="text-align: center; margin-top: 20px;">
            <strong>Demo:</strong> admin / 123
        </p>
    </div>
</div>

<div class="footer">
    <p>Mgahawa wa Mtaani</p>
</div>

</body>
</html>
