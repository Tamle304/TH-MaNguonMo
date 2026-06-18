<?php
require_once('app/config/database.php');
require_once('app/models/UserModel.php');
require_once('app/helpers/SessionHelper.php');

class AdminController
{
    private $db;
    private $userModel;

    public function __construct()
    {
        SessionHelper::start();
        SessionHelper::requireAdmin();

        $this->db = (new Database())->getConnection();
        $this->userModel = new UserModel($this->db);
    }

    public function users()
    {
        $users = $this->userModel->getAll();
        include 'app/views/admin/users.php';
    }

    public function toggleLock($id)
    {
        $this->userModel->toggleLock($id);
        $_SESSION['flash_success'] = 'Cập nhật trạng thái tài khoản thành công.';

        // Đã sửa đường dẫn điều hướng về chuẩn index.php?url=
        header('Location: /index.php?url=Admin/users');
        exit;
    }

    public function updateRole()
    {
        $id = $_POST['id'] ?? null;
        $role = $_POST['role'] ?? 'user';

        if ($id) {
            $this->userModel->updateRole($id, $role);
        }

        $_SESSION['flash_success'] = 'Cập nhật vai trò thành công.';
        
        // Đã sửa đường dẫn điều hướng về chuẩn index.php?url=
        header('Location: /index.php?url=Admin/users');
        exit;
    }
}
?>