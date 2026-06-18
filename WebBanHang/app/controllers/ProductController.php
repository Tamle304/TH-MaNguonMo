<?php
require_once('app/config/database.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');
require_once('app/helpers/SessionHelper.php');

class ProductController
{
    private $productModel;
    private $db;

    public function __construct()
    {
        SessionHelper::start();

        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    private function redirect($url)
    {
        header('Location: /index.php?url=' . $url);
        exit;
    }

    // HÀM INDEX ĐÃ ĐƯỢC CẬP NHẬT HOÀN CHỈNH BỘ LỌC
    public function index()
    {
        $categoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;

        if ($categoryId > 0) {
            $products = $this->productModel->getProductsByCategory($categoryId);
        } else {
            $products = $this->productModel->getProducts();
        }

        $categories = (new CategoryModel($this->db))->getCategories();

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
        SessionHelper::requireAdmin();

        $categories = (new CategoryModel($this->db))->getCategories();
        include_once 'app/views/product/add.php';
    }

    public function save()
    {
        SessionHelper::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? '';
            $category_id = $_POST['category_id'] ?? null;
            $image = '';

            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $image = $this->uploadImage($_FILES['image']);
            }

            $result = $this->productModel->addProduct(
                $name,
                $description,
                $price,
                $category_id,
                $image
            );

            if (is_array($result)) {
                $errors = $result;
                $categories = (new CategoryModel($this->db))->getCategories();
                include 'app/views/product/add.php';
                return;
            }

            $this->redirect('Product');
        }
    }

    public function edit($id)
    {
        SessionHelper::requireAdmin();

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
        SessionHelper::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? '';
            $category_id = $_POST['category_id'] ?? null;

            if (!$id) {
                echo "Thiếu ID sản phẩm.";
                return;
            }

            $image = $_POST['old_image'] ?? '';

            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $newImage = $this->uploadImage($_FILES['image']);

                if (!empty($newImage)) {
                    $image = $newImage;
                }
            }

            $edit = $this->productModel->updateProduct(
                $id,
                $name,
                $description,
                $price,
                $category_id,
                $image
            );

            if ($edit) {
                $this->redirect('Product/show/' . $id);
            }

            echo "Đã xảy ra lỗi khi lưu sản phẩm.";
        }
    }

    public function delete($id)
    {
        SessionHelper::requireAdmin();

        if ($this->productModel->deleteProduct($id)) {
            $this->redirect('Product');
        }

        echo "Đã xảy ra lỗi khi xóa sản phẩm.";
    }

    public function addToCart($id)
    {
        $product = $this->productModel->getProductById($id);

        if (!$product) {
            echo "Không tìm thấy sản phẩm.";
            return;
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity']++;
        } else {
            $_SESSION['cart'][$id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image ?? '',
                'quantity' => 1
            ];
        }

        $this->redirect('Product/cart');
    }

    public function cart()
    {
        $cart = $_SESSION['cart'] ?? [];
        include 'app/views/product/cart.php';
    }

    public function updateCart()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!empty($_POST['quantity'])) {
                foreach ($_POST['quantity'] as $id => $quantity) {
                    $quantity = (int)$quantity;

                    if ($quantity <= 0) {
                        unset($_SESSION['cart'][$id]);
                    } else {
                        $_SESSION['cart'][$id]['quantity'] = $quantity;
                    }
                }
            }
        }

        $this->redirect('Product/cart');
    }

    public function removeFromCart($id)
    {
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }

        $this->redirect('Product/cart');
    }

    public function checkout()
    {
        $cart = $_SESSION['cart'] ?? [];

        if (empty($cart)) {
            $this->redirect('Product/cart');
        }

        include 'app/views/product/checkout.php';
    }

    public function placeOrder()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cart = $_SESSION['cart'] ?? [];

            if (empty($cart)) {
                $this->redirect('Product/cart');
            }

            $customer_name = $_POST['customer_name'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $address = $_POST['address'] ?? '';

            if (empty($customer_name) || empty($phone) || empty($address)) {
                $error = "Vui lòng nhập đầy đủ thông tin đặt hàng.";
                include 'app/views/product/checkout.php';
                return;
            }

            $total = 0;

            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            try {
                $this->db->beginTransaction();

                $query = "INSERT INTO orders (customer_name, phone, address, total)
                          VALUES (:customer_name, :phone, :address, :total)";

                $stmt = $this->db->prepare($query);
                $stmt->bindParam(':customer_name', $customer_name);
                $stmt->bindParam(':phone', $phone);
                $stmt->bindParam(':address', $address);
                $stmt->bindParam(':total', $total);
                $stmt->execute();

                $order_id = $this->db->lastInsertId();

                foreach ($cart as $item) {
                    $subtotal = $item['price'] * $item['quantity'];

                    $queryDetail = "INSERT INTO order_details
                                    (order_id, product_id, product_name, price, quantity, subtotal)
                                    VALUES
                                    (:order_id, :product_id, :product_name, :price, :quantity, :subtotal)";

                    $stmtDetail = $this->db->prepare($queryDetail);
                    $stmtDetail->bindParam(':order_id', $order_id);
                    $stmtDetail->bindParam(':product_id', $item['id']);
                    $stmtDetail->bindParam(':product_name', $item['name']);
                    $stmtDetail->bindParam(':price', $item['price']);
                    $stmtDetail->bindParam(':quantity', $item['quantity']);
                    $stmtDetail->bindParam(':subtotal', $subtotal);
                    $stmtDetail->execute();
                }

                $this->db->commit();

                unset($_SESSION['cart']);

                include 'app/views/product/order_success.php';
            } catch (Exception $e) {
                $this->db->rollBack();
                echo "Lỗi đặt hàng: " . $e->getMessage();
            }
        }
    }

    public function orders()
    {
        SessionHelper::requireAdmin();

        $query = "SELECT * FROM orders ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();

        $orders = $stmt->fetchAll(PDO::FETCH_OBJ);

        include 'app/views/product/orders.php';
    }

    public function orderDetail($id)
    {
        SessionHelper::requireAdmin();

        $query = "SELECT * FROM orders WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        $order = $stmt->fetch(PDO::FETCH_OBJ);

        if (!$order) {
            echo "Không tìm thấy đơn hàng.";
            return;
        }

        $queryDetail = "SELECT * FROM order_details WHERE order_id = :order_id";
        $stmtDetail = $this->db->prepare($queryDetail);
        $stmtDetail->bindParam(':order_id', $id);
        $stmtDetail->execute();

        $orderDetails = $stmtDetail->fetchAll(PDO::FETCH_OBJ);

        include 'app/views/product/order_detail.php';
    }

    private function uploadImage($file)
    {
        $target_dir = "uploads/";

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_name = time() . '_' . uniqid() . '_' . basename($file["name"]);
        $target_file = $target_dir . $file_name;

        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'jfif', 'png', 'gif', 'webp'];

        if (!in_array($imageFileType, $allowedTypes)) {
            return "";
        }

        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            return $target_file;
        }

        return "";
    }
}
?>