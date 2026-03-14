<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Tối giản Footer */
        .main-footer {
            background-color: #ffffff;
            border-top: 1px solid #eee;
            padding: 40px 0 20px;
            margin-top: 50px;
            color: #6c757d;
            font-size: 0.9rem;
        }

        .footer-logo {
            font-weight: 700;
            color: #333;
            font-size: 1.2rem;
            text-decoration: none !important;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 8px;
        }

        .footer-links a {
            color: #6c757d;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: #007bff;
        }

        .social-icons a {
            color: #adb5bd;
            margin-right: 15px;
            font-size: 1.1rem;
            transition: color 0.3s;
        }

        .social-icons a:hover {
            color: #007bff;
        }

        .copyright {
            border-top: 1px solid #f8f9fa;
            padding-top: 20px;
            margin-top: 20px;
            font-size: 0.8rem;
        }
    </style>
</head>

<body>
    <footer class="main-footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <a href="#" class="footer-logo">Nguyễn Khánh Quỳnh - 2693.</a>
                    <p class="mt-3">Cung cấp các sản phẩm chất lượng cao với trải nghiệm mua sắm tối giản và hiện đại.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>

                <div class="col-md-4 mb-4 text-md-center">
                    <h5>Liên kết</h5>
                    <ul class="footer-links mt-3">
                        <li><a href="/webbanhang/Product/">Tất cả sản phẩm</a></li>
                        <li><a href="/webbanhang/Product/cart">Giỏ hàng</a></li>
                        <li><a href="#">Chính sách bảo mật</a></li>
                    </ul>
                </div>

                <div class="col-md-4 mb-4 text-md-right">
                    <h5>Hỗ trợ</h5>
                    <ul class="footer-links mt-3">
                        <li>Email: support@store.com</li>
                        <li>Hotline: 1900 1234</li>
                        <li>Địa chỉ: Quận 1, TP. Hồ Chí Minh</li>
                    </ul>
                </div>
            </div>

            <div class="row">
                <div class="col-12 text-center copyright">
                    <p>&copy; <?php echo date("Y"); ?> NKQ STORE. All rights reserved. Designed with ❤️</p>
                </div>
            </div>
        </div>
    </footer>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>