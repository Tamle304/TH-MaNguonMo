<?php
class OrderModel
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function createOrder($userId, $customerName, $phone, $address, $cart)
    {
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $this->conn->beginTransaction();

        try {
            $query = "INSERT INTO orders 
                      (user_id, customer_name, phone, address, total, status, payment_status)
                      VALUES 
                      (:user_id, :customer_name, :phone, :address, :total, 'pending', 'unpaid')";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':user_id', $userId);
            $stmt->bindParam(':customer_name', $customerName);
            $stmt->bindParam(':phone', $phone);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':total', $total);

            $stmt->execute();

            $orderId = $this->conn->lastInsertId();

            foreach ($cart as $item) {
                $subtotal = $item['price'] * $item['quantity'];

                $detailQuery = "INSERT INTO order_details
                                (order_id, product_id, product_name, price, quantity, subtotal)
                                VALUES
                                (:order_id, :product_id, :product_name, :price, :quantity, :subtotal)";

                $detailStmt = $this->conn->prepare($detailQuery);

                $detailStmt->bindParam(':order_id', $orderId);
                $detailStmt->bindParam(':product_id', $item['product_id']);
                $detailStmt->bindParam(':product_name', $item['name']);
                $detailStmt->bindParam(':price', $item['price']);
                $detailStmt->bindParam(':quantity', $item['quantity']);
                $detailStmt->bindParam(':subtotal', $subtotal);

                $detailStmt->execute();
            }

            $this->conn->commit();

            return $orderId;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function getOrders($user)
    {
        if (($user->role ?? '') === 'admin') {
            $query = "SELECT * FROM orders ORDER BY id DESC";
            $stmt = $this->conn->prepare($query);
        } else {
            $query = "SELECT * FROM orders WHERE user_id = :user_id ORDER BY id DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $user->id);
        }

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getOrderById($id)
    {
        $query = "SELECT * FROM orders WHERE id = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function getOrderDetails($orderId)
    {
        $query = "SELECT * FROM order_details WHERE order_id = :order_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':order_id', $orderId);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function cancelOrder($id, $user)
    {
        if (($user->role ?? '') === 'admin') {
            $query = "UPDATE orders SET status = 'cancelled' WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
        } else {
            $query = "UPDATE orders 
                      SET status = 'cancelled' 
                      WHERE id = :id AND user_id = :user_id";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':user_id', $user->id);
        }

        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function updateStatus($id, $status)
    {
        $allowed = ['pending', 'processing', 'shipping', 'completed', 'cancelled'];

        if (!in_array($status, $allowed)) {
            return false;
        }

        $query = "UPDATE orders SET status = :status WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    public function updatePayment($id, $method)
    {
        $query = "UPDATE orders 
                  SET payment_status = 'paid',
                      payment_method = :method
                  WHERE id = :id AND payment_status <> 'paid'";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':method', $method);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}
?>