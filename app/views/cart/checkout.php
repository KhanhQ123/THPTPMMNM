<?php include 'app/views/shares/header.php'; ?>

<style>
    .checkout-container {
        max-width: 1000px;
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
        border-radius: 15px;
        padding: 25px;
        position: sticky;
        top: 100px;
    }

    .btn-checkout {
        border-radius: 10px;
        padding: 15px;
        font-weight: 700;
        transition: all 0.3s;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .product-item-sm {
        border-bottom: 1px solid #eee;
        padding: 10px 0;
    }

    .product-item-sm:last-child {
        border-bottom: none;
    }
</style>

<div class="container checkout-container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0 mb-4">
            <li class="breadcrumb-item"><a href="/webbanhang/Product/cart">Giỏ hàng</a></li>
            <li class="breadcrumb-item active" aria-current="page">Thanh toán</li>
        </ol>
    </nav>

    <h2 class="mb-4" style="font-weight: 800;"><i class="fas fa-check-circle text-success mr-2"></i>Xác nhận đơn hàng</h2>

    <div class="row">
        <div class="col-md-7">
            <div class="card card-checkout shadow-sm">
                <div class="card-body p-4">
                    <h5 class="mb-4 font-weight-bold"><i class="fas fa-map-marker-alt text-primary mr-2"></i>Thông tin giao hàng</h5>

                    <form method="POST" action="/webbanhang/Product/processCheckout" id="checkoutForm">

                        <?php if (isset($_POST['selected_items'])): ?>
                            <?php foreach ($_POST['selected_items'] as $itemId): ?>
                                <input type="hidden" name="selected_items[]" value="<?php echo htmlspecialchars($itemId); ?>">
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <div class="form-group mb-3">
                            <label for="name" class="small font-weight-bold text-muted">HỌ VÀ TÊN NGƯỜI NHẬN</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Nhập họ tên đầy đủ" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="phone" class="small font-weight-bold text-muted">SỐ ĐIỆN THOẠI</label>
                            <input type="text" class="form-control" id="phone" name="phone" placeholder="Ví dụ: 0912345678" required>
                            <small id="phoneError" class="text-danger d-none mt-1">Số điện thoại không hợp lệ (10-11 chữ số).</small>
                        </div>

                        <div class="form-group mb-4">
                            <label for="address" class="small font-weight-bold text-muted">ĐỊA CHỈ CHI TIẾT</label>
                            <textarea class="form-control" id="address" name="address" rows="3" placeholder="Số nhà, tên đường..." required></textarea>
                            <small id="addressError" class="text-danger d-none mt-1">Vui lòng nhập địa chỉ cụ thể hơn (tối thiểu 10 ký tự).</small>
                        </div>

                        <hr>
                        <button type="submit" class="btn btn-primary btn-block btn-checkout shadow mt-2">Xác nhận đặt hàng</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="order-summary shadow-sm border-0">
                <h5 class="font-weight-bold mb-3">Sản phẩm thanh toán</h5>
                <div class="product-list-checkout">
                    <?php
                    $total = 0;
                    $userId = $_SESSION['user_id'] ?? null;
                    $cart = ($userId && isset($_SESSION['cart'][$userId])) ? $_SESSION['cart'][$userId] : [];

                    // Lấy mảng ID sản phẩm đã chọn từ POST
                    $selectedIds = $_POST['selected_items'] ?? [];

                    if (!empty($cart)):
                        foreach ($cart as $id => $item):
                            // CHỈ HIỂN THỊ SẢN PHẨM NẰM TRONG DANH SÁCH ĐÃ CHỌN
                            if (!in_array($id, $selectedIds)) continue;

                            $subtotal = $item->price * $item->quantity;
                            $total += $subtotal;
                    ?>
                            <div class="d-flex justify-content-between align-items-center product-item-sm">
                                <div class="d-flex align-items-center">
                                    <img src="/webbanhang/public/images/<?php echo $item->image ?? 'default.jpg'; ?>"
                                        style="width: 45px; height: 45px; object-fit: cover; border-radius: 5px;" class="mr-2 border">
                                    <div>
                                        <div class="small font-weight-bold text-dark text-truncate" style="max-width: 150px;">
                                            <?php echo htmlspecialchars($item->name); ?>
                                        </div>
                                        <small class="text-muted">x<?php echo $item->quantity; ?></small>
                                    </div>
                                </div>
                                <span class="small font-weight-bold"><?php echo number_format($subtotal, 0, ',', '.'); ?>đ</span>
                            </div>
                    <?php
                        endforeach;
                    endif;
                    ?>
                </div>

                <div class="mt-4 pt-3 border-top">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="font-weight-bold h5 mb-0">Tổng cộng:</span>
                        <span class="text-danger font-weight-bold h4 mb-0">
                            <?php echo number_format($total, 0, ',', '.'); ?>đ
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('checkoutForm').onsubmit = function(e) {
        let isValid = true;
        const phone = document.getElementById('phone').value.trim();
        const address = document.getElementById('address').value.trim();

        if (!/^[0-9]{10,11}$/.test(phone)) {
            document.getElementById('phoneError').classList.remove('d-none');
            isValid = false;
        } else {
            document.getElementById('phoneError').classList.add('d-none');
        }

        if (address.length < 10) {
            document.getElementById('addressError').classList.remove('d-none');
            isValid = false;
        } else {
            document.getElementById('addressError').classList.add('d-none');
        }

        if (!isValid) e.preventDefault();
    };
</script>

<?php include 'app/views/shares/footer.php'; ?>