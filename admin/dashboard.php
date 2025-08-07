<?php
session_start();
include '../includes/db_connect.php';

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'staff'])) {
    header("Location: ../login.php");
    exit();
}

// Tổng quan
$stmt = $conn->prepare("SELECT COUNT(*) as total_orders FROM orders");
$stmt->execute();
$total_orders = $stmt->fetch(PDO::FETCH_ASSOC)['total_orders'];

$stmt = $conn->prepare("SELECT COUNT(*) as pending_orders FROM orders WHERE status = 'pending'");
$stmt->execute();
$pending_orders = $stmt->fetch(PDO::FETCH_ASSOC)['pending_orders'];

$stmt = $conn->prepare("SELECT COUNT(*) as total_products FROM products");
$stmt->execute();
$total_products = $stmt->fetch(PDO::FETCH_ASSOC)['total_products'];

$stmt = $conn->prepare("SELECT COUNT(*) as total_users FROM users");
$stmt->execute();
$total_users = $stmt->fetch(PDO::FETCH_ASSOC)['total_users'];

$cart_count = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}

// 🗓️ Lấy tuần được chọn hoặc tuần hiện tại
$selected_week = isset($_GET['week']) ? $_GET['week'] : date('Y-\WW');
preg_match('/(\d{4})-W(\d{2})/', $selected_week, $matches);
$year = $matches[1] ?? date('Y');
$week = $matches[2] ?? date('W');

// Xác định ngày bắt đầu và kết thúc tuần
$start_date = (new DateTime())->setISODate($year, $week, 1)->format('Y-m-d');
$end_date = (new DateTime())->setISODate($year, $week, 7)->format('Y-m-d');

// Truy vấn doanh thu theo ngày trong tuần
$stmt = $conn->prepare("
    SELECT DATE(order_date) as day, SUM(total_amount) as revenue
    FROM orders
    WHERE status = 'Completed' AND DATE(order_date) BETWEEN ? AND ?
    GROUP BY DATE(order_date)
    ORDER BY day ASC
");
$stmt->execute([$start_date, $end_date]);
$weeklyResults = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Khởi tạo mảng 7 ngày trong tuần (đảm bảo có cả ngày không có đơn)
$weeklyLabels = [];
$weeklyRevenue = [];

$period = new DatePeriod(
    new DateTime($start_date),
    new DateInterval('P1D'),
    (new DateTime($end_date))->modify('+1 day')
);

foreach ($period as $date) {
    $formatted = $date->format('Y-m-d');
    $weeklyLabels[] = $formatted;
    $found = false;
    foreach ($weeklyResults as $row) {
        if ($row['day'] === $formatted) {
            $weeklyRevenue[] = (float)$row['revenue'];
            $found = true;
            break;
        }
    }
    if (!$found) $weeklyRevenue[] = 0;
}

// Truy vấn sản phẩm bán ra
$stmt = $conn->prepare("
    SELECT products.product_name, SUM(order_details.quantity) as quantity_sold
    FROM order_details
    JOIN products ON order_details.product_id = products.product_id
    GROUP BY products.product_name
    ORDER BY quantity_sold DESC
    LIMIT 10
");
$stmt->execute();
$productResults = $stmt->fetchAll(PDO::FETCH_ASSOC);
$productLabels = [];
$productSales = [];

foreach ($productResults as $row) {
    $productLabels[] = $row['product_name'];
    $productSales[] = $row['quantity_sold'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Store Management</title>
    <link rel="stylesheet" href="../assets/css/all.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="admin-container">
        <aside class="sidebar">
            <h3>Management</h3>
            <nav>
                <a href="../index.php"><i class="fas fa-home"></i> Home</a>
                <a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="orders.php"><i class="fas fa-shopping-bag"></i> Orders<?= $pending_orders > 0 ? " ($pending_orders)" : ""; ?></a>
                <a href="products.php"><i class="fas fa-box"></i> Products</a>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="users.php"><i class="fas fa-users"></i> Users</a>
                <?php endif; ?>
                <a href="../login.php?logout=1"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </aside>
        <main class="admin-content">
            <header>
                <h1>Dashboard</h1>
                <div class="hamburger" id="hamburger">
                    <i class="fas fa-bars"></i>
                </div>
            </header>
            <section class="welcome">
                <h2>Welcome, <?= htmlspecialchars($_SESSION['username']); ?>!</h2>
                <p>Role: <?= htmlspecialchars($_SESSION['role']); ?></p>
            </section>
            <?php if ($pending_orders > 0): ?>
                <div class="notification">
                    There are <?= $pending_orders; ?> new pending orders! 
                    <a href="orders.php">View now</a>
                </div>
            <?php endif; ?>
            <section class="dashboard-stats">
                <div class="stat-card"><h3>Total Orders</h3><p><?= $total_orders; ?></p></div>
                <div class="stat-card"><h3>Pending Orders</h3><p><?= $pending_orders; ?></p></div>
                <div class="stat-card"><h3>Total Products</h3><p><?= $total_products; ?></p></div>
                <div class="stat-card"><h3>Total Users</h3><p><?= $total_users; ?></p></div>
            </section>

            <!-- 📅 Biểu đồ doanh thu theo tuần -->
            <section class="chart-section">
                <h2>Doanh thu tuần: <?= htmlspecialchars($selected_week) ?></h2>
                <form method="GET" class="week-selector">
                    <label for="week">Chọn tuần:</label>
                    <input type="week" name="week" id="week" value="<?= $selected_week ?>">
                    <button type="submit">Xem</button>
                </form>
                <canvas id="weeklyRevenueChart" width="200" height="50"></canvas>
            </section>
        </main>
    </div>

    <a href="../cart.php" class="cart-icon">
        <i class="fas fa-shopping-cart"></i>
        <?php if ($cart_count > 0): ?>
            <span class="badge"><?= $cart_count; ?></span>
        <?php endif; ?>
    </a>

    <div class="toast" id="toast"></div>
    <script src="../assets/js/common.js"></script>
    <script src="../assets/js/admin.js"></script>
    <script>
        document.getElementById('hamburger').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('active');
        });

        // 🔢 Doanh thu theo tuần
        new Chart(document.getElementById('weeklyRevenueChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: <?= json_encode($weeklyLabels); ?>,
                datasets: [{
                    label: 'Doanh thu (VND)',
                    data: <?= json_encode($weeklyRevenue); ?>,
                    backgroundColor: '#42a5f5'
                }]
            }
        });
    </script>
</body>
</html>
