<?php
require_once('app/config/database.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');
require_once('app/models/OrderModel.php');

class ProductController
{
    private $productModel;
    private $orderModel;
    private $categoryModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
        $this->orderModel = new OrderModel($this->db);
        $this->categoryModel = new CategoryModel($this->db);
    }

    public function index()
    {
        $products = $this->productModel->getProducts();
        include 'app/views/product/list.php';
    }

    public function show($id)
    {
        $product = $this->productModel->getProductById($id);

        if ($product) {
            include 'app/views/product/show.php';
        } else {
            echo "Không thấy sản phẩm.";
        }
    }

    public function add()
    {
        $categories = (new CategoryModel($this->db))->getCategories();
        include_once 'app/views/product/add.php';
    }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? '';
            $category_id = $_POST['category_id'] ?? null;

            $image = ""; // Mặc định là rỗng
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $image = $this->uploadImage($_FILES['image']); // Gọi hàm upload đã viết
            }

            // QUAN TRỌNG: Phải truyền $image vào tham số cuối cùng ở đây
            $result = $this->productModel->addProduct($name, $description, $price, $category_id, $image);

            if (is_array($result)) {
                $errors = $result;
                $categories = (new CategoryModel($this->db))->getCategories();
                include 'app/views/product/add.php';
            } else {
                header('Location: /webbanhang/Product');
                exit;
            }
        }
    }

    public function edit($id)
    {
        $product = $this->productModel->getProductById($id);
        $categories = (new CategoryModel($this->db))->getCategories();

        if ($product) {
            include 'app/views/product/edit.php';
        } else {
            echo "Không thấy sản phẩm.";
        }
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $category_id = $_POST['category_id'];

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $image = $this->uploadImage($_FILES['image']);
            } else {
                $image = $_POST['existing_image'];
            }

            $edit = $this->productModel->updateProduct($id, $name, $description, $price, $category_id, $image);

            if ($edit) {
                header('Location: /webbanhang/Product');
                exit;
            } else {
                echo "Đã xảy ra lỗi khi lưu sản phẩm.";
            }
        }
    }

    public function delete($id)
    {
        if ($this->productModel->deleteProduct($id)) {
            header('Location: /webbanhang/Product');
        } else {
            echo "Đã xảy ra lỗi khi xoá sản phẩm.";
        }
    }

    // Thêm hàm này vào trong class ProductController
    private function uploadImage($file)
    {
        $target_dir = "public/images/"; // Thư mục lưu ảnh

        // Kiểm tra nếu thư mục chưa tồn tại thì tạo mới
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        // Tạo tên file duy nhất bằng cách cộng thêm thời gian để tránh trùng tên
        $image_name = time() . "_" . basename($file["name"]);
        $target_file = $target_dir . $image_name;

        // Di chuyển file từ bộ nhớ tạm vào thư mục đích
        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            return $image_name; // Trả về tên file để lưu vào database
        }

        return null; // Trả về null nếu upload thất bại
    }
    // 1. Hiển thị trang giỏ hàng
    public function cart()
    {
        $cart = $_SESSION['cart'] ?? [];
        include 'app/views/cart/cart.php';
    }

    // 2. Thêm sản phẩm vào giỏ hàng
    public function addToCart($id)
    {
        $product = $this->productModel->getProductById($id);

        if (!$product) {
            header('Location: /webbanhang/Product');
            exit;
        }

        // Khởi tạo giỏ hàng nếu chưa có
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Nếu sản phẩm đã có, tăng số lượng, nếu chưa thì thêm mới
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]->quantity++;
        } else {
            $product->quantity = 1;
            $_SESSION['cart'][$id] = $product;
        }

        header('Location: /webbanhang/Product/cart');
    }

    // 3. Hiển thị trang thanh toán
    public function checkout()
    {
        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            header('Location: /webbanhang/Product');
            exit;
        }
        include 'app/views/cart/checkout.php';
    }

    // 4. Xử lý lưu đơn hàng (Logic cơ bản)
    public function processCheckout()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $address = $_POST['address'];
            $phone = $_POST['phone'];
            $cart = $_SESSION['cart'];
            $total = 0;

            foreach ($cart as $item) {
                $total += $item->price * $item->quantity;
            }

            // 1. Lưu vào bảng orders
            $orderId = $this->orderModel->createOrder($name, $address, $phone, $total);

            // 2. Lưu chi tiết vào bảng order_details
            foreach ($cart as $id => $item) {
                $this->orderModel->createOrderDetail($orderId, $id, $item->quantity, $item->price);
            }

            unset($_SESSION['cart']);

            // SỬA TẠI ĐÂY: Chuyển hướng đến trang xác nhận thay vì trang lịch sử
            header('Location: /webbanhang/Product/orderConfirmation/' . $orderId);
            exit(); // Luôn luôn dùng exit sau header redirect
        }
    }


    public function removeFromCart($id)
    {
        if (isset($_SESSION['cart'][$id])) {
            if ($_SESSION['cart'][$id]->quantity > 1) {
                $_SESSION['cart'][$id]->quantity--;
            } else {
                unset($_SESSION['cart'][$id]);
            }
        }
        header('Location: /webbanhang/Product/cart');
        exit;
    }

    public function clearItem($id)
    {
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header('Location: /webbanhang/Product/cart');
        exit;
    }

    public function history()
    {
        // Trong thực tế, bạn sẽ lấy đơn hàng theo User ID. 
        // Ở đây mình lấy tất cả đơn hàng để làm mẫu.
        $orders = $this->orderModel->getAllOrders();
        include 'app/views/cart/history.php';
    }

    public function orderDetail($id)
    {
        // 1. Lấy thông tin chung của đơn hàng (Tên, địa chỉ, tổng tiền...)
        $order = $this->orderModel->getOrderById($id);

        if (!$order) {
            die('Đơn hàng không tồn tại.');
        }

        // 2. Lấy danh sách sản phẩm thuộc đơn hàng này
        $orderDetails = $this->orderModel->getOrderDetailsByOrderId($id);

        // 3. Hiển thị ra View
        include 'app/views/cart/orderdetail.php';
    }

    public function category($id)
    {
        // 1. Lấy thông tin tên danh mục để làm tiêu đề
        $category = $this->categoryModel->getCategoryById($id);
        $categoryName = $category ? $category->name : 'Không xác định';

        // 2. Lấy danh sách sản phẩm thuộc danh mục đó
        $products = $this->productModel->getProductsByCategory($id);

        // 3. Load view hiển thị (dùng chung file list.php đã tối ưu ở trên)
        include 'app/views/product/list.php';
    }

    public function cancelOrder($id)
    {
        // 1. Kiểm tra ID có tồn tại không
        if (!$id) {
            header('Location: /webbanhang/Product/history');
            exit;
        }

        // 2. Thực hiện xóa thông qua Model
        // Nhờ có ràng buộc ON DELETE CASCADE, order_details sẽ tự xóa theo
        $result = $this->productModel->deleteOrder($id);

        if ($result) {
            // Có thể thêm thông báo thành công vào Session nếu muốn
            header('Location: /webbanhang/Product/history?message=cancelled');
        } else {
            header('Location: /webbanhang/Product/history?error=failed');
        }
        exit;
    }



    public function orderConfirmation()
    {
        include 'app/views/cart/orderConfirmation.php';
    }
}
