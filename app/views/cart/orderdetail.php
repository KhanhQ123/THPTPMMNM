<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="font-weight: 700;">Chi tiết đơn hàng #<?php echo $order->id; ?></h2>
        <a href="/webbanhang/Product/history" class="btn btn-outline-secondary btn-sm shadow-sm" style="border-radius: 8px;">
            <i class="fas fa-arrow-left"></i> Quay lại lịch sử
        </a>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                <div class="card-body">
                    <h5 class="card-title font-weight-bold"><i class="fas fa-info-circle mr-2"></i>Thông tin nhận hàng</h5>
                    <hr>
                    <p class="mb-1 text-muted small text-uppercase">Khách hàng</p>
                    <p class="font-weight-bold"><?php echo htmlspecialchars($order->customer_name); ?></p>
                    <p class="mb-1 text-muted small text-uppercase">Số điện thoại</p>
                    <p class="font-weight-bold"><?php echo htmlspecialchars($order->phone); ?></p>
                    <p class="mb-1 text-muted small text-uppercase">Địa chỉ giao hàng</p>
                    <p><?php echo htmlspecialchars($order->address); ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px; overflow: hidden;">
                <table class="table mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0">Sản phẩm</th>
                            <th class="border-0 text-center">Số lượng</th>
                            <th class="border-0 text-right">Giá</th>
                            <th class="border-0 text-right">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orderDetails as $item): ?>
                            <tr>
                                <td class="align-middle">
                                    <div class="d-flex align-items-center">
                                        <img src="/webbanhang/public/images/<?php echo $item->image; ?>"
                                            style="width: 55px; height: 55px; object-fit: cover; border-radius: 8px;" class="mr-3 shadow-sm">
                                        <span class="font-weight-bold text-dark"><?php echo htmlspecialchars($item->name); ?></span>
                                    </div>
                                </td>
                                <td class="align-middle text-center">x<?php echo $item->quantity; ?></td>
                                <td class="align-middle text-right"><?php echo number_format($item->price, 0, ',', '.'); ?>đ</td>
                                <td class="align-middle text-right font-weight-bold text-primary">
                                    <?php echo number_format($item->price * $item->quantity, 0, ',', '.'); ?>đ
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="bg-light">
                        <tr>
                            <td colspan="3" class="text-right font-weight-bold">Tổng thanh toán:</td>
                            <td class="text-right text-danger font-weight-bold" style="font-size: 1.3rem;">
                                <?php echo number_format($order->total_price, 0, ',', '.'); ?> VND
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="p-3 bg-white shadow-sm d-flex align-items-center justify-content-between" style="border-radius: 12px;">
                <span class="text-muted font-weight-bold">Trạng thái đơn hàng:</span>
                <?php
                // Mảng ánh xạ Màu sắc
                $badgeClass = [
                    'Pending' => 'badge-warning text-dark',
                    'Processing' => 'badge-info',
                    'Shipped' => 'badge-primary',
                    'Delivered' => 'badge-success',
                    'Cancelled' => 'badge-danger'
                ];

                // Mảng ánh xạ Tiếng Việt
                $statusVietnamese = [
                    'Pending' => 'Chờ xử lý',
                    'Processing' => 'Đang chuẩn bị hàng',
                    'Shipped' => 'Đang giao hàng',
                    'Delivered' => 'Giao hàng thành công',
                    'Cancelled' => 'Đã hủy đơn'
                ];

                $status = $order->status;
                ?>
                <span class="badge badge-pill <?php echo $badgeClass[$status] ?? 'badge-secondary'; ?> px-4 py-2 shadow-sm" style="font-size: 0.9rem;">
                    <i class="fas fa-dot-circle mr-1"></i>
                    <?php echo $statusVietnamese[$status] ?? $status; ?>
                </span>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>