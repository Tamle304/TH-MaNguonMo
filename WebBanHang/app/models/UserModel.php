<?php
class UserModel
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getById($id)
    {
        $query = "SELECT id, name, email, phone, address, avatar, role, is_active, email_verified_at, created_at 
                  FROM users 
                  WHERE id = :id 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function getByEmail($email)
    {
        $query = "SELECT * FROM users 
                  WHERE email = :email 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function getAll()
    {
        $query = "SELECT id, name, email, phone, address, avatar, role, is_active, email_verified_at, created_at 
                  FROM users 
                  ORDER BY id DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function create($name, $email, $password, $role = 'user')
    {
        if ($this->getByEmail($email)) {
            return ['email' => 'Email đã tồn tại'];
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $verifyToken = bin2hex(random_bytes(32));

        $query = "INSERT INTO users 
                  (name, email, password, role, verify_token, is_active) 
                  VALUES 
                  (:name, :email, :password, :role, :verify_token, 1)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hash);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':verify_token', $verifyToken);

        return $stmt->execute() ? $verifyToken : false;
    }

    public function verifyEmail($token)
    {
        $query = "UPDATE users 
                  SET email_verified_at = NOW(), 
                      verify_token = NULL,
                      is_active = 1
                  WHERE verify_token = :token";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':token', $token);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function updateProfile($id, $name, $phone, $address, $avatar = null)
    {
        if ($avatar) {
            $query = "UPDATE users 
                      SET name = :name, 
                          phone = :phone, 
                          address = :address, 
                          avatar = :avatar 
                      WHERE id = :id";
        } else {
            $query = "UPDATE users 
                      SET name = :name, 
                          phone = :phone, 
                          address = :address 
                      WHERE id = :id";
        }

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':address', $address);

        if ($avatar) {
            $stmt->bindParam(':avatar', $avatar);
        }

        return $stmt->execute();
    }

    public function changePassword($id, $oldPassword, $newPassword)
    {
        $query = "SELECT password 
                  FROM users 
                  WHERE id = :id 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_OBJ);

        if (!$user || !password_verify($oldPassword, $user->password)) {
            return 'Mật khẩu hiện tại không đúng';
        }

        $hash = password_hash($newPassword, PASSWORD_DEFAULT);

        $queryUpdate = "UPDATE users 
                        SET password = :password 
                        WHERE id = :id";

        $stmtUpdate = $this->conn->prepare($queryUpdate);
        $stmtUpdate->bindParam(':id', $id);
        $stmtUpdate->bindParam(':password', $hash);

        return $stmtUpdate->execute();
    }

    public function createResetToken($email)
    {
        $user = $this->getByEmail($email);

        if (!$user) {
            return false;
        }

        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', time() + 3600);

        $query = "UPDATE users 
                  SET reset_token = :token, 
                      reset_expires = :expires 
                  WHERE email = :email";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':token', $token);
        $stmt->bindParam(':expires', $expires);
        $stmt->bindParam(':email', $email);

        return $stmt->execute() ? $token : false;
    }

    public function resetPassword($token, $newPassword)
    {
        // FIX CHÍ MẠNG TẠI ĐÂY: Lấy thời gian hiện tại của PHP để so sánh, tránh lệch giờ giữa PHP và MySQL khi đổi máy
        $currentTime = date('Y-m-d H:i:s');

        $query = "SELECT id FROM users 
                  WHERE reset_token = :token 
                  AND reset_expires > :current_time 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':token', $token);
        $stmt->bindParam(':current_time', $currentTime);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_OBJ);

        if (!$user) {
            return false;
        }

        $hash = password_hash($newPassword, PASSWORD_DEFAULT);

        $queryUpdate = "UPDATE users 
                        SET password = :password,
                            reset_token = NULL,
                            reset_expires = NULL,
                            email_verified_at = NOW(),
                            is_active = 1
                        WHERE id = :id";

        $stmtUpdate = $this->conn->prepare($queryUpdate);

        $stmtUpdate->bindParam(':password', $hash);
        $stmtUpdate->bindParam(':id', $user->id);

        return $stmtUpdate->execute();
    }

    public function saveRememberToken($id, $token)
    {
        $hash = hash('sha256', $token);

        $query = "UPDATE users 
                  SET remember_token = :token 
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':token', $hash);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    public function getByRememberToken($token)
    {
        $hash = hash('sha256', $token);

        $query = "SELECT * FROM users 
                  WHERE remember_token = :token 
                  AND is_active = 1 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':token', $hash);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function clearRememberToken($id)
    {
        $query = "UPDATE users 
                  SET remember_token = NULL 
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    public function toggleLock($id)
    {
        $query = "UPDATE users 
                  SET is_active = IF(is_active = 1, 0, 1) 
                  WHERE id = :id 
                  AND role <> 'admin'";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    public function updateRole($id, $role)
    {
        if (!in_array($role, ['admin', 'user'])) {
            return false;
        }

        $query = "UPDATE users 
                  SET role = :role 
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':role', $role);

        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $query = "DELETE FROM users 
                  WHERE id = :id 
                  AND role <> 'admin'";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }
}
?>