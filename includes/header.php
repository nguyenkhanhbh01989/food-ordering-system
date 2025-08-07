<?php
include 'db_connect.php';

$full_name = '';
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT full_name FROM users WHERE user_id = :user_id");
    $stmt->execute([':user_id' => $_SESSION['user_id']]);
    $full_name = $stmt->fetchColumn() ?: $_SESSION['username'];
}
?>

<header class="main-header">
    <div class="header-container">
        <h1 class="logo"><i class="fas fa-bowl-food"></i> Choén Food</h1>

        <input type="checkbox" id="menu-toggle" />
        <label for="menu-toggle" class="menu-icon"><i class="fas fa-bars"></i></label>

        <nav class="nav-bar">
            <?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'staff'])): ?>
                <a href="admin/dashboard.php"><i class="fas fa-tools"></i> Quản trị</a>
            <?php endif; ?>
            <a href="/beverage_shop/index.php"><i class="fas fa-home"></i> Trang chủ</a>
            <a href="/beverage_shop/cart.php"><i class="fas fa-shopping-cart"></i> Giỏ hàng</a>
            <?php if (isset($_SESSION['username'])): ?>
                <a href="/beverage_shop/order_history.php"><i class="fas fa-clock"></i> Đơn đã đặt</a>
                <div class="user-menu">
                    <div class="dropdown-toggle">
                        <i class="fas fa-user-circle"></i>
                        <span><?php echo htmlspecialchars($full_name); ?></span>
                        <i class="fas fa-caret-down"></i>
                    </div>
                    <div class="dropdown-menu">
                        <a href="/beverage_shop/profile.php"><i class="fas fa-id-card"></i> Hồ sơ</a>
                        <a href="/beverage_shop/login.php?logout=1"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="/beverage_shop/login.php"><i class="fas fa-sign-in-alt"></i> Đăng nhập</a>
                <a href="/beverage_shop/register.php"><i class="fas fa-user-plus"></i> Đăng ký</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<style>
    * {
        box-sizing: border-box;
    }
    .main-header {
        background: linear-gradient(to right, #2c3e50, #2980b9);
        color: white;
        padding: 12px 0;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }
    .header-container {
        max-width: 1100px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 20px;
        flex-wrap: wrap;
    }
    .logo {
        font-size: 24px;
        display: flex;
        align-items: center;
    }
    .logo i {
        margin-right: 10px;
        color: #f1c40f;
    }

    #menu-toggle {
        display: none;
    }
    .menu-icon {
        display: none;
        font-size: 24px;
        cursor: pointer;
    }

    .nav-bar {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
        align-items: center;
    }
    .nav-bar a {
        color: white;
        text-decoration: none;
        font-weight: 500;
        display: flex;
        align-items: center;
        transition: opacity 0.2s;
    }
    .nav-bar a i {
        margin-right: 6px;
    }
    .nav-bar a:hover {
        opacity: 0.8;
    }

    .user-menu {
        position: relative;
        display: inline-block;
    }
    .dropdown-toggle {
        display: flex;
        align-items: center;
        cursor: pointer;
    }
    .dropdown-toggle span {
        margin: 0 6px;
    }
    .dropdown-menu {
        position: absolute;
        right: 0;
        top: 38px;
        background-color: white;
        color: #333;
        display: none;
        min-width: 160px;
        border-radius: 6px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        z-index: 1000;
    }
    .dropdown-menu a {
        display: flex;
        align-items: center;
        padding: 10px 14px;
        color: #333;
        text-decoration: none;
    }
    .dropdown-menu a i {
        margin-right: 8px;
    }
    .dropdown-menu a:hover {
        background-color: #f5f5f5;
    }

    .user-menu:hover .dropdown-menu {
        display: block;
    }

    @media (max-width: 768px) {
        .menu-icon {
            display: block;
            color: white;
        }
        .nav-bar {
            width: 100%;
            flex-direction: column;
            display: none;
        }
        #menu-toggle:checked ~ .nav-bar {
            display: flex;
        }
        .nav-bar a,
        .user-menu {
            width: 100%;
            justify-content: flex-start;
            padding: 8px 0;
        }
        .dropdown-menu {
            position: relative;
            top: 0;
        }
    }
</style>

<script>
    document.addEventListener('click', function(e) {
        const toggle = document.querySelector('.dropdown-toggle');
        const menu = document.querySelector('.dropdown-menu');
        if (toggle.contains(e.target)) {
            e.preventDefault();
            menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        } else if (!menu.contains(e.target)) {
            menu.style.display = 'none';
        }
    });
</script>
