<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="font-weight: 800;">
            <i class="fas fa-history mr-2 text-primary"></i>
            <?php echo ($_SESSION['role'] == 'admin') ? "Quản lý đơn hàng toàn hệ thống" : "Lịch sử mua hàng của bạn"; ?>
        </h2>
        <?php if ($_SESSION['role'] != 'admin'): ?>
            <a href="/webbanhang/Product" class="btn btn-outline-primary btn-sm shadow-sm" style="border-radius: 8px;">
                <i class="fas fa-shopping-bag mr-1"></i> Tiếp tục mua sắm
            </a>
        <?php endif; ?>
    </div>

    <?php if (isset($_GET['message'])): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 10px;">
            <i class="fas fa-check-circle mr-2"></i>
            <?php
            if ($_GET['message'] == 'updated') echo "Cập nhật trạng thái thành công!";
            if ($_GET['message'] == 'return_requested') echo "Yêu cầu trả hàng của bạn đã được gửi!";
            ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <div class="table-responsive shadow-sm" style="border-radius: 15px; overflow: hidden;">
        <table class="table table-hover bg-white mb-0">
            <thead class="bg-light text-muted">
                <tr>
                    <th class="border-0 py-3">Mã đơn</th>
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <th class="border-0 py-3">Khách hàng</th>
                    <?php endif; ?>
                    <th class="border-0 py-3">Ngày đặt</th>
                    <th class="border-0 py-3">Tổng tiền</th>
                    <th class="border-0 py-3">Trạng thái</th>
                    <th class="border-0 py-3 text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Cấu hình tập trung cho tất cả trạng thái
                $statusMap = [
                    'Pending' => ['label' => 'Chờ xử lý', 'class' => 'badge-warning text-dark'],
                    'Processing' => ['label' => 'Đang chuẩn bị', 'class' => 'badge-info'],
                    'Shipped' => ['label' => 'Đang giao hàng', 'class' => 'badge-primary'],
                    'Delivered' => ['label' => 'Đã giao thành công', 'class' => 'badge-success'],
                    'Cancelled' => ['label' => 'Đã hủy', 'class' => 'badge-danger'],
                    'ReturnRequested' => ['label' => 'Yêu cầu trả hàng', 'class' => 'badge-dark']
                ];
                ?>

                <?php if (!empty($orders)): ?>
                    <?php foreach ($orders as $order):
                        $currentStatus = $order->status;
                        $config = $statusMap[$currentStatus] ?? ['label' => $currentStatus, 'class' => 'badge-secondary'];
                    ?>
                        <tr>
                            <td class="align-middle font-weight-bold">#<?php echo $order->id; ?></td>

                            <?php if ($_SESSION['role'] == 'admin'): ?>
                                <td class="align-middle">
                                    <div class="d-flex flex-column">
                                        <span class="font-weight-bold"><?php echo htmlspecialchars($order->customer_name); ?></span>
                                        <small class="text-muted"><i class="fas fa-phone-alt mr-1" style="font-size: 10px;"></i><?php echo $order->phone; ?></small>
                                    </div>
                                </td>
                            <?php endif; ?>

                            <td class="align-middle text-muted"><?php echo date('d/m/Y H:i', strtotime($order->created_at)); ?></td>
                            <td class="align-middle text-danger font-weight-bold"><?php echo number_format($order->total_price, 0, ',', '.'); ?>đ</td>

                            <td class="align-middle">
                                <?php if ($_SESSION['role'] == 'admin'): ?>
                                    <form action="/webbanhang/Product/updateOrderStatus" method="POST" class="m-0">
                                        <input type="hidden" name="order_id" value="<?php echo $order->id; ?>">
                                        <select name="status" class="form-control form-control-sm shadow-sm" onchange="this.form.submit()" style="border-radius: 8px; cursor: pointer;">
                                            <?php foreach ($statusMap as $key => $val): ?>
                                                <option value="<?php echo $key; ?>" <?php echo ($currentStatus == $key) ? 'selected' : ''; ?>>
                                                    <?php echo $val['label']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </form>
                                <?php else: ?>
                                    <span class="badge badge-pill <?php echo $config['class']; ?> px-3 py-2">
                                        <?php echo $config['label']; ?>
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td class="align-middle text-center">
                                <div class="btn-group">
                                    <a href="/webbanhang/Product/orderDetail/<?php echo $order->id; ?>" class="btn btn-sm btn-outline-primary shadow-sm" style="border-radius: 8px;">
                                        <i class="fas fa-eye"></i> Chi tiết
                                    </a>

                                    <?php if ($_SESSION['role'] != 'admin'): ?>
                                        <?php if ($order->status == 'Pending'): ?>
                                            <a href="/webbanhang/Product/cancelOrder/<?php echo $order->id; ?>" class="btn btn-sm btn-danger shadow-sm ml-2" onclick="return confirm('Hủy đơn?')">Hủy đơn</a>
                                        <?php endif; ?>

                                        <?php if ($order->status == 'Delivered'): ?>
                                            <a href="/webbanhang/Product/returnOrder/<?php echo $order->id; ?>" class="btn btn-sm btn-warning shadow-sm ml-2" onclick="return confirm('Gửi yêu cầu trả hàng?')">Trả hàng</a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?php echo ($_SESSION['role'] == 'admin') ? 6 : 5; ?>" class="text-center py-5 text-muted">
                            <i class="fas fa-box-open fa-3x mb-3" style="opacity: 0.2;"></i>
                            <p>Chưa có đơn hàng nào được ghi nhận.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>