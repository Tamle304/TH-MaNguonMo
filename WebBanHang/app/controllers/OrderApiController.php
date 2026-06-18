<?php
require_once 'app/config/database.php';
require_once 'app/models/OrderModel.php';
require_once 'app/helpers/JwtHelper.php';

class OrderApiController
{
    private $db;
    private $orderModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->db = (new Database())->getConnection();
        $this->orderModel = new OrderModel($this->db);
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

    public function index()
    {
        $user = JwtHelper::verifyToken();
        $orders = $this->orderModel->getOrders($user);

        $this->jsonResponse([
            'success' => true,
            'orders' => $orders
        ], 200);
    }

    public function show($id)
    {
        $user = JwtHelper::verifyToken();
        $order = $this->orderModel->getOrderById($id);

        if (!$order) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng'
            ], 404);
        }

        if (($user->role ?? '') !== 'admin' && (int)$order->user_id !== (int)$user->id) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Không được xem đơn hàng của người khác'
            ], 403);
        }

        $details = $this->orderModel->getOrderDetails($id);

        $this->jsonResponse([
            'success' => true,
            'order' => $order,
            'details' => $details
        ], 200);
    }

    public function store()
    {
        $user = JwtHelper::verifyToken();

        if (empty($_SESSION['api_cart'])) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Giỏ hàng đang rỗng'
            ], 400);
        }

        $data = $this->getJsonInput();

        $customerName = trim($data['customer_name'] ?? '');
        $phone = trim($data['phone'] ?? '');
        $address = trim($data['address'] ?? '');

        if ($customerName === '' || $phone === '' || $address === '') {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Vui lòng nhập đầy đủ thông tin đặt hàng'
            ], 400);
        }

        $orderId = $this->orderModel->createOrder(
            $user->id,
            $customerName,
            $phone,
            $address,
            $_SESSION['api_cart']
        );

        if (!$orderId) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Tạo đơn hàng thất bại'
            ], 500);
        }

        $_SESSION['api_cart'] = [];

        $this->jsonResponse([
            'success' => true,
            'message' => 'Đặt hàng thành công',
            'order_id' => $orderId
        ], 201);
    }

    public function cancel($id)
    {
        $user = JwtHelper::verifyToken();

        $order = $this->orderModel->getOrderById($id);

        if (!$order) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng'
            ], 404);
        }

        if (($user->role ?? '') !== 'admin' && (int)$order->user_id !== (int)$user->id) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Không được hủy đơn hàng của người khác'
            ], 403);
        }

        $result = $this->orderModel->cancelOrder($id, $user);

        if (!$result) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Hủy đơn hàng thất bại'
            ], 400);
        }

        $this->jsonResponse([
            'success' => true,
            'message' => 'Hủy đơn hàng thành công'
        ], 200);
    }

    public function updateStatus($id)
    {
        JwtHelper::requireAdmin();

        $data = $this->getJsonInput();
        $status = $data['status'] ?? '';

        $result = $this->orderModel->updateStatus($id, $status);

        if (!$result) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Trạng thái không hợp lệ'
            ], 400);
        }

        $this->jsonResponse([
            'success' => true,
            'message' => 'Cập nhật trạng thái đơn hàng thành công'
        ], 200);
    }
}
?>