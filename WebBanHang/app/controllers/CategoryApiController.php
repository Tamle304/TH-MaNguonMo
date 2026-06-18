<?php
require_once 'app/config/database.php';
require_once 'app/models/CategoryModel.php';
require_once 'app/helpers/JwtHelper.php';

class CategoryApiController
{
    private $db;
    private $categoryModel;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->categoryModel = new CategoryModel($this->db);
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
        $categories = $this->categoryModel->getCategories();

        $this->jsonResponse([
            'success' => true,
            'data' => $categories
        ], 200);
    }

    public function show($id)
    {
        $category = $this->categoryModel->getCategoryById($id);

        if (!$category) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Không tìm thấy danh mục'
            ], 404);
        }

        $this->jsonResponse([
            'success' => true,
            'data' => $category
        ], 200);
    }

    public function store()
    {
        JwtHelper::requireAdmin();

        $data = $this->getJsonInput();

        if (!$data) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Dữ liệu JSON không hợp lệ'
            ], 400);
        }

        $name = trim($data['name'] ?? '');
        $description = trim($data['description'] ?? '');

        $result = $this->categoryModel->addCategory($name, $description);

        if (is_array($result)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $result
            ], 400);
        }

        $this->jsonResponse([
            'success' => true,
            'message' => 'Thêm danh mục thành công'
        ], 201);
    }

    public function update($id)
    {
        JwtHelper::requireAdmin();

        $category = $this->categoryModel->getCategoryById($id);

        if (!$category) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Không tìm thấy danh mục'
            ], 404);
        }

        $data = $this->getJsonInput();

        if (!$data) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Dữ liệu JSON không hợp lệ'
            ], 400);
        }

        $name = trim($data['name'] ?? '');
        $description = trim($data['description'] ?? '');

        $result = $this->categoryModel->updateCategory($id, $name, $description);

        if (is_array($result)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $result
            ], 400);
        }

        $this->jsonResponse([
            'success' => true,
            'message' => 'Cập nhật danh mục thành công'
        ], 200);
    }

    public function destroy($id)
    {
        JwtHelper::requireAdmin();

        $category = $this->categoryModel->getCategoryById($id);

        if (!$category) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Không tìm thấy danh mục'
            ], 404);
        }

        if ($this->categoryModel->hasProducts($id)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Không thể xóa danh mục vì vẫn còn sản phẩm thuộc danh mục này'
            ], 400);
        }

        $this->categoryModel->deleteCategory($id);

        $this->jsonResponse([
            'success' => true,
            'message' => 'Xóa danh mục thành công'
        ], 200);
    }
}
?>