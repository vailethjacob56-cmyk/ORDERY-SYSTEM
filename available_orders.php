<?php
$orders_file = 'orders.txt';
$orders = [];
if(file_exists($orders_file)) {
    $orders = file($orders_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Available Orders - Mgahawa</title>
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
    <h1>Available Orders</h1>
    <p>Hizi ni agizo zilizopo (Pending) ambazo zinaweza kuchukuliwa kwa utoaji.</p>

    <?php if(empty($orders)): ?>
        <div class="success" style="background:#fff3cd;color:#856404;">Hakuna agizo zilizopo sasa.</div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Jina</th>
                    <th>Chakula</th>
                    <th>Idadi</th>
                    <th>Simu</th>
                    <th>Anuani</th>
                    <th>Tarehe</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $index => $line):
                    $parts = explode('|', $line);
                    if(count($parts) < 7) continue;
                    if(trim($parts[6]) !== 'Pending') continue;
                ?>
                <tr>
                    <td><?php echo $index+1; ?></td>
                    <td><?php echo htmlspecialchars($parts[0]); ?></td>
                    <td><?php echo htmlspecialchars($parts[1]); ?></td>
                    <td><?php echo htmlspecialchars($parts[2]); ?></td>
                    <td><?php echo htmlspecialchars($parts[3]); ?></td>
                    <td><?php echo htmlspecialchars($parts[4]); ?></td>
                    <td><?php echo htmlspecialchars($parts[5]); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<div class="footer">
    <p>Mgahawa wa Mtaani</p>
</div>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Available Orders - Mgahawa</title>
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
    <h1>Available Orders</h1>
    <p>Hizi ni agizo zilizopo (Pending) ambazo zinaweza kuchukuliwa kwa utoaji.</p>

    <?php if (empty($orders)): ?>
        <div class="success" style="background:#fff3cd;color:#856404;">Hakuna agizo zilizopo sasa.</div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Jina</th>
                    <th>Chakula</th>
                    <th>Idadi</th>
                    <th>Simu</th>
                    <th>Anuani</th>
                    <th>Tarehe</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $index => $order): ?>
                <tr>
                    <td><?php echo $index + 1; ?></td>
                    <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                    <td><?php echo htmlspecialchars($order['food_name']); ?></td>
                    <td><?php echo htmlspecialchars($order['quantity']); ?></td>
                    <td><?php echo htmlspecialchars($order['phone']); ?></td>
                    <td><?php echo htmlspecialchars($order['address']); ?></td>
                    <td><?php echo htmlspecialchars($order['order_date']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<div class="footer">
    <p>Mgahawa wa Mtaani</p>
</div>
</body>
</html>
