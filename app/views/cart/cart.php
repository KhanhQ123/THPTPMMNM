<?php include_once 'app/views/shares/header.php'; ?>

<div class="container mt-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="font-weight: 700;"><i class="fas fa-shopping-cart mr-2 text-primary"></i>Giỏ hàng của bạn</h2>
        <a href="/webbanhang/Product" class="btn btn-outline-secondary btn-sm shadow-sm" style="border-radius: 8px;">
            <i class="fas fa-arrow-left mr-1"></i> Tiếp tục mua sắm
        </a>
    </div>

    <?php if (!empty($cart)) : ?>
        <form action="/webbanhang/Product/checkout" method="POST">
            <div class="row">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0" style="border-radius: 15px;">
                        <div class="table-responsive">
                            <table class="table table-borderless align-middle mb-0">
                                <thead class="bg-light text-muted">
                                    <tr>
                                        <th class="py-3 px-4" style="width: 50px;">
                                            <input type="checkbox" id="selectAll" checked style="transform: scale(1.2); cursor:pointer;">
                                        </th>
                                        <th class="py-3">Sản phẩm</th>
                                        <th class="py-3 text-center">Số lượng</th>
                                        <th class="py-3 text-right">Giá</th>
                                        <th class="py-3 text-right px-4">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($cart as $id => $item):
                                        // Đồng bộ trạng thái: 1 là đang bán, còn lại là ngừng bán
                                        $isAvailable = (isset($item->status) && $item->status == 1);
                                        $subtotal = $item->price * $item->quantity;
                                    ?>
                                        <tr class="border-bottom item-row <?php echo !$isAvailable ? 'bg-light text-muted' : ''; ?>">
                                            <td class="py-4 px-4 align-middle">
                                                <?php if ($isAvailable): ?>
                                                    <input type="checkbox" class="item-checkbox"
                                                        data-price="<?php echo $subtotal; ?>"
                                                        name="selected_items[]"
                                                        value="<?php echo $id; ?>" checked
                                                        style="transform: scale(1.2); cursor:pointer;">
                                                <?php else: ?>
                                                    <i class="fas fa-ban text-danger" title="Ngừng kinh doanh"></i>
                                                <?php endif; ?>
                                            </td>
                                            <td class="py-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="rounded border shadow-sm" style="width: 75px; height: 75px; overflow: hidden; position: relative; background: #fff;">
                                                        <img src="/webbanhang/public/images/<?php echo $item->image ?? 'default.jpg'; ?>"
                                                            style="width: 100%; height: 100%; object-fit: cover; <?php echo !$isAvailable ? 'filter: grayscale(100%); opacity: 0.5;' : ''; ?>">

                                                        <?php if (!$isAvailable): ?>
                                                            <div style="position: absolute; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); color:white; font-size:9px; display:flex; align-items:center; justify-content:center; font-weight:bold; text-align:center; padding: 2px;">
                                                                NGỪNG BÁN
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="ml-3">
                                                        <h6 class="mb-1 font-weight-bold <?php echo !$isAvailable ? 'text-muted' : 'text-dark'; ?>">
                                                            <?php echo htmlspecialchars($item->name); ?>
                                                        </h6>
                                                        <?php if (!$isAvailable): ?>
                                                            <span class="badge badge-pill badge-danger mb-1" style="font-size: 10px;">Ngừng kinh doanh</span>
                                                        <?php endif; ?>
                                                        <a href="/webbanhang/Product/clearItem/<?php echo $id; ?>" class="text-danger d-block small mt-1" onclick="return confirm('Xóa sản phẩm này?')">
                                                            <i class="fas fa-trash-alt mr-1"></i>Xóa khỏi giỏ
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-4 text-center">
                                                <?php if ($isAvailable): ?>
                                                    <div class="d-inline-flex align-items-center border rounded-pill px-2 py-1 bg-light shadow-sm">
                                                        <a href="/webbanhang/Product/removeFromCart/<?php echo $id; ?>" class="btn btn-link text-muted p-0 px-2" style="text-decoration:none; font-weight:bold;">-</a>
                                                        <span class="mx-2 font-weight-bold"><?php echo $item->quantity; ?></span>
                                                        <a href="/webbanhang/Product/addToCart/<?php echo $id; ?>" class="btn btn-link text-primary p-0 px-2" style="text-decoration:none; font-weight:bold;">+</a>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="text-muted small italic">Tạm khóa</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="py-4 text-right text-muted"><?php echo number_format($item->price, 0, ',', '.'); ?>đ</td>
                                            <td class="py-4 text-right px-4 font-weight-bold <?php echo !$isAvailable ? 'text-muted' : 'text-dark'; ?>">
                                                <?php echo $isAvailable ? number_format($subtotal, 0, ',', '.') . 'đ' : '---'; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 p-4 sticky-top" style="border-radius: 15px; background: #f8f9fa; top: 100px;">
                        <h5 class="font-weight-bold mb-4">Tóm tắt đơn hàng</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Sản phẩm khả dụng:</span>
                            <span id="selectedCount" class="font-weight-bold text-primary">0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-4 border-top pt-3">
                            <span class="h5 font-weight-bold">Tổng cộng</span>
                            <span class="h5 text-primary font-weight-bold" id="totalBillDisplay">0đ</span>
                        </div>
                        <button type="submit" id="checkoutBtn" class="btn btn-primary btn-block py-3 shadow-sm font-weight-bold" style="border-radius: 12px;">
                            THANH TOÁN
                        </button>
                    </div>
                </div>
            </div>
        </form>
    <?php else: ?>
        <div class="text-center py-5 border rounded bg-white shadow-sm" style="border-radius: 15px;">
            <i class="fas fa-shopping-basket fa-4x text-muted mb-3" style="opacity: 0.3;"></i>
            <h4 class="text-muted font-weight-bold">Giỏ hàng của bạn đang trống</h4>
            <a href="/webbanhang/Product" class="btn btn-primary mt-3 px-5 py-2 shadow-sm" style="border-radius: 50px;">QUAY LẠI CỬA HÀNG</a>
        </div>
    <?php endif; ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAll = document.getElementById('selectAll');
        const itemCheckboxes = document.querySelectorAll('.item-checkbox');
        const totalDisplay = document.getElementById('totalBillDisplay');
        const selectedCount = document.getElementById('selectedCount');
        const checkoutBtn = document.getElementById('checkoutBtn');

        function formatCurrency(amount) {
            return new Intl.NumberFormat('vi-VN').format(amount) + 'đ';
        }

        function updateTotal() {
            let total = 0;
            let count = 0;

            itemCheckboxes.forEach(cb => {
                if (cb.checked) {
                    total += parseFloat(cb.dataset.price);
                    count++;
                }
            });

            totalDisplay.innerText = formatCurrency(total);
            selectedCount.innerText = count;

            // Vô hiệu hóa nút thanh toán nếu không có sản phẩm khả dụng nào được chọn
            checkoutBtn.disabled = (count === 0);
            checkoutBtn.style.opacity = (count === 0) ? "0.5" : "1";
        }

        if (selectAll) {
            selectAll.addEventListener('change', function() {
                itemCheckboxes.forEach(cb => cb.checked = selectAll.checked);
                updateTotal();
            });
        }

        itemCheckboxes.forEach(cb => {
            cb.addEventListener('change', function() {
                const allChecked = Array.from(itemCheckboxes).every(i => i.checked);
                if (selectAll) selectAll.checked = allChecked;
                updateTotal();
            });
        });

        updateTotal(); // Chạy ngay khi load trang
    });
</script>

<?php include 'app/views/shares/footer.php'; ?>