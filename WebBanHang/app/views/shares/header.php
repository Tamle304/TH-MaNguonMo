<?php
require_once 'app/helpers/SessionHelper.php';
SessionHelper::start();

$user = SessionHelper::currentUser();

$cartCount = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += $item['quantity'];
    }
}

$success = SessionHelper::flash('flash_success');
$error = SessionHelper::flash('flash_error');
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>ShopTech</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="/public/css/auth-admin.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f3f4f6;
            font-family: Arial, Helvetica, sans-serif;
            color: #1f2937;
        }

        .top-bar {
            background: #991b1b;
            color: white;
            font-size: 13px;
            padding: 7px 0;
        }

        .main-header {
            background: linear-gradient(90deg, #d70018, #ef233c);
            padding: 14px 0;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
        }

        .header-content {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .brand-logo {
            color: #fff;
            font-size: 30px;
            font-weight: 900;
            text-decoration: none;
        }

        .brand-logo span {
            background: white;
            color: #d70018;
            padding: 2px 8px;
            border-radius: 8px;
        }

        .brand-logo:hover {
            color: white;
            text-decoration: none;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
            margin-left: auto;
        }

        .header-btn {
            color: white;
            background: rgba(255,255,255,0.17);
            padding: 10px 13px;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: 0.25s;
        }

        .header-btn:hover {
            color: white;
            background: rgba(255,255,255,0.28);
            text-decoration: none;
        }

        .cart-badge {
            background: white;
            color: #d70018;
            border-radius: 999px;
            padding: 2px 7px;
            font-size: 12px;
            font-weight: 900;
        }

        .user-box {
            color: white;
            display: flex;
            align-items: center;
            gap: 9px;
            background: rgba(255,255,255,0.18);
            padding: 7px 12px;
            border-radius: 14px;
        }

        .user-box:hover {
            color: white;
            text-decoration: none;
            background: rgba(255,255,255,0.28);
        }

        .user-box img {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
            background: white;
        }

        .page-wrapper {
            min-height: 70vh;
        }
    </style>
</head>

<body>

<div class="top-bar">
    <div class="container d-flex justify-content-between flex-wrap">
        <div>
            <span><i class="fa-solid fa-circle-check"></i> Hàng chính hãng</span>
            <span class="ml-3"><i class="fa-solid fa-truck-fast"></i> Giao nhanh</span>
        </div>

        <div>
            Hotline: 1800 2097
        </div>
    </div>
</div>

<header class="main-header">
    <div class="container">
        <div class="header-content">
            <a href="/index.php?url=Product" class="brand-logo">
                Shop<span>Tech</span>
            </a>

            <div class="header-actions">
                <a href="/index.php?url=Product" class="header-btn">
                    <i class="fa-solid fa-house"></i> Trang chủ
                </a>

                <a href="/index.php?url=Product/cart" class="header-btn">
                    <i class="fa-solid fa-cart-shopping"></i> Giỏ hàng
                    <?php if ($cartCount > 0): ?>
                        <span class="cart-badge"><?php echo $cartCount; ?></span>
                    <?php endif; ?>
                </a>

                <?php if ($user && ($user->role ?? '') === 'admin'): ?>
                   <a href="/index.php?url=Product/add" class="header-btn">
    <i class="fa-solid fa-plus"></i> Thêm SP
</a>

<a href="/index.php?url=Category" class="header-btn">
    <i class="fa-solid fa-list"></i> Danh mục
</a>

<a href="/index.php?url=Product/orders" class="header-btn">
    <i class="fa-solid fa-receipt"></i> Đơn hàng
</a>

                    <a href="/index.php?url=Admin/users" class="header-btn">
                        <i class="fa-solid fa-users-gear"></i> Users
                    </a>
                <?php endif; ?>

                <?php if ($user): ?>
                    <a href="/index.php?url=User/profile" class="user-box text-decoration-none">
                        <?php if (!empty($user->avatar)): ?>
                            <img src="/<?php echo htmlspecialchars($user->avatar, ENT_QUOTES, 'UTF-8'); ?>" alt="Avatar">
                        <?php else: ?>
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user->name); ?>&background=ffffff&color=d70018" alt="Avatar">
                        <?php endif; ?>

                        <span><?php echo htmlspecialchars($user->name, ENT_QUOTES, 'UTF-8'); ?></span>
                    </a>

                    <a href="/index.php?url=Auth/logout" class="header-btn">
                        <i class="fa-solid fa-right-from-bracket"></i> Thoát
                    </a>
                <?php else: ?>
                    <a href="/index.php?url=Auth/login" class="header-btn">
                        <i class="fa-solid fa-right-to-bracket"></i> Đăng nhập
                    </a>

                    <a href="/index.php?url=Auth/register" class="header-btn">
                        <i class="fa-solid fa-user-plus"></i> Đăng ký
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<div class="page-wrapper">
    <div class="container mt-3">
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>
    </div>