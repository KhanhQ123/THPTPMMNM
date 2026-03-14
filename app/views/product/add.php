<?php include 'app/views/shares/header.php'; ?>

<style>
    /* Custom style cho form tối giản */
    .form-container {
        max-width: 600px;
        margin: 40px auto;
        padding: 30px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    .form-group label {
        font-weight: 600;
        color: #444;
        font-size: 0.9rem;
        margin-bottom: 8px;
    }

    .form-control {
        border-radius: 8px;
        border: 1px solid #e1e1e1;
        padding: 12px 15px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
        border-color: #007bff;
    }

    .btn-submit {
        border-radius: 8px;
        padding: 12px;
        font-weight: 600;
        letter-spacing: 0.5px;
        margin-top: 10px;
    }

    .input-group-text {
        background: #f8f9fa;
        border-radius: 0 8px 8px 0;
        border-left: none;
    }

    .form-control {
        border-radius: 8px;
        border: 1px solid #e1e1e1;
        padding: 10px 15px;
        /* Điều chỉnh lại padding cho vừa vặn */
        height: auto;
        /* Quan trọng: Để trình duyệt tự tính toán chiều cao dựa trên font chữ */
        transition: all 0.3s ease;
        display: block;
        width: 100%;
        line-height: 1.5;
        color: #495057;
        background-color: #fff;
    }

    /* Riêng cho thẻ select để tránh bị mất chữ */
    select.form-control {
        appearance: none;
        /* Bỏ giao diện mặc định của hệ điều hành nếu cần */
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23333' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 1em;
    }
</style>

<div class="container">
    <div class="form-container">
        <h2 class="text-center mb-4" style="font-weight: 700;">Thêm sản phẩm mới</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger border-0 shadow-sm" style="border-radius: 8px;">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><small><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></small></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="/webbanhang/Product/save" onsubmit="return validateForm();" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Tên sản phẩm</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="Nhập tên sản phẩm (ít nhất 10 ký tự)" required minlength="10">
            </div>

            <div class="form-group">
                <label for="description">Mô tả sản phẩm</label>
                <textarea id="description" name="description" class="form-control" rows="4" placeholder="Viết vài dòng mô tả..." required></textarea>
            </div>

            <div class="form-group">
                <label for="price_display">Giá bán (VND)</label>
                <div class="input-group">
                    <input type="text" id="price_display" class="form-control"
                        placeholder="Ví dụ: 100.000"
                        value="<?php echo isset($product) ? number_format($product->price, 0, ',', '.') : ''; ?>"
                        required style="border-radius: 8px 0 0 8px;">

                    <input type="hidden" id="price" name="price"
                        value="<?php echo isset($product) ? $product->price : ''; ?>">

                    <div class="input-group-append">
                        <span class="input-group-text">VND</span>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="category_id">Danh mục sản phẩm</label>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <select id="category_id" name="category_id" class="form-control" required>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category->id; ?>"><?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <a href="/webbanhang/Category/add" class="text-primary small" style="text-decoration: none;">+ Thêm danh mục mới</a>
            </div>

            <div class="form-group">
                <label for="image">Hình ảnh sản phẩm</label>
                <div class="custom-file">
                    <input type="file" id="image" name="image" class="form-control-file border p-1" style="border-radius: 8px;">
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-submit shadow-sm">Hoàn tất thêm sản phẩm</button>
            <a href="/webbanhang/Product/" class="btn btn-link btn-block text-muted small mt-2" style="text-decoration: none;">Hủy và quay lại</a>
        </form>
    </div>
</div>

<script>
    const priceDisplay = document.getElementById('price_display');
    const priceReal = document.getElementById('price');

    priceDisplay.addEventListener('input', function(e) {
        // 1. Lấy giá trị nhập vào, loại bỏ tất cả ký tự không phải số
        let value = this.value.replace(/\D/g, '');

        // 2. Lưu giá trị số thuần túy vào input hidden để gửi lên server
        priceReal.value = value;

        // 3. Định dạng lại giá trị hiển thị với dấu chấm hàng nghìn
        if (value !== "") {
            this.value = new Intl.NumberFormat('vi-VN').format(value);
        } else {
            this.value = "";
        }
    });

    // Cập nhật lại hàm validateForm của bạn để kiểm tra input hidden
    function validateForm() {
        const name = document.getElementById("name").value.trim();
        const price = document.getElementById("price").value; // Lấy từ input hidden

        if (name.length < 10) {
            alert("⚠️ Tên sản phẩm phải có ít nhất 10 ký tự!");
            return false;
        }
        if (!price || parseInt(price) <= 0) {
            alert("⚠️ Giá sản phẩm phải lớn hơn 0!");
            return false;
        }
        return true;
    }
</script>

<?php include 'app/views/shares/footer.php'; ?>