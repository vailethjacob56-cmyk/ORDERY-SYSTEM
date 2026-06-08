<?php
session_start();

if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$orders_file = 'orders.txt';

if(isset($_GET['deliver'])) {
    $line_number = intval($_GET['deliver']);
    $lines = file($orders_file);
    if(isset($lines[$line_number])) {
        $parts = explode('|', $lines[$line_number]);
        if(count($parts) >= 7) {
            $parts[6] = "Delivered\n";
            $lines[$line_number] = implode('|', $parts);
            file_put_contents($orders_file, implode('', $lines));
        }
    }
    header("Location: admin.php");
    exit();
}

if(isset($_GET['delete'])) {
    $line_number = intval($_GET['delete']);
    $lines = file($orders_file);
    if(isset($lines[$line_number])) {
        unset($lines[$line_number]);
        file_put_contents($orders_file, implode('', $lines));
    }
    header("Location: admin.php");
    exit();
}

$orders = [];
if(file_exists($orders_file)) {
    $orders = file($orders_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Orders</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>Admin Panel</h2>
    <div>
        <a href="index.php">View Site</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h2>Kila Agizo</h2>

    <?php if(empty($orders)): ?>
        <div class="success" style="background:#fff3cd;color:#856404;border-color:#ffeeba;">
            Hakuna agizo lolote sasa hivi.
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Jina</th>
                    <th>Chakula</th>
                    <th>Idadi</th>
                    <th>Simu</th>
                    <th>Anuani</th>
                    <th>Tarehe</th>
                    <th>Hali</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $index => $line): ?>
                    <?php $parts = explode('|', $line); ?>
                    <?php if(count($parts) < 7) continue; ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><?php echo htmlspecialchars($parts[0]); ?></td>
                        <td><?php echo htmlspecialchars($parts[1]); ?></td>
                        <td><?php echo htmlspecialchars($parts[2]); ?></td>
                        <td><?php echo htmlspecialchars($parts[3]); ?></td>
                        <td><?php echo htmlspecialchars($parts[4]); ?></td>
                        <td><?php echo htmlspecialchars($parts[5]); ?></td>
                        <td>
                            <?php if(trim($parts[6]) === 'Pending'): ?>
                                <span class="status-badge pending">Pending</span>
                            <?php else: ?>
                                <span class="status-badge delivered">Delivered</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if(trim($parts[6]) === 'Pending'): ?>
                                <a class="btn-small btn-green" href="admin.php?deliver=<?php echo $index; ?>">Deliver</a>
                            <?php endif; ?>
                            <a class="btn-small" style="background:red;color:white;" href="admin.php?delete=<?php echo $index; ?>" onclick="return confirm('Delete this order?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
    <?php endif; ?>
</div>

<div class="footer">
    <p>Mgahawa wa Mtaani - Admin Dashboard</p>
</div>

</body>
</html>
