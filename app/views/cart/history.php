<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-5">
    <h2 class="mb-4" style="font-weight: 700;">Lịch sử mua hàng</h2>

    <div class="table-responsive shadow-sm" style="border-radius: 12px; overflow: hidden;">
        <table class="table table-hover bg-white mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="border-0">Mã đơn</th>
                    <th class="border-0">Ngày đặt</th>
                    <th class="border-0">Tổng tiền</th>
                    <th class="border-0">Trạng thái</th>
                    <th class="border-0 text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td class="align-middle">#<?php echo $order->id; ?></td>
                        <td class="align-middle"><?php echo date('d/m/Y H:i', strtotime($order->created_at)); ?></td>
                        <td class="align-middle text-danger font-weight-bold">
                            <?php echo number_format($order->total_price, 0, ',', '.'); ?> VND
                        </td>
                        <td class="align-middle">
                            <?php
                            // Mảng ánh xạ Màu sắc (CSS Class)
                            $badgeClass = [
                                'Pending' => 'badge-warning text-dark',
                                'Processing' => 'badge-info',
                                'Shipped' => 'badge-primary',
                                'Delivered' => 'badge-success',
                                'Cancelled' => 'badge-danger'
                            ];

                            // Mảng ánh xạ Nội dung tiếng Việt
                            $statusVietnamese = [
                                'Pending' => 'Chờ xử lý',
                                'Processing' => 'Đang chuẩn bị',
                                'Shipped' => 'Đang giao hàng',
                                'Delivered' => 'Đã giao thành công',
                                'Cancelled' => 'Đã hủy'
                            ];

                            $currentStatus = $order->status;
                            ?>
                            <span class="badge badge-pill <?php echo $badgeClass[$currentStatus] ?? 'badge-secondary'; ?> px-3 py-2">
                                <?php echo $statusVietnamese[$currentStatus] ?? $currentStatus; ?>
                            </span>
                        </td>
                        <td class="align-middle text-center">
                            <a href="/webbanhang/Product/orderDetail/<?php echo $order->id; ?>" class="btn btn-sm btn-outline-primary shadow-sm" style="border-radius: 8px;">
                                <i class="fas fa-eye"></i> Chi tiết
                            </a>

                            <?php if ($order->status == 'Pending'): ?>
                                <a href="/webbanhang/Product/cancelOrder/<?php echo $order->id; ?>"
                                    class="btn btn-sm btn-outline-danger shadow-sm"
                                    style="border-radius: 8px;"
                                    onclick="return confirm('Bạn có chắc chắn muốn hủy đơn hàng #<?php echo $order->id; ?> không? Hành động này không thể hoàn tác.');">
                                    <i class="fas fa-trash-alt"></i> Hủy đơn
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>