<?php include 'app/views/shares/header.php'; ?>

<style>
    .gradient-custom {
        min-height: 100vh;
        background: linear-gradient(to right, rgba(106, 17, 203, 1), rgba(37, 117, 252, 1));
        display: flex;
        align-items: center;
        padding-top: 3rem;
        padding-bottom: 3rem;
    }

    .error-list {
        list-style: none;
        padding: 0;
        margin-bottom: 0;
    }

    /* Giới hạn chiều rộng của form để không bị quá to khi dàn hàng dọc */
    .register-card {
        max-width: 500px;
        margin: auto;
    }
</style>

<section class="gradient-custom">
    <div class="container py-5">
        <div class="row d-flex justify-content-center align-items-center">
            <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                <div class="card bg-dark text-white shadow-lg register-card" style="border-radius: 1rem;">
                    <div class="card-body p-5 text-center">

                        <h2 class="fw-bold mb-2 text-uppercase">Đăng ký</h2>
                        <p class="text-white-50 mb-4">Tạo tài khoản mới để bắt đầu mua sắm!</p>

                        <?php if (isset($errors)): ?>
                            <div class="alert alert-danger bg-danger text-white border-0 mb-4">
                                <ul class="error-list text-left">
                                    <?php foreach ($errors as $err): ?>
                                        <li><i class="fas fa-exclamation-triangle mr-2"></i><?php echo $err; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="/webbanhang/account/save" method="post">

                            <div class="form-outline form-white mb-4 text-left">
                                <label class="form-label" for="fullname">Họ và tên</label>
                                <input type="text" id="fullname" name="fullname"
                                    class="form-control form-control-lg" placeholder="Nhập họ và tên" required />
                            </div>

                            <div class="form-outline form-white mb-4 text-left">
                                <label class="form-label" for="username">Tên đăng nhập</label>
                                <input type="text" id="username" name="username"
                                    class="form-control form-control-lg" placeholder="Nhập username" required />
                            </div>

                            <div class="form-outline form-white mb-4 text-left">
                                <label class="form-label" for="password">Mật khẩu</label>
                                <input type="password" id="password" name="password"
                                    class="form-control form-control-lg" placeholder="Nhập mật khẩu" required />
                            </div>

                            <div class="form-outline form-white mb-4 text-left">
                                <label class="form-label" for="confirmpassword">Xác nhận mật khẩu</label>
                                <input type="password" id="confirmpassword" name="confirmpassword"
                                    class="form-control form-control-lg" placeholder="Nhập lại mật khẩu" required />
                            </div>

                            <div class="mt-4">
                                <button class="btn btn-outline-light btn-lg px-5 shadow-sm w-100" type="submit">
                                    Đăng ký ngay
                                </button>
                            </div>

                            <div class="mt-4">
                                <p class="mb-0">Đã có tài khoản?
                                    <a href="/webbanhang/account/login" class="text-info fw-bold">Quay lại Đăng nhập</a>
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