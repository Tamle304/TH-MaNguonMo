<?php
require_once 'app/config/database.php';
require_once 'app/models/ProductModel.php';
require_once 'app/helpers/JwtHelper.php';

class CartApiController
{
    private $db;
    private $productModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    private function jsonResponse($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function getJsonInput()
    {
        return json_decode(file_get_contents("php://input"), true);
    }

    private function initCart()
    {
        if (!isset($_SESSION['api_cart'])) {
            $_SESSION['api_cart'] = [];
        }
    }

    public function index()
    {
        JwtHelper::verifyToken();
        $this->initCart();

        $total = 0;

        foreach ($_SESSION['api_cart'] as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $this->jsonResponse([
            'success' => true,
            'cart' => array_values($_SESSION['api_cart']),
            'total' => $total
        ], 200);
    }

    public function store()
    {
        JwtHelper::verifyToken();
        $this->initCart();

        $data = $this->getJsonInput();

        $productId = $data['product_id'] ?? null;
        $quantity = (int)($data['quantity'] ?? 1);

        if (!$productId || $quantity <= 0) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Sản phẩm hoặc số lượng không hợp lệ'
            ], 400);
        }

        $product = $this->productModel->getProductById($productId);

        if (!$product) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Sản phẩm không tồn tại'
            ], 404);
        }

        if (isset($_SESSION['api_cart'][$productId])) {
            $_SESSION['api_cart'][$productId]['quantity'] += $quantity;
        } else {
            $_SESSION['api_cart'][$productId] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity
            ];
        }

        $this->jsonResponse([
            'success' => true,
            'message' => 'Đã thêm sản phẩm vào giỏ hàng',
            'cart' => array_values($_SESSION['api_cart'])
        ], 201);
    }

    public function update($id)
    {
        JwtHelper::verifyToken();
        $this->initCart();

        $data = $this->getJsonInput();
        $quantity = (int)($data['quantity'] ?? 0);

        if (!isset($_SESSION['api_cart'][$id])) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Sản phẩm không có trong giỏ hàng'
            ], 404);
        }

        if ($quantity <= 0) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Số lượng phải lớn hơn 0'
            ], 400);
        }

        $_SESSION['api_cart'][$id]['quantity'] = $quantity;

        $this->jsonResponse([
            'success' => true,
            'message' => 'Cập nhật số lượng thành công'
        ], 200);
    }

    public function destroy($id)
    {
        JwtHelper::verifyToken();
        $this->initCart();

        if (!isset($_SESSION['api_cart'][$id])) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Sản phẩm không có trong giỏ hàng'
            ], 404);
        }

        unset($_SESSION['api_cart'][$id]);

        $this->jsonResponse([
            'success' => true,
            'message' => 'Đã xóa sản phẩm khỏi giỏ hàng'
        ], 200);
    }

    public function clear()
    {
        JwtHelper::verifyToken();

        $_SESSION['api_cart'] = [];

        $this->jsonResponse([
            'success' => true,
            'message' => 'Đã xóa toàn bộ giỏ hàng'
        ], 200);
    }

    public function total()
    {
        JwtHelper::verifyToken();
        $this->initCart();

        $total = 0;

        foreach ($_SESSION['api_cart'] as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $this->jsonResponse([
            'success' => true,
            'total' => $total
        ], 200);
    }
}
?>