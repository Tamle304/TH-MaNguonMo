<?php
require_once('app/config/database.php');
require_once('app/models/UserModel.php');
require_once('app/helpers/SessionHelper.php');

class UserController
{
    private $db;
    private $userModel;

    public function __construct()
    {
        SessionHelper::start();
        SessionHelper::requireLogin();

        $this->db = (new Database())->getConnection();
        $this->userModel = new UserModel($this->db);
    }

    private function redirect($url)
    {
        header('Location: /index.php?url=' . $url);
        exit;
    }

    public function profile()
    {
        $user = $this->userModel->getById($_SESSION['user']->id);
        include 'app/views/user/profile.php';
    }

    public function updateProfile()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('User/profile');
        }

        $id = $_SESSION['user']->id;
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $avatar = null;

        if ($name === '') {
            $_SESSION['flash_error'] = 'Họ tên không được để trống.';
            $this->redirect('User/profile');
        }

        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === 0) {
            $avatar = $this->uploadAvatar($_FILES['avatar']);

            if ($avatar === false) {
                $_SESSION['flash_error'] = 'Ảnh đại diện không hợp lệ. Chỉ nhận JPG, JPEG, PNG, GIF, WEBP, JFIF.';
                $this->redirect('User/profile');
            }
        }

        $this->userModel->updateProfile($id, $name, $phone, $address, $avatar);

        $_SESSION['user'] = $this->userModel->getById($id);
        $_SESSION['flash_success'] = 'Cập nhật hồ sơ thành công.';

        $this->redirect('User/profile');
    }

    public function changePassword()
    {
        include 'app/views/user/change_password.php';
    }

    public function handleChangePassword()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('User/changePassword');
        }

        $old = $_POST['old_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if ($old === '') {
            $_SESSION['flash_error'] = 'Vui lòng nhập mật khẩu hiện tại.';
            $this->redirect('User/changePassword');
        }

        if (strlen($new) < 6) {
            $_SESSION['flash_error'] = 'Mật khẩu mới phải từ 6 ký tự.';
            $this->redirect('User/changePassword');
        }

        if ($new !== $confirm) {
            $_SESSION['flash_error'] = 'Mật khẩu xác nhận không khớp.';
            $this->redirect('User/changePassword');
        }

        $result = $this->userModel->changePassword($_SESSION['user']->id, $old, $new);

        if ($result === true) {
            $_SESSION['flash_success'] = 'Đổi mật khẩu thành công.';
            $this->redirect('User/profile');
        }

        $_SESSION['flash_error'] = $result ?: 'Đổi mật khẩu thất bại.';
        $this->redirect('User/changePassword');
    }

    private function uploadAvatar($file)
    {
        $targetDir = 'uploads/avatars/';

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'jfif'];

        if (!in_array($extension, $allowed)) {
            return false;
        }

        $fileName = time() . '_' . uniqid() . '.' . $extension;
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            return $targetFile;
        }

        return false;
    }
}
?>