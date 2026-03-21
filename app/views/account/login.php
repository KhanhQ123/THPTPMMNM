<?php include 'app/views/shares/header.php'; ?>

<style>
    /* Tạo hiệu ứng nền gradient mượt mà và đảm bảo không bị vỡ layout */
    .gradient-custom {
        /* Đảm bảo chiều cao tối thiểu là 100vh trừ đi chiều cao header/footer nếu cần, 
           nhưng dùng min-vh-100 là cách an toàn nhất */
        min-vh-100: 100vh;
        background: linear-gradient(to right, rgba(106, 17, 203, 1), rgba(37, 117, 252, 1));
        display: flex;
        align-items: center;
        padding-top: 3rem;
        padding-bottom: 3rem;
    }

    .card-registration .select-input:not(.select-ghost)~.form-label-line {
        margin-top: -.45rem;
    }

    /* Điều chỉnh để nhãn (label) không bị che khuất trong form-outline */
    .form-outline .form-control:focus~.form-label,
    .form-outline .form-control.active~.form-label {
        transform: translateY(-1.25rem) scale(0.8);
        background-color: transparent;
        padding-left: 5px;
        color: #aaa;
    }
</style>

<section class="gradient-custom">
    <div class="container py-5">
        <div class="row d-flex justify-content-center align-items-center">
            <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                <div class="card bg-dark text-white shadow-lg" style="border-radius: 1rem;">
                    <div class="card-body p-5 text-center">

                        <form action="/webbanhang/account/checklogin" method="post">

                            <div class="mb-md-4 mt-md-2 pb-2">
                                <h2 class="fw-bold mb-2 text-uppercase">Đăng nhập</h2>
                                <p class="text-white-50 mb-4">Vui lòng nhập tài khoản và mật khẩu!</p>

                                <?php if (isset($_SESSION['error'])): ?>
                                    <div class="alert alert-danger shadow-sm" style="border-radius: 10px;">
                                        <i class="fas fa-exclamation-circle mr-2"></i>
                                        <?php
                                        echo $_SESSION['error'];
                                        unset($_SESSION['error']); // Xóa lỗi ngay sau khi hiển thị để không hiện lại khi F5
                                        ?>
                                    </div>
                                <?php endif; ?>

                                <div class="form-outline form-white mb-4 text-left">
                                    <label class="form-label" for="username">Tên đăng nhập</label>
                                    <input type="text" id="username" name="username" class="form-control form-control-lg" placeholder="Tên đăng nhập..." required />
                                </div>

                                <div class="form-outline form-white mb-4 text-left">
                                    <label class="form-label" for="password">Mật khẩu</label>
                                    <input type="password" id="password" name="password" class="form-control form-control-lg" placeholder="Mật khẩu..." required />
                                </div>

                                <p class="small mb-4 pb-lg-2">
                                    <a class="text-white-50" href="#!">Quên mật khẩu?</a>
                                </p>

                                <button class="btn btn-outline-light btn-lg px-5 shadow" type="submit">
                                    Đăng nhập ngay
                                </button>
                            </div>

                            <div>
                                <p class="mb-0">Chưa có tài khoản?
                                    <a href="/webbanhang/account/register" class="text-info fw-bold">Đăng ký ngay</a>
                                </p>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'app/views/shares/footer.php'; ?>