<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="font-weight: 700;">
            <i class="fas fa-file-invoice mr-2 text-primary"></i>Chi tiết đơn hàng #<?php echo $order->id; ?>
        </h2>
        <a href="/webbanhang/Product/history" class="btn btn-outline-secondary btn-sm shadow-sm" style="border-radius: 8px;">
            <i class="fas fa-arrow-left mr-1"></i> Quay lại lịch sử
        </a>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px; overflow: hidden;">
                <div class="card-header bg-white border-0 pt-4">
                    <h5 class="card-title font-weight-bold mb-0">
                        <i class="fas fa-shipping-fast mr-2 text-primary"></i>Thông tin nhận hàng
                    </h5>
                </div>
                <div class="card-body">
                    <hr class="mt-0">
                    <div class="mb-3">
                        <p class="mb-0 text-muted small text-uppercase font-weight-bold">Người nhận</p>
                        <p class="font-weight-bold text-dark mb-0"><?php echo htmlspecialchars($order->customer_name); ?></p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-0 text-muted small text-uppercase font-weight-bold">Số điện thoại</p>
                        <p class="font-weight-bold text-dark mb-0"><?php echo htmlspecialchars($order->phone); ?></p>
                    </div>
                    <div class="mb-0">
                        <p class="mb-0 text-muted small text-uppercase font-weight-bold">Địa chỉ giao hàng</p>
                        <p class="text-dark mb-0"><?php echo htmlspecialchars($order->address); ?></p>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                <div class="card-body">
                    <?php
                    $badgeClass = [
                        'Pending' => 'badge-warning text-dark',
                        'Processing' => 'badge-info',
                        'Shipped' => 'badge-primary',
                        'Delivered' => 'badge-success',
                        'Cancelled' => 'badge-danger'
                    ];
                    $statusVietnamese = [
                        'Pending' => 'Chờ xử lý',
                        'Processing' => 'Đang chuẩn bị hàng',
                        'Shipped' => 'Đang giao hàng',
                        'Delivered' => 'Giao hàng thành công',
                        'Cancelled' => 'Đã hủy đơn'
                    ];
                    $status = $order->status;
                    ?>
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="text-muted font-weight-bold">Trạng thái:</span>
                        <span class="badge badge-pill <?php echo $badgeClass[$status] ?? 'badge-secondary'; ?> px-4 py-2 shadow-sm">
                            <i class="fas fa-circle mr-1" style="font-size: 8px; vertical-align: middle;"></i>
                            <?php echo $statusVietnamese[$status] ?? $status; ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm mb-3" style="border-radius: 15px; overflow: hidden;">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="bg-light text-muted">
                            <tr>
                                <th class="border-0 py-3 px-4">Sản phẩm</th>
                                <th class="border-0 py-3 text-center">Số lượng</th>
                                <th class="border-0 py-3 text-right">Giá</th>
                                <th class="border-0 py-3 text-right px-4">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orderDetails as $item):
                                // Kiểm tra nếu sản phẩm trong kho hiện đã ngừng bán (nếu có dữ liệu join)
                                $isRetired = (isset($item->status) && $item->status == 0);
                            ?>
                                <tr class="border-bottom">
                                    <td class="py-4 px-4">
                                        <div class="d-flex align-items-center">
                                            <div class="rounded border shadow-sm" style="width: 60px; height: 60px; overflow: hidden; position: relative; background: #fff;">
                                                <img src="/webbanhang/public/images/<?php echo $item->image ?? 'default.jpg'; ?>"
                                                    style="width: 100%; height: 100%; object-fit: cover; <?php echo $isRetired ? 'filter: grayscale(100%); opacity: 0.5;' : ''; ?>">
                                                <?php if ($isRetired): ?>
                                                    <div style="position: absolute; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.2); display:flex; align-items:center; justify-content:center;">
                                                        <i class="fas fa-eye-slash text-white" style="font-size: 12px;"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="ml-3">
                                                <span class="font-weight-bold d-block <?php echo $isRetired ? 'text-muted' : 'text-dark'; ?>">
                                                    <?php echo htmlspecialchars($item->name); ?>
                                                </span>
                                                <?php if ($isRetired): ?>
                                                    <small class="text-danger italic">Ngừng kinh doanh</small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 text-center align-middle font-weight-bold text-muted">
                                        x<?php echo $item->quantity; ?>
                                    </td>
                                    <td class="py-4 text-right align-middle text-muted">
                                        <?php echo number_format($item->price, 0, ',', '.'); ?>đ
                                    </td>
                                    <td class="py-4 text-right align-middle px-4 font-weight-bold text-primary">
                                        <?php echo number_format($item->price * $item->quantity, 0, ',', '.'); ?>đ
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="bg-light">
                            <tr>
                                <td colspan="3" class="py-4 text-right font-weight-bold h5 mb-0">Tổng thanh toán:</td>
                                <td class="py-4 text-right px-4">
                                    <span class="text-danger font-weight-bold h4">
                                        <?php echo number_format($order->total_price, 0, ',', '.'); ?>đ
                                    </span>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="alert alert-light border-0 shadow-sm text-center small text-muted" style="border-radius: 12px;">
                Cảm ơn bạn đã tin tưởng mua sắm tại <strong>NKQ STORE</strong>.
                Nếu có thắc mắc, vui lòng liên hệ bộ phận hỗ trợ.
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>