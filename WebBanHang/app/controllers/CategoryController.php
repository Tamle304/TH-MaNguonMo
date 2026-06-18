<?php
require_once('app/config/database.php');
require_once('app/models/CategoryModel.php');
require_once('app/helpers/SessionHelper.php');

class CategoryController
{
    private $categoryModel;
    private $db;

    public function __construct()
    {
        SessionHelper::start();
        SessionHelper::requireAdmin();

        $this->db = (new Database())->getConnection();
        $this->categoryModel = new CategoryModel($this->db);
    }

    private function redirect($url)
    {
        header('Location: /index.php?url=' . $url);
        exit;
    }

    public function index()
    {
        $categories = $this->categoryModel->getCategories();
        include 'app/views/category/list.php';
    }

    public function add()
    {
        include 'app/views/category/add.php';
    }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Category');
        }

        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';

        $result = $this->categoryModel->addCategory($name, $description);

        if (is_array($result)) {
            $errors = $result;
            include 'app/views/category/add.php';
            return;
        }

        $_SESSION['flash_success'] = 'Thêm danh mục thành công.';
        $this->redirect('Category');
    }

    public function edit($id)
    {
        $category = $this->categoryModel->getCategoryById($id);

        if (!$category) {
            $_SESSION['flash_error'] = 'Không tìm thấy danh mục.';
            $this->redirect('Category');
        }

        include 'app/views/category/edit.php';
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Category');
        }

        $id = $_POST['id'] ?? null;
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';

        if (!$id) {
            $_SESSION['flash_error'] = 'Thiếu ID danh mục.';
            $this->redirect('Category');
        }

        $result = $this->categoryModel->updateCategory($id, $name, $description);

        if (is_array($result)) {
            $errors = $result;
            $category = (object)[
                'id' => $id,
                'name' => $name,
                'description' => $description
            ];
            include 'app/views/category/edit.php';
            return;
        }

        $_SESSION['flash_success'] = 'Cập nhật danh mục thành công.';
        $this->redirect('Category');
    }

    public function delete($id)
    {
        $this->categoryModel->deleteCategory($id);

        $_SESSION['flash_success'] = 'Xóa danh mục thành công.';
        $this->redirect('Category');
    }
}
?>