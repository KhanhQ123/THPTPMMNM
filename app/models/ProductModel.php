<?php
class ProductModel
{
    private $conn;
    private $table_name = "product";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getProducts()
    {
        // Chỉ lấy sản phẩm có status = 1
        $query = "SELECT * FROM " . $this->table_name . " WHERE status = 1 ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getProductById($id)
    {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $id);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function addProduct($name, $description, $price, $category_id, $image = "")
    {
        $errors = [];

        // Kiểm tra tên trên 10 ký tự
        if (empty($name) || strlen($name) < 10) {
            $errors['name'] = 'Tên sản phẩm phải có ít nhất 10 ký tự';
        }

        if (empty($description)) {
            $errors['description'] = 'Mô tả không được để trống';
        }

        if (!is_numeric($price) || $price <= 0) {
            $errors['price'] = 'Giá sản phẩm phải là số dương';
        }

        if (count($errors) > 0) {
            return $errors;
        }

        $query = "INSERT INTO " . $this->table_name . "
                (name, description, price, category_id, image)
                VALUES (:name, :description, :price, :category_id, :image)";

        $stmt = $this->conn->prepare($query);

        $name = htmlspecialchars(strip_tags($name));
        $description = htmlspecialchars(strip_tags($description));
        $price = htmlspecialchars(strip_tags($price));
        $category_id = htmlspecialchars(strip_tags($category_id));
        $image = htmlspecialchars(strip_tags($image));

        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':category_id', $category_id);
        $stmt->bindParam(':image', $image);

        return $stmt->execute();
    }

    public function updateProduct($id, $name, $description, $price, $category_id, $image)
    {
        $query = "UPDATE " . $this->table_name . " 
                  SET name = :name, 
                      description = :description,
                      price = :price, 
                      category_id = :category_id,
                      image = :image
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $id = htmlspecialchars(strip_tags($id));
        $name = htmlspecialchars(strip_tags($name));
        $description = htmlspecialchars(strip_tags($description));
        $price = htmlspecialchars(strip_tags($price));
        $category_id = htmlspecialchars(strip_tags($category_id));
        $image = htmlspecialchars(strip_tags($image));

        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':category_id', $category_id);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':image', $image);

        return $stmt->execute();
    }

    public function deleteProduct($id)
    {
        // Thay vì DELETE, chúng ta UPDATE status về 0
        $query = "UPDATE " . $this->table_name . " SET status = 0 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function getProductsByCategory($category_id)
    {
        // 1. Viết câu SQL có JOIN để lấy luôn tên danh mục và lọc status = 1
        $query = "SELECT p.*, c.name as category_name 
              FROM " . $this->table_name . " p 
              JOIN category c ON p.category_id = c.id 
              WHERE p.category_id = :category_id AND p.status = 1";

        $stmt = $this->conn->prepare($query);

        // 2. Bind đúng tên biến đã đặt trong câu SQL
        $stmt->bindParam(':category_id', $category_id);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function deleteOrder($id)
    {
        $query = "DELETE FROM orders WHERE id = :id AND status = 'Pending'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }
}
