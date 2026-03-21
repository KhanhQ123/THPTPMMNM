<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 0.8rem 1rem;
        }

        .navbar-brand {
            font-weight: 700;
            color: #333 !important;
            letter-spacing: -0.5px;
        }

        .nav-link {
            font-weight: 500;
            transition: color 0.3s ease;
            color: #555 !important;
            cursor: pointer;
        }

        .nav-link:hover {
            color: #007bff !important;
        }

        .cart-btn {
            position: relative;
            background: #f8f9fa;
            border-radius: 50px;
            padding: 8px 18px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
        }

        .cart-btn:hover {
            background: #007bff;
            color: white !important;
            text-decoration: none;
        }

        .badge-cart {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: #ff4757;
            color: white;
            border-radius: 50%;
            min-width: 18px;
            height: 18px;
            padding: 2px;
            font-size: 0.65rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .dropdown-menu {
            border-radius: 12px;
            margin-top: 10px;
        }

        @media (min-width: 992px) {
            .nav-item.dropdown:hover .dropdown-menu {
                display: block;
                margin-top: 0;
                animation: fadeIn 0.3s;
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <?php
    if (file_exists('app/models/CategoryModel.php')) {
        require_once 'app/models/CategoryModel.php';
        $database_h = new Database();
        $db_h = $database_h->getConnection();
        $categoryModel_h = new CategoryModel($db_h);
        $categories_nav = $categoryModel_h->getAllCategories();
    }
    ?>

    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/webbanhang/Product/">
                <i class="fas fa-store mr-2 text-primary"></i>NKQ STORE
            </a>

            <button class="navbar-toggler border-0" type="button" data-toggle="collapse"
                data-target="#navbarNav" aria-controls="navbarNav"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/webbanhang/Product/">Sản phẩm</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-list-ul mr-1"></i> Danh mục
                        </a>
                        <div class="dropdown-menu border-0 shadow" aria-labelledby="navbarDropdown" style="min-width: 220px;">
                            <?php if (SessionHelper::isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                                <a class="dropdown-item py-2 text-primary font-weight-bold" href="/webbanhang/Category/add">
                                    <i class="fas fa-plus-circle mr-2"></i>Thêm danh mục mới
                                </a>
                                <div class="dropdown-divider"></div>
                            <?php endif; ?>

                            <div style="max-height: 250px; overflow-y: auto;">
                                <?php if (!empty($categories_nav)): ?>
                                    <?php foreach ($categories_nav as $cat): ?>
                                        <a class="dropdown-item py-2" href="/webbanhang/Product/category/<?php echo $cat->id; ?>">
                                            <i class="fas fa-angle-right mr-2 text-muted small"></i>
                                            <?php echo htmlspecialchars($cat->name, ENT_QUOTES, 'UTF-8'); ?>
                                        </a>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <span class="dropdown-item disabled text-muted italic small">Chưa có danh mục</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </li>

                    <?php if (SessionHelper::isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/webbanhang/Product/history">
                                <i class="fas fa-tasks mr-1"></i> Quản lý đơn hàng
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>

                <?php
                $total_quantity = 0;
                if (SessionHelper::isLoggedIn() && isset($_SESSION['user_id'])) {
                    $userId = $_SESSION['user_id'];
                    if (isset($_SESSION['cart'][$userId]) && is_array($_SESSION['cart'][$userId])) {
                        foreach ($_SESSION['cart'][$userId] as $item) {
                            $total_quantity += is_object($item) ? $item->quantity : ($item['quantity'] ?? 0);
                        }
                    }
                }
                ?>

                <div class="navbar-nav ml-auto align-items-center">
                    <?php if (SessionHelper::isLoggedIn()): ?>
                        <a href="/webbanhang/Product/cart" class="nav-link cart-btn border-0 shadow-sm mr-2">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="d-lg-none ml-2">Giỏ hàng</span>
                            <?php if ($total_quantity > 0): ?>
                                <span class="badge-cart">
                                    <?php echo $total_quantity > 99 ? '99+' : $total_quantity; ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    <?php else: ?>
                        <a href="/webbanhang/account/login" class="nav-link cart-btn border-0 shadow-sm mr-2 text-primary" title="Đăng nhập để xem giỏ hàng">
                            <i class="fas fa-shopping-cart mr-1"></i>
                            <small class="font-weight-bold">Login to Cart</small>
                        </a>
                    <?php endif; ?>

                    <?php if (SessionHelper::isLoggedIn()): ?>
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle font-weight-bold" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                                <i class="fas fa-user-circle mr-1"></i>
                                <?php echo $_SESSION['username']; ?>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right border-0 shadow" aria-labelledby="userDropdown">

                                <?php if ($_SESSION['role'] == 'user'): ?>
                                    <a class="dropdown-item" href="/webbanhang/Product/history">
                                        <i class="fas fa-history mr-2"></i> Lịch sử mua hàng
                                    </a>
                                    <div class="dropdown-divider"></div>
                                <?php endif; ?>

                                <a class="dropdown-item text-danger" href="/webbanhang/account/logout">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Đăng xuất
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/webbanhang/account/login">
                                <i class="fas fa-sign-in-alt mr-1"></i> Login
                            </a>
                        </li>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>

</html>