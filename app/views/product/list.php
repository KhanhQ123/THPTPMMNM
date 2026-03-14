<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="font-weight: 700;">
            <?php echo isset($categoryName) ? "Danh mục: " . htmlspecialchars($categoryName) : "Tất cả sản phẩm"; ?>
        </h2>
        <a href="/webbanhang/Product/add" class="btn btn-success shadow-sm" style="border-radius: 8px;">
            <i class="fa fa-plus"></i> Thêm sản phẩm mới
        </a>
    </div>

    <div class="row">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0" style="border-radius: 15px; overflow: hidden;">
                        <div style="height: 220px; background: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                            <?php if (!empty($product->image)): ?>
                                <img src="/webbanhang/public/images/<?php echo $product->image; ?>"
                                    class="card-img-top" alt="Product Image"
                                    style="max-width: 100%; max-height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <img src="/webbanhang/public/images/default.jpg"
                                    class="card-img-top" alt="No Image" style="opacity: 0.5; width: 50%;">
                            <?php endif; ?>
                        </div>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title mb-1">
                                <a href="/webbanhang/Product/show/<?php echo $product->id; ?>" class="text-dark font-weight-bold text-decoration-none">
                                    <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                            </h5>

                            <?php if (isset($product->category_name)): ?>
                                <small class="text-muted mb-2"><?php echo $product->category_name; ?></small>
                            <?php endif; ?>

                            <p class="card-text text-danger font-weight-bold mb-3" style="font-size: 1.1rem;">
                                <?php echo number_format($product->price, 0, ',', '.'); ?>đ
                            </p>

                            <div class="mt-auto">
                                <div class="btn-group w-100 shadow-sm" style="border-radius: 8px; overflow: hidden;">
                                    <a href="/webbanhang/Product/addtoCart/<?php echo $product->id; ?>" class="btn btn-primary btn-sm py-2">
                                        <i class="fa fa-cart-plus"></i> Mua
                                    </a>
                                    <a href="/webbanhang/Product/edit/<?php echo $product->id; ?>" class="btn btn-warning btn-sm py-2">Sửa</a>
                                    <a href="/webbanhang/Product/delete/<?php echo $product->id; ?>"
                                        class="btn btn-danger btn-sm py-2"
                                        onclick="return confirm('Xác nhận xoá sản phẩm này?');">Xoá</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                <p class="text-muted">Không có sản phẩm nào trong danh mục này.</p>
                <a href="/webbanhang/Product/" class="btn btn-outline-primary">Xem tất cả sản phẩm</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>