<?php
session_start();
include 'includes/db_connect.php'; // Kết nối CSDL

// Xử lý khi người dùng thêm sản phẩm vào giỏ hàng
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = 1;

    $stmt = $conn->prepare("SELECT product_id, product_name, price FROM products WHERE product_id = :id");
    $stmt->execute([':id' => $product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($product) {
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = [
                'name' => $product['product_name'],
                'price' => $product['price'],
                'quantity' => $quantity
            ];
        }
        $success = $product['product_name'];
    }
}

// Tính tổng số lượng sản phẩm trong giỏ hàng
$cart_count = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}

// Xử lý lọc sản phẩm theo mục
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$sql = "SELECT p.product_id, p.product_name, p.price, p.size, p.image, c.category_name 
        FROM products p 
        JOIN categories c ON p.category_id = c.category_id";

if ($filter !== 'all') {
    $category_map = [
        'main' => 1,
        'fast' => 2,
        'drink' => 3,
        'side' => 4
    ];
    if (isset($category_map[$filter])) {
        $sql .= " WHERE p.category_id = " . intval($category_map[$filter]);
    }
}

$stmt = $conn->prepare($sql);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home - Drink Store</title>
    <link rel="stylesheet" href="assets/css/all.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin: 20px 0;
            justify-content: center;
        }
        .filter-bar a {
            display: inline-flex;
            align-items: center;
            padding: 10px 16px;
            border: 1px solid #ccc;
            border-radius: 20px;
            text-decoration: none;
            background-color: #f9f9f9;
            transition: background 0.3s;
            font-weight: 500;
            color: #333;
        }
        .filter-bar a:hover {
            background-color: #e0f2ff;
            border-color: #90caf9;
        }
        .filter-bar i {
            margin-right: 8px;
        }
        .product-list {
            display: flex;
            flex-wrap: wrap;
            gap: 24px;
            justify-content: center;
        }
        .product {
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 16px;
            width: 240px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
            text-align: center;
        }
        .product img {
            max-width: 100%;
            height: 140px;
            object-fit: cover;
            border-radius: 8px;
        }
        .add-to-cart-form button {
            margin-top: 8px;
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            background-color: #4caf50;
            color: white;
            font-weight: 500;
            cursor: pointer;
        }
        .add-to-cart-form button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <header>
        <?php include 'includes/header.php'; ?>
    </header>

    <main>
        <h2 style="text-align:center;">🛒 List of Dishes</h2>

        <div class="filter-bar">
            <a href="index.php?filter=all"><i class="fas fa-th-large"></i> Tất cả</a>
            <a href="index.php?filter=main"><i class="fas fa-utensils"></i> Món chính</a>
            <a href="index.php?filter=fast"><i class="fas fa-hamburger"></i> Ăn nhanh</a>
            <a href="index.php?filter=side"><i class="fas fa-lemon"></i> Ăn kèm</a>
            <a href="index.php?filter=drink"><i class="fas fa-coffee"></i> Đồ uống</a>
        </div>

        <?php if (isset($success)): ?>
            <p class="success-message" style="display: none;" data-product="<?php echo htmlspecialchars($success); ?>"></p>
        <?php endif; ?>

        <div class="product-list">
            <?php foreach ($products as $product): ?>
                <div class="product">
                    <img src="assets/images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                    <h3><a href="product_detail.php?id=<?php echo $product['product_id']; ?>"><?php echo htmlspecialchars($product['product_name']); ?></a></h3>
                    <p>Category: <?php echo htmlspecialchars($product['category_name']); ?></p>
                    <p>Size: <?php echo htmlspecialchars($product['size']); ?></p>
                    <p>Price: <?php echo number_format($product['price'], 0, ',', '.'); ?> VND</p>
                    <form method="POST" action="" class="add-to-cart-form">
                        <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                        <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['product_name']); ?>">
                        <button type="submit" name="add_to_cart">Add to Cart</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <a href="cart.php" class="cart-icon">
        <i class="fas fa-shopping-cart"></i>
        <?php if ($cart_count > 0): ?>
            <span class="badge"><?php echo $cart_count; ?></span>
        <?php endif; ?>
    </a>

    <div class="toast" id="toast"></div>

    <footer>
        <?php include 'includes/footer.php'; ?>
    </footer>

    <script src="assets/js/common.js"></script>
    <script src="assets/js/index.js"></script>
</body>
</html>
