<?php include 'app/views/shares/header.php'; ?>

<style>
    /* Card container tối giản */
    .category-card {
        max-width: 500px;
        margin: 60px auto;
        padding: 35px;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        border: 1px solid #f1f1f1;
    }

    .category-card h2 {
        font-weight: 700;
        color: #333;
        margin-bottom: 25px;
        letter-spacing: -0.5px;
    }

    .form-group label {
        font-weight: 600;
        color: #555;
        font-size: 0.9rem;
        margin-bottom: 10px;
        display: block;
    }

    .form-control-custom {
        width: 100%;
        padding: 12px 16px;
        border-radius: 10px;
        border: 1px solid #e1e1e1;
        transition: all 0.3s ease;
        outline: none;
    }

    .form-control-custom:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.1);
    }

    .btn-save {
        width: 100%;
        padding: 12px;
        border-radius: 10px;
        background-color: #007bff;
        color: white;
        border: none;
        font-weight: 600;
        margin-top: 20px;
        transition: background 0.3s ease;
        cursor: pointer;
    }

    .btn-save:hover {
        background-color: #0056b3;
    }

    .btn-back {
        display: block;
        text-align: center;
        margin-top: 15px;
        color: #6c757d;
        text-decoration: none;
        font-size: 0.85rem;
    }

    .btn-back:hover {
        color: #333;
        text-decoration: none;
    }
</style>

<div class="container">
    <div class="category-card">
        <h2 class="text-center">Thêm danh mục</h2>

        <form action="/webbanhang/Category/save" method="POST">
            <div class="form-group">
                <label for="name">Tên danh mục mới</label>
                <input type="text"
                    id="name"
                    name="name"
                    class="form-control-custom"
                    placeholder="Ví dụ: Điện tử, Thời trang..."
                    required>
            </div>

            <button type="submit" class="btn-save shadow-sm">
                <i class="fas fa-plus-circle mr-1"></i> Lưu danh mục
            </button>

            <a href="/webbanhang/Product/add" class="btn-back">
                <i class="fas fa-chevron-left mr-1"></i> Quay lại trang thêm sản phẩm
            </a>
        </form>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>