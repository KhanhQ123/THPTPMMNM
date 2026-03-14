<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-4">
    <h1>Giỏ hàng</h1>

    <?php if (!empty($cart)) : ?>
        <ul class="list-group">
            <?php foreach ($cart as $id => $item): ?>
                <li class="list-group-item">
                    <div class="d-flex justify-content-between align-items-start">
                        <h2><?php echo htmlspecialchars($item->name, ENT_QUOTES, 'UTF-8'); ?></h2>
                        <a href="/webbanhang/Product/clearItem/<?php echo $id; ?>"
                            class="btn btn-sm btn-danger"
                            onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này khỏi giỏ hàng?')">
                            &times;
                        </a>
                    </div>

                    <?php if (!empty($item->image)): ?>
                        <img src="/webbanhang/public/images/<?php echo $item->image; ?>" alt="Product Image" style="max-width: 150px;">
                    <?php endif; ?>

                    <p class="mt-2">Giá: <?php echo number_format($item->price, 0, ',', '.'); ?> VND</p>

                    <p>Số lượng:
                        <a href="/webbanhang/Product/removeFromCart/<?php echo $id; ?>" class="btn btn-sm btn-outline-danger">-</a>
                        <span class="mx-2"><?php echo htmlspecialchars($item->quantity, ENT_QUOTES, 'UTF-8'); ?></span>
                        <a href="/webbanhang/Product/addToCart/<?php echo $id; ?>" class="btn btn-sm btn-outline-success">+</a>
                    </p>

                    <p><strong>Thành tiền: <?php echo number_format($item->price * $item->quantity, 0, ',', '.'); ?> VND</strong></p>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="mt-4">
            <a href="/webbanhang/Product" class="btn btn-secondary">Tiếp tục mua sắm</a>
            <a href="/webbanhang/Product/checkout" class="btn btn-primary">Tiến hành thanh toán</a>
        </div>

    <?php else: ?>
        <div class="alert alert-info">
            Giỏ hàng của bạn đang trống.
            <br>
            <a href="/webbanhang/Product" class="btn btn-primary mt-2">Quay lại cửa hàng</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'app/views/shares/footer.php'; ?>