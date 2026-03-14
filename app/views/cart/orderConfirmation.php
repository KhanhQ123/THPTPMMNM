<?php include 'app/views/shares/header.php'; ?>

<style>
    .confirmation-wrapper {
        min-height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .confirmation-card {
        max-width: 550px;
        width: 100%;
        padding: 40px;
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        text-align: center;
        background: #fff;
    }

    .success-icon {
        width: 80px;
        height: 80px;
        background: #d4edda;
        color: #28a745;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        margin: 0 auto 25px;
        animation: scaleIn 0.5s cubic-bezier(0.12, 0, 0.39, 0);
    }

    @keyframes scaleIn {
        from {
            transform: scale(0);
            opacity: 0;
        }

        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    .order-number {
        background: #f8f9fa;
        padding: 10px 20px;
        border-radius: 10px;
        display: inline-block;
        font-weight: 700;
        color: #007bff;
        margin: 15px 0;
    }

    .btn-custom {
        border-radius: 10px;
        padding: 12px 25px;
        font-weight: 600;
        transition: all 0.3s;
    }
</style>

<div class="container confirmation-wrapper">
    <div class="confirmation-card">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>

        <h2 class="font-weight-bold mb-3">Đặt hàng thành công!</h2>
        <p class="text-muted">Cảm ơn bạn đã mua sắm. Đơn hàng của bạn đang được hệ thống tiếp nhận và sẽ sớm được giao đến bạn.</p>

        <?php if (isset($id)): ?>
            <div class="order-number">
                Mã đơn hàng: #<?php echo $id; ?>
            </div>
        <?php endif; ?>

        <div class="mt-4 d-flex flex-column flex-sm-row justify-content-center">
            <a href="/webbanhang/Product/" class="btn btn-primary btn-custom shadow-sm m-2">
                <i class="fas fa-shopping-bag mr-2"></i>Tiếp tục mua sắm
            </a>
            <a href="/webbanhang/Product/history" class="btn btn-outline-secondary btn-custom m-2">
                <i class="fas fa-history mr-2"></i>Lịch sử đơn hàng
            </a>
        </div>

        <p class="mt-4 small text-muted font-italic">
            Một email xác nhận đã được gửi đến địa chỉ của bạn.
        </p>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>