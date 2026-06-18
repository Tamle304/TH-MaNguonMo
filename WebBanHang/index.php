<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'app/config/database.php';

if (file_exists('app/models/UserModel.php')) {
    require_once 'app/models/UserModel.php';
}

/*
    Xử lý Remember Me nếu có
*/
if (!isset($_SESSION['user']) && !empty($_COOKIE['remember_token']) && class_exists('UserModel')) {
    $db = (new Database())->getConnection();
    $userModel = new UserModel($db);
    $user = $userModel->getByRememberToken($_COOKIE['remember_token']);

    if ($user) {
        $_SESSION['user'] = $userModel->getById($user->id);
    }
}

/*
    Lấy URL
    Ví dụ:
    /Product/cart
    /Auth/login
    /Admin/users

    API:
    /api/auth/login
    /api/product
    /api/category
    /api/cart
    /api/order
    /api/payment/1
*/
$url = $_GET['url'] ?? 'Product/index';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

/*
|--------------------------------------------------------------------------
| ROUTER CHO WEB API - LAB 5 & LAB 6
|--------------------------------------------------------------------------
*/
if (($url[0] ?? '') === 'api') {
    $resource = $url[1] ?? '';
    $id = $url[2] ?? null;
    $subAction = $url[3] ?? null;
    $method = $_SERVER['REQUEST_METHOD'];

    header('Content-Type: application/json; charset=utf-8');

    switch ($resource) {
        /*
        |--------------------------------------------------------------------------
        | AUTH API
        |--------------------------------------------------------------------------
        | POST /api/auth/register
        | POST /api/auth/login
        | GET  /api/auth/me
        | PUT  /api/auth/profile
        | PUT  /api/auth/change-password
        | POST /api/auth/forgot-password
        */
        case 'auth':
            require_once 'app/controllers/AuthApiController.php';
            $controller = new AuthApiController();
            $action = $url[2] ?? '';

            if ($method === 'POST' && $action === 'register') {
                $controller->register();
            } elseif ($method === 'POST' && $action === 'login') {
                $controller->login();
            } elseif ($method === 'GET' && $action === 'me') {
                $controller->me();
            } elseif ($method === 'PUT' && $action === 'profile') {
                $controller->updateProfile();
            } elseif ($method === 'PUT' && $action === 'change-password') {
                $controller->changePassword();
            } elseif ($method === 'POST' && $action === 'forgot-password') {
                $controller->forgotPassword();
            } else {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'API auth không tồn tại'
                ], JSON_UNESCAPED_UNICODE);
            }
            exit;

        /*
        |--------------------------------------------------------------------------
        | PRODUCT API
        |--------------------------------------------------------------------------
        | GET    /api/product
        | GET    /api/product/1
        | GET    /api/product/search?keyword=iphone
        | GET    /api/product/filter?category_id=1
        | GET    /api/product/sort-price?direction=asc
        | POST   /api/product
        | PUT    /api/product/1
        | DELETE /api/product/1
        */
        case 'product':
            require_once 'app/controllers/ProductApiController.php';
            $controller = new ProductApiController();

            if ($method === 'GET' && $id === 'search') {
                $controller->search();
            } elseif ($method === 'GET' && $id === 'filter') {
                $controller->filter();
            } elseif ($method === 'GET' && $id === 'sort-price') {
                $controller->sortPrice();
            } elseif ($method === 'GET') {
                $id ? $controller->show($id) : $controller->index();
            } elseif ($method === 'POST') {
                $controller->store();
            } elseif ($method === 'PUT' && $id) {
                $controller->update($id);
            } elseif ($method === 'DELETE' && $id) {
                $controller->destroy($id);
            } else {
                http_response_code(405);
                echo json_encode([
                    'success' => false,
                    'message' => 'Method không được phép'
                ], JSON_UNESCAPED_UNICODE);
            }
            exit;

        /*
        |--------------------------------------------------------------------------
        | CATEGORY API
        |--------------------------------------------------------------------------
        | GET    /api/category
        | GET    /api/category/1
        | POST   /api/category
        | PUT    /api/category/1
        | DELETE /api/category/1
        */
        case 'category':
            require_once 'app/controllers/CategoryApiController.php';
            $controller = new CategoryApiController();

            if ($method === 'GET') {
                $id ? $controller->show($id) : $controller->index();
            } elseif ($method === 'POST') {
                $controller->store();
            } elseif ($method === 'PUT' && $id) {
                $controller->update($id);
            } elseif ($method === 'DELETE' && $id) {
                $controller->destroy($id);
            } else {
                http_response_code(405);
                echo json_encode([
                    'success' => false,
                    'message' => 'Method không được phép'
                ], JSON_UNESCAPED_UNICODE);
            }
            exit;

        /*
        |--------------------------------------------------------------------------
        | CART API
        |--------------------------------------------------------------------------
        | GET    /api/cart
        | POST   /api/cart
        | PUT    /api/cart/1
        | DELETE /api/cart/1
        | DELETE /api/cart/clear
        | GET    /api/cart/total
        */
        case 'cart':
            require_once 'app/controllers/CartApiController.php';
            $controller = new CartApiController();

            if ($method === 'GET' && $id === 'total') {
                $controller->total();
            } elseif ($method === 'GET') {
                $controller->index();
            } elseif ($method === 'POST') {
                $controller->store();
            } elseif ($method === 'PUT' && $id) {
                $controller->update($id);
            } elseif ($method === 'DELETE' && $id === 'clear') {
                $controller->clear();
            } elseif ($method === 'DELETE' && $id) {
                $controller->destroy($id);
            } else {
                http_response_code(405);
                echo json_encode([
                    'success' => false,
                    'message' => 'Method không được phép'
                ], JSON_UNESCAPED_UNICODE);
            }
            exit;

        /*
        |--------------------------------------------------------------------------
        | ORDER API
        |--------------------------------------------------------------------------
        | GET  /api/order
        | GET  /api/order/1
        | POST /api/order
        | PUT  /api/order/1/cancel
        | PUT  /api/order/1/status
        */
        case 'order':
            require_once 'app/controllers/OrderApiController.php';
            $controller = new OrderApiController();

            if ($method === 'GET') {
                $id ? $controller->show($id) : $controller->index();
            } elseif ($method === 'POST') {
                $controller->store();
            } elseif ($method === 'PUT' && $id && $subAction === 'cancel') {
                $controller->cancel($id);
            } elseif ($method === 'PUT' && $id && $subAction === 'status') {
                $controller->updateStatus($id);
            } else {
                http_response_code(405);
                echo json_encode([
                    'success' => false,
                    'message' => 'Method không được phép'
                ], JSON_UNESCAPED_UNICODE);
            }
            exit;

        /*
        |--------------------------------------------------------------------------
        | PAYMENT API
        |--------------------------------------------------------------------------
        | POST /api/payment/1
        */
        case 'payment':
            require_once 'app/controllers/PaymentApiController.php';
            $controller = new PaymentApiController();

            if ($method === 'POST' && $id) {
                $controller->pay($id);
            } else {
                http_response_code(405);
                echo json_encode([
                    'success' => false,
                    'message' => 'Method không được phép'
                ], JSON_UNESCAPED_UNICODE);
            }
            exit;

        default:
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'API không tồn tại'
            ], JSON_UNESCAPED_UNICODE);
            exit;
    }
}

/*
|--------------------------------------------------------------------------
| ROUTER CŨ CHO WEBSITE MVC
|--------------------------------------------------------------------------
*/

/*
    Xác định controller
*/
$controllerName = isset($url[0]) && $url[0] !== ''
    ? ucfirst($url[0]) . 'Controller'
    : 'ProductController';

/*
    Xác định action
*/
$action = isset($url[1]) && $url[1] !== ''
    ? $url[1]
    : 'index';

/*
    Đường dẫn controller
*/
$controllerFile = 'app/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    die('Controller not found: ' . htmlspecialchars($controllerName));
}

require_once $controllerFile;

if (!class_exists($controllerName)) {
    die('Class controller không tồn tại: ' . htmlspecialchars($controllerName));
}

$controller = new $controllerName();

if (!method_exists($controller, $action)) {
    die('Action not found: ' . htmlspecialchars($action));
}

/*
    Gọi action và truyền tham số còn lại
*/
$params = array_slice($url, 2);
call_user_func_array([$controller, $action], $params);
?>