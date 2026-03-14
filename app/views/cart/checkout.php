<?php include 'app/views/shares/header.php'; ?>

<style>
    .checkout-container {
        max-width: 900px;
        margin: 40px auto;
    }

    .card-checkout {
        border-radius: 15px;
        border: none;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    }

    .form-control {
        border-radius: 8px;
        padding: 12px;
        border: 1px solid #e1e1e1;
    }

    .form-control:focus {
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
        border-color: #007bff;
    }

    .order-summary {
        background-color: #f8f9fa;
        border-radius: 12px;
        padding: 20px;
    }

    .btn-checkout {
        border-radius: 8px;
        padding: 12px;
        font-weight: 600;
        transition: all 0.3s;
    }
</style>

<div class="container checkout-container">
    <h2 class="mb-4" style="font-weight: 700;">Xác nhận thanh toán</h2>

    <div class="row">
        <div class="col-md-7">
            <div class="card card-checkout">
                <div class="card-body p-4">
                    <h5 class="mb-4 font-weight-bold">Thông tin giao hàng</h5>
                    <form method="POST" action="/webbanhang/Product/processCheckout" id="checkoutForm">
                        <div class="form-group">
                            <label for="name" class="small font-weight-bold">Họ và tên</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Nguyễn Văn A" required>
                        </div>

                        <div class="form-group">
                            <label for="phone" class="small font-weight-bold">Số điện thoại</label>
                            <input type="text" class="form-control" id="phone" name="phone" placeholder="Ví dụ: 0912345678" required>
                            <small id="phoneError" class="text-danger d-none">Số điện thoại phải từ 10-11 chữ số.</small>
                        </div>

                        <div class="form-group">
                            <label for="address" class="small font-weight-bold">Địa chỉ nhận hàng</label>
                            <textarea class="form-control" id="address" name="address" rows="3" placeholder="Số nhà, tên đường, phường/xã..." required></textarea>
                            <small id="addressError" class="text-danger d-none">Địa chỉ quá ngắn (tối thiểu 10 ký tự).</small>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block btn-checkout shadow-sm mt-4">
                            Xác nhận đặt hàng
                        </button>
                    </form>
                </div>
            </div>
            <a href="/webbanhang/Product/cart" class="btn btn-link text-muted mt-3 p-0">
                <i class="fas fa-chevron-left"></i> Quay lại giỏ hàng
            </a>
        </div>

        <div class="col-md-5">
            <div class="order-summary shadow-sm">
                <h5 class="font-weight-bold mb-3">Đơn hàng của bạn</h5>
                <hr>
                <?php
                $total = 0;
                if (isset($_SESSION['cart'])):
                    foreach ($_SESSION['cart'] as $item):
                        $subtotal = $item->price * $item->quantity;
                        $total += $subtotal;
                ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small"><?php echo $item->name; ?> (x<?php echo $item->quantity; ?>)</span>
                            <span class="small font-weight-bold"><?php echo number_format($subtotal, 0, ',', '.'); ?>đ</span>
                        </div>
                <?php
                    endforeach;
                endif;
                ?>
                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="font-weight-bold">Tổng thanh toán:</span>
                    <span class="text-danger font-weight-bold" style="font-size: 1.2rem;">
                        <?php echo number_format($total, 0, ',', '.'); ?> VND
                    </span>
                </div>
                <p class="text-muted small mt-3 font-italic">
                    <i class="fas fa-truck mr-1"></i> Miễn phí vận chuyển cho đơn hàng này.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('checkoutForm').onsubmit = function(e) {
        let isValid = true;

        // Kiểm tra số điện thoại (Chỉ lấy số, độ dài 10-11)
        const phone = document.getElementById('phone').value.trim();
        const phoneRegex = /^[0-9]{10,11}$/;
        const phoneError = document.getElementById('phoneError');

        if (!phoneRegex.test(phone)) {
            phoneError.classList.remove('d-none');
            isValid = false;
        } else {
            phoneError.classList.add('d-none');
        }

        // Kiểm tra địa chỉ (tối thiểu 10 ký tự)
        const address = document.getElementById('address').value.trim();
        const addressError = document.getElementById('addressError');

        if (address.length < 10) {
            addressError.classList.remove('d-none');
            isValid = false;
        } else {
            addressError.classList.add('d-none');
        }

        if (!isValid) {
            e.preventDefault(); // Ngăn form gửi đi nếu lỗi
        }
    };
</script>

<?php include 'app/views/shares/footer.php'; ?>