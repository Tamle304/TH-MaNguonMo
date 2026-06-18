<?php
require_once 'app/config/database.php';
require_once 'app/models/ProductModel.php';
require_once 'app/models/CategoryModel.php';
require_once 'app/helpers/JwtHelper.php';

class ProductApiController
{
    private $db;
    private $productModel;
    private $categoryModel;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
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
        $products = $this->productModel->getProducts();

        $this->jsonResponse([
            'success' => true,
            'data' => $products
        ], 200);
    }

    public function show($id)
    {
        $product = $this->productModel->getProductById($id);

        if (!$product) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Không tìm thấy sản phẩm'
            ], 404);
        }

        $this->jsonResponse([
            'success' => true,
            'data' => $product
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
        $price = $data['price'] ?? 0;
        $category_id = $data['category_id'] ?? null;
        $image = trim($data['image'] ?? '');

        if (!$this->categoryModel->getCategoryById($category_id)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Danh mục sản phẩm không hợp lệ'
            ], 400);
        }

        if ($image !== '' && !preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $image)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Hình ảnh sản phẩm không đúng định dạng'
            ], 400);
        }

        $result = $this->productModel->addProduct($name, $description, $price, $category_id, $image);

        if (is_array($result)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $result
            ], 400);
        }

        $this->jsonResponse([
            'success' => true,
            'message' => 'Thêm sản phẩm thành công'
        ], 201);
    }

    public function update($id)
    {
        JwtHelper::requireAdmin();

        $product = $this->productModel->getProductById($id);

        if (!$product) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Không tìm thấy sản phẩm'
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
        $price = $data['price'] ?? 0;
        $category_id = $data['category_id'] ?? null;
        $image = trim($data['image'] ?? '');

        if (!$this->categoryModel->getCategoryById($category_id)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Danh mục sản phẩm không hợp lệ'
            ], 400);
        }

        if ($image !== '' && !preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $image)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Hình ảnh sản phẩm không đúng định dạng'
            ], 400);
        }

        $result = $this->productModel->updateProduct($id, $name, $description, $price, $category_id, $image);

        if (is_array($result)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $result
            ], 400);
        }

        $this->jsonResponse([
            'success' => true,
            'message' => 'Cập nhật sản phẩm thành công'
        ], 200);
    }

    public function destroy($id)
    {
        JwtHelper::requireAdmin();

        $product = $this->productModel->getProductById($id);

        if (!$product) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Không tìm thấy sản phẩm'
            ], 404);
        }

        $this->productModel->deleteProduct($id);

        $this->jsonResponse([
            'success' => true,
            'message' => 'Xóa sản phẩm thành công'
        ], 200);
    }

    public function search()
    {
        $keyword = trim($_GET['keyword'] ?? '');
        $products = $this->productModel->searchProducts($keyword);

        $this->jsonResponse([
            'success' => true,
            'data' => $products
        ], 200);
    }

    public function filter()
    {
        $categoryId = $_GET['category_id'] ?? null;

        if (!$categoryId) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Thiếu category_id'
            ], 400);
        }

        $products = $this->productModel->filterByCategory($categoryId);

        $this->jsonResponse([
            'success' => true,
            'data' => $products
        ], 200);
    }

    public function sortPrice()
    {
        $direction = $_GET['direction'] ?? 'asc';
        $products = $this->productModel->sortByPrice($direction);

        $this->jsonResponse([
            'success' => true,
            'data' => $products
        ], 200);
    }
}
?>