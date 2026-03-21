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

        // Kiểm tra sản phẩm tồn tại và đang kinh doanh (status = 1)
        if (!$product || $product->status == 0) {
            echo "<script>alert('Sản phẩm này hiện không còn kinh doanh.'); window.location.href='/webbanhang/Product';</script>";
            return;
        }
        include 'app/views/product/show.php';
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
        // Gọi hàm deleteProduct (bây giờ đã là lệnh Update status)
        if ($this->productModel->deleteProduct($id)) {
            // Sau khi "ẩn" sản phẩm, quay về danh sách
            header('Location: /webbanhang/Product');
            exit;
        } else {
            echo "Đã xảy ra lỗi khi ngừng bán sản phẩm.";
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

    // Hiển thị trang thanh toán
    public function checkout()
    {
        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            header('Location: /webbanhang/Product');
            exit;
        }
        include 'app/views/cart/checkout.php';
    }


    // 3. Xử lý thanh toán (Cập nhật logic lấy giỏ hàng của User)
    public function processCheckout()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userId = $_SESSION['user_id'] ?? null;
            // Lấy danh sách ID các sản phẩm được tick chọn từ Form
            $selectedIds = $_POST['selected_items'] ?? [];

            if (!$userId || empty($selectedIds) || !isset($_SESSION['cart'][$userId])) {
                header('Location: /webbanhang/Product/cart');
                exit;
            }

            $name = $_POST['name'];
            $address = $_POST['address'];
            $phone = $_POST['phone'];

            $fullCart = $_SESSION['cart'][$userId];
            $total = 0;
            $itemsToOrder = [];

            // 1. Lọc ra những sản phẩm thực sự được chọn và tính tiền
            foreach ($selectedIds as $id) {
                if (isset($fullCart[$id])) {
                    $item = $fullCart[$id];
                    // Kiểm tra thêm status nếu cần để đảm bảo an toàn
                    if (!isset($item->status) || $item->status == 1) {
                        $total += $item->price * $item->quantity;
                        $itemsToOrder[$id] = $item;
                    }
                }
            }

            if (empty($itemsToOrder)) {
                header('Location: /webbanhang/Product/cart');
                exit;
            }

            // 2. Tạo đơn hàng (nhớ truyền $userId nếu bạn đã sửa Model như bước trước)
            $orderId = $this->orderModel->createOrder($userId, $name, $address, $phone, $total);

            // 3. Lưu chi tiết đơn hàng và XÓA sản phẩm đó khỏi giỏ hàng
            foreach ($itemsToOrder as $id => $item) {
                $this->orderModel->createOrderDetail($orderId, $id, $item->quantity, $item->price);

                // Chỉ xóa sản phẩm đã mua khỏi giỏ hàng, các món không chọn vẫn ở lại
                unset($_SESSION['cart'][$userId][$id]);
            }

            header('Location: /webbanhang/Product/orderConfirmation/' . $orderId);
            exit();
        }
    }

    public function cart()
    {
        $userId = $_SESSION['user_id'] ?? null;
        $cart = ($userId && isset($_SESSION['cart'][$userId])) ? $_SESSION['cart'][$userId] : [];

        // Đồng bộ lại status từ Database cho từng sản phẩm trong giỏ hàng
        foreach ($cart as $id => $item) {
            $latestProduct = $this->productModel->getProductById($id);
            if ($latestProduct) {
                // Cập nhật status mới nhất từ DB vào giỏ hàng trong Session
                $_SESSION['cart'][$userId][$id]->status = $latestProduct->status;
            } else {
                // Nếu sản phẩm bị xóa hoàn toàn khỏi DB (hiếm gặp)
                $_SESSION['cart'][$userId][$id]->status = 0;
            }
        }

        $cart = $_SESSION['cart'][$userId] ?? [];
        include 'app/views/cart/cart.php';
    }

    public function addToCart($id)
    {
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            header('Location: /webbanhang/account/login');
            exit;
        }

        $product = $this->productModel->getProductById($id);
        // Chặn nếu sản phẩm không tồn tại hoặc đã bị ẩn
        if (!$product || $product->status == 0) {
            header('Location: /webbanhang/Product');
            exit;
        }

        if (!isset($_SESSION['cart'][$userId])) {
            $_SESSION['cart'][$userId] = [];
        }

        if (isset($_SESSION['cart'][$userId][$id])) {
            $_SESSION['cart'][$userId][$id]->quantity++;
        } else {
            $product->quantity = 1;
            $_SESSION['cart'][$userId][$id] = $product;
        }

        header('Location: /webbanhang/Product/cart');
        exit;
    }

    public function removeFromCart($id)
    {
        $userId = $_SESSION['user_id'] ?? null;
        if ($userId && isset($_SESSION['cart'][$userId][$id])) {
            if ($_SESSION['cart'][$userId][$id]->quantity > 1) {
                $_SESSION['cart'][$userId][$id]->quantity--;
            } else {
                unset($_SESSION['cart'][$userId][$id]);
            }
        }
        header('Location: /webbanhang/Product/cart');
        exit;
    }

    public function clearItem($id)
    {
        $userId = $_SESSION['user_id'] ?? null;
        if ($userId && isset($_SESSION['cart'][$userId][$id])) {
            unset($_SESSION['cart'][$userId][$id]);
        }
        header('Location: /webbanhang/Product/cart');
        exit;
    }

    public function history()
    {
        $userId = $_SESSION['user_id'] ?? null;
        $role = $_SESSION['role'] ?? 'user';

        if (!$userId) {
            header('Location: /webbanhang/account/login');
            exit;
        }

        if ($role == 'admin') {
            // Admin xem toàn bộ đơn hàng của hệ thống
            $orders = $this->orderModel->getAllOrders();
        } else {
            // User chỉ xem đơn hàng của mình (Bạn cần thêm hàm này vào OrderModel)
            $orders = $this->orderModel->getOrdersByUserId($userId);
        }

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

    public function updateOrderStatus()
    {
        // 1. Kiểm tra quyền Admin
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {

            $orderId = $_POST['order_id'] ?? null;
            $status = $_POST['status'] ?? null;

            if ($orderId && $status) {
                // 2. Gọi Model cập nhật
                $result = $this->orderModel->updateStatus($orderId, $status);

                // 3. QUAN TRỌNG: Phải Redirect về lại trang danh sách
                if ($result) {
                    header('Location: /webbanhang/Product/history?message=updated');
                    exit(); // Luôn dùng exit sau header Location
                } else {
                    echo "Lỗi: Không thể cập nhật trạng thái đơn hàng.";
                }
            }
        } else {
            // Nếu không phải POST hoặc không phải Admin
            header('Location: /webbanhang/Product/history');
            exit();
        }
    }

    public function returnOrder($id)
    {
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            header('Location: /webbanhang/account/login');
            exit;
        }

        // 1. Lấy thông tin đơn hàng để kiểm tra quyền sở hữu
        $order = $this->orderModel->getOrderById($id);

        // 2. Chỉ cho phép trả hàng nếu đúng là chủ đơn hàng và trạng thái là 'Delivered'
        if ($order && $order->user_id == $userId && $order->status == 'Delivered') {

            // Tái sử dụng hàm updateStatus của Admin để chuyển trạng thái
            $result = $this->orderModel->updateStatus($id, 'ReturnRequested');

            if ($result) {
                header('Location: /webbanhang/Product/history?message=return_requested');
            } else {
                header('Location: /webbanhang/Product/history?error=failed');
            }
        } else {
            // Nếu không đủ điều kiện (ví dụ đơn chưa giao xong đã bấm trả hàng qua URL)
            header('Location: /webbanhang/Product/history');
        }
        exit;
    }



    public function orderConfirmation()
    {
        include 'app/views/cart/orderConfirmation.php';
    }
}
