<?php
require_once('app/config/database.php');
require_once('app/models/UserModel.php');
require_once('app/helpers/SessionHelper.php');

class AuthController
{
    private $db;
    private $userModel;

    public function __construct()
    {
        SessionHelper::start();
        $this->db = (new Database())->getConnection();
        $this->userModel = new UserModel($this->db);
    }

    private function redirect($url)
    {
        header('Location: /index.php?url=' . $url);
        exit;
    }

    private function loginUser($user)
    {
        $_SESSION['user'] = $this->userModel->getById($user->id);
    }

    public function login()
    {
        include 'app/views/auth/login.php';
    }

    public function handleLogin()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Auth/login');
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);

        $user = $this->userModel->getByEmail($email);

        if (!$user || !password_verify($password, $user->password)) {
            $_SESSION['flash_error'] = 'Email hoặc mật khẩu không đúng.';
            $this->redirect('Auth/login');
        }

        if ((int)$user->is_active !== 1) {
            $_SESSION['flash_error'] = 'Tài khoản đã bị khóa. Vui lòng liên hệ Admin.';
            $this->redirect('Auth/login');
        }

        if (empty($user->email_verified_at)) {
            $_SESSION['flash_error'] = 'Bạn cần xác thực email trước khi đăng nhập.';
            $this->redirect('Auth/login');
        }

        $this->loginUser($user);

        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $this->userModel->saveRememberToken($user->id, $token);
            setcookie('remember_token', $token, time() + 86400 * 30, '/', '', false, true);
        }

        $this->redirect('Product');
    }

    public function register()
    {
        include 'app/views/auth/register.php';
    }

    public function handleRegister()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Auth/register');
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $errors = [];

        if ($name === '') {
            $errors[] = 'Vui lòng nhập họ tên.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email không hợp lệ.';
        }

        if (strlen($password) < 6) {
            $errors[] = 'Mật khẩu phải từ 6 ký tự.';
        }

        if ($password !== $confirm) {
            $errors[] = 'Mật khẩu xác nhận không khớp.';
        }

        if (!empty($errors)) {
            include 'app/views/auth/register.php';
            return;
        }

        $token = $this->userModel->create($name, $email, $password, 'user');

        if (is_array($token)) {
            $errors = array_values($token);
            include 'app/views/auth/register.php';
            return;
        }

        if (!$token) {
            $errors[] = 'Đăng ký thất bại. Vui lòng thử lại.';
            include 'app/views/auth/register.php';
            return;
        }

        $verifyLink = '/index.php?url=Auth/verify/' . $token;
        include 'app/views/auth/verify_notice.php';
    }

    public function verify($token)
    {
        if ($this->userModel->verifyEmail($token)) {
            $_SESSION['flash_success'] = 'Xác thực email thành công. Bạn có thể đăng nhập.';
        } else {
            $_SESSION['flash_error'] = 'Link xác thực không hợp lệ hoặc đã sử dụng.';
        }

        $this->redirect('Auth/login');
    }

    public function forgotPassword()
    {
        include 'app/views/auth/forgot_password.php';
    }

    public function sendResetLink()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Auth/forgotPassword');
        }

        $email = trim($_POST['email'] ?? '');
        $token = $this->userModel->createResetToken($email);

        if ($token) {
            $resetLink = '/index.php?url=Auth/resetPassword/' . $token;
            include 'app/views/auth/reset_notice.php';
            return;
        }

        $_SESSION['flash_error'] = 'Không tìm thấy email trong hệ thống.';
        $this->redirect('Auth/forgotPassword');
    }

    public function resetPassword($token = '')
    {
        if (empty($token)) {
            $_SESSION['flash_error'] = 'Thiếu mã đặt lại mật khẩu.';
            $this->redirect('Auth/forgotPassword');
        }

        include 'app/views/auth/reset_password.php';
    }

    public function handleResetPassword()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Auth/forgotPassword');
        }

        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (strlen($password) < 6) {
            $error = 'Mật khẩu mới phải từ 6 ký tự.';
            include 'app/views/auth/reset_password.php';
            return;
        }

        if ($password !== $confirm) {
            $error = 'Mật khẩu xác nhận không khớp.';
            include 'app/views/auth/reset_password.php';
            return;
        }

        if ($this->userModel->resetPassword($token, $password)) {
            $_SESSION['flash_success'] = 'Đặt lại mật khẩu thành công.';
            $this->redirect('Auth/login');
        }

        $error = 'Link đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.';
        include 'app/views/auth/reset_password.php';
    }

    public function logout()
    {
        if (isset($_SESSION['user'])) {
            $this->userModel->clearRememberToken($_SESSION['user']->id);
        }

        setcookie('remember_token', '', time() - 3600, '/', '', false, true);
        unset($_SESSION['user']);

        $this->redirect('Auth/login');
    }
}
?>