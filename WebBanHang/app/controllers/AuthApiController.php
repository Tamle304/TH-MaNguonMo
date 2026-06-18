<?php
require_once 'app/config/database.php';
require_once 'app/models/UserModel.php';
require_once 'app/helpers/JwtHelper.php';

class AuthApiController
{
    private $db;
    private $userModel;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->userModel = new UserModel($this->db);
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

    public function register()
    {
        $data = $this->getJsonInput();

        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Dữ liệu đăng ký không hợp lệ'
            ], 400);
        }

        $result = $this->userModel->create($name, $email, $password, 'user');

        if (is_array($result)) {
            $this->jsonResponse([
                'success' => false,
                'errors' => $result
            ], 400);
        }

        $this->jsonResponse([
            'success' => true,
            'message' => 'Đăng ký thành công'
        ], 201);
    }

    public function login()
    {
        $data = $this->getJsonInput();

        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        $user = $this->userModel->getByEmail($email);

        if (!$user || !password_verify($password, $user->password)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Email hoặc mật khẩu không đúng'
            ], 401);
        }

        if ((int)$user->is_active !== 1) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Tài khoản đã bị khóa'
            ], 403);
        }

        $token = JwtHelper::createToken($user);

        $this->jsonResponse([
            'success' => true,
            'message' => 'Đăng nhập thành công',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role
            ]
        ], 200);
    }

    public function me()
    {
        $userToken = JwtHelper::verifyToken();
        $user = $this->userModel->getById($userToken->id);

        $this->jsonResponse([
            'success' => true,
            'user' => $user
        ], 200);
    }

    public function updateProfile()
    {
        $userToken = JwtHelper::verifyToken();
        $data = $this->getJsonInput();

        $name = trim($data['name'] ?? '');
        $phone = trim($data['phone'] ?? '');
        $address = trim($data['address'] ?? '');

        if ($name === '') {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Họ tên không được rỗng'
            ], 400);
        }

        $this->userModel->updateProfile($userToken->id, $name, $phone, $address);

        $this->jsonResponse([
            'success' => true,
            'message' => 'Cập nhật hồ sơ thành công'
        ], 200);
    }

    public function changePassword()
    {
        $userToken = JwtHelper::verifyToken();
        $data = $this->getJsonInput();

        $oldPassword = $data['old_password'] ?? '';
        $newPassword = $data['new_password'] ?? '';

        if (strlen($newPassword) < 6) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Mật khẩu mới phải từ 6 ký tự'
            ], 400);
        }

        $result = $this->userModel->changePassword($userToken->id, $oldPassword, $newPassword);

        if ($result !== true) {
            $this->jsonResponse([
                'success' => false,
                'message' => $result
            ], 400);
        }

        $this->jsonResponse([
            'success' => true,
            'message' => 'Đổi mật khẩu thành công'
        ], 200);
    }

    public function forgotPassword()
    {
        $data = $this->getJsonInput();
        $email = trim($data['email'] ?? '');

        $token = $this->userModel->createResetToken($email);

        if (!$token) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Không tìm thấy email'
            ], 404);
        }

        $this->jsonResponse([
            'success' => true,
            'message' => 'Tạo token đặt lại mật khẩu thành công',
            'reset_token_demo' => $token
        ], 200);
    }
}
?>