<?php include 'app/views/shares/header.php'; ?>

<style>
    /* Thừa hưởng style từ trang add.php */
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
        height: auto;
        /* Sửa lỗi mất chữ danh mục */
        transition: all 0.3s ease;
    }

    .form-control:focus {
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
        border-color: #007bff;
    }

    .preview-img {
        border-radius: 8px;
        border: 1px solid #eee;
        padding: 5px;
        margin-top: 10px;
        background: #f9f9f9;
    }

    .btn-submit {
        border-radius: 8px;
        padding: 12px;
        font-weight: 600;
        margin-top: 10px;
    }

    .input-group-text {
        background: #f8f9fa;
        border-radius: 0 8px 8px 0;
    }
</style>

<div class="container">
    <div class="form-container">
        <h2 class="text-center mb-4" style="font-weight: 700;">Chỉnh sửa sản phẩm</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger border-0 shadow-sm" style="border-radius: 8px;">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><small><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></small></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="/webbanhang/Product/update" onsubmit="return validateForm();" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $product->id; ?>">

            <div class="form-group">
                <label for="name">Tên sản phẩm</label>
                <input type="text" id="name" name="name" class="form-control"
                    value="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>" required minlength="10">
            </div>

            <div class="form-group">
                <label for="description">Mô tả sản phẩm</label>
                <textarea id="description" name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?></textarea>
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
                <label for="category_id">Danh mục</label>
                <select id="category_id" name="category_id" class="form-control" required>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category->id; ?>" <?php echo $category->id == $product->category_id ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="image">Hình ảnh sản phẩm</label>
                <?php if ($product->image): ?>
                    <div class="mb-2">
                        <small class="text-muted d-block mb-1">Ảnh hiện tại:</small>
                        <img src="/webbanhang/public/images/<?php echo $product->image; ?>" class="preview-img" style="max-width: 120px;">
                    </div>
                <?php endif; ?>
                <input type="file" id="image" name="image" class="form-control-file border p-1 w-100" style="border-radius: 8px;">
                <input type="hidden" name="existing_image" value="<?php echo $product->image; ?>">
                <small class="text-muted mt-1 d-block font-italic">* Để trống nếu không muốn thay đổi ảnh.</small>
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-submit shadow-sm">Cập nhật sản phẩm</button>
            <a href="/webbanhang/Product/" class="btn btn-link btn-block text-muted small mt-2" style="text-decoration: none;">Hủy thay đổi</a>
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