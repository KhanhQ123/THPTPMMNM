<?php
class OrderModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // 1. Tạo đơn hàng mới
    public function createOrder($customer_name, $address, $phone, $total_price)
    {
        $query = "INSERT INTO orders (customer_name, address, phone, total_price, status) VALUES (?, ?, ?, ?, 'Pending')";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$customer_name, $address, $phone, $total_price]);

        // Trả về ID của đơn hàng vừa tạo để dùng cho bảng chi tiết
        return $this->db->lastInsertId();
    }

    // 2. Lưu chi tiết từng sản phẩm trong đơn hàng
    public function createOrderDetail($order_id, $product_id, $quantity, $price)
    {
        $query = "INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$order_id, $product_id, $quantity, $price]);
    }

    // 3. Lấy danh sách tất cả đơn hàng (Cho trang Lịch sử)
    public function getAllOrders()
    {
        $query = "SELECT * FROM orders ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // 4. Lấy chi tiết của một đơn hàng cụ thể
    public function getOrderById($id)
    {
        $query = "SELECT * FROM orders WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // 5. Lấy các sản phẩm thuộc về một đơn hàng (Dùng cho trang Chi tiết đơn hàng)
    public function getOrderDetailsByOrderId($order_id)
    {
        // JOIN bảng sản phẩm để lấy ảnh và tên sản phẩm khi hiển thị chi tiết đơn hàng
        $query = "SELECT od.*, p.name, p.image 
              FROM order_details od 
              JOIN product p ON od.product_id = p.id 
              WHERE od.order_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$order_id]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}
