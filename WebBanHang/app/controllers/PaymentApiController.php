<?php
require_once 'app/config/database.php';
require_once 'app/models/OrderModel.php';
require_once 'app/helpers/JwtHelper.php';

class PaymentApiController
{
    private $db;
    private $orderModel;

    public function __construct()
    {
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

    public function pay($orderId)
    {
        $user = JwtHelper::verifyToken();

        $order = $this->orderModel->getOrderById($orderId);

        if (!$order) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng'
            ], 404);
        }

        if (($user->role ?? '') !== 'admin' && (int)$order->user_id !== (int)$user->id) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Không được thanh toán đơn hàng của người khác'
            ], 403);
        }

        if ($order->payment_status === 'paid') {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Đơn hàng đã thanh toán, không thể thanh toán lại'
            ], 400);
        }

        $data = $this->getJsonInput();
        $method = $data['method'] ?? 'cod';

        $allowed = ['cod', 'bank', 'wallet'];

        if (!in_array($method, $allowed)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Phương thức thanh toán không hợp lệ'
            ], 400);
        }

        $paymentUpdated = $this->orderModel->updatePayment($orderId, $method);

        if (!$paymentUpdated) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Không thể cập nhật thanh toán'
            ], 400);
        }

        $stmt = $this->db->prepare("
            INSERT INTO payments(order_id, method, amount, status)
            VALUES(:order_id, :method, :amount, 'paid')
        ");

        $stmt->bindParam(':order_id', $orderId);
        $stmt->bindParam(':method', $method);
        $stmt->bindParam(':amount', $order->total);
        $stmt->execute();

        $this->jsonResponse([
            'success' => true,
            'message' => 'Thanh toán thành công',
            'method' => $method,
            'amount' => $order->total
        ], 200);
    }
}
?>