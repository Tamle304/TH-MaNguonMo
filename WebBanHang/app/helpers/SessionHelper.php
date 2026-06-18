<?php
class SessionHelper
{
    public static function start()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function currentUser()
    {
        self::start();
        return $_SESSION['user'] ?? null;
    }

    public static function isLoggedIn()
    {
        self::start();
        return isset($_SESSION['user']);
    }

    public static function isAdmin()
    {
        self::start();
        return isset($_SESSION['user']) && ($_SESSION['user']->role ?? '') === 'admin';
    }

    public static function requireLogin()
    {
        self::start();

        if (!self::isLoggedIn()) {
            $_SESSION['flash_error'] = 'Bạn cần đăng nhập để truy cập chức năng này.';
            header('Location: /index.php?url=Auth/login');
            exit;
        }
    }

    public static function requireAdmin()
    {
        self::requireLogin();

        if (!self::isAdmin()) {
            http_response_code(403);

            echo '<!DOCTYPE html>';
            echo '<html lang="vi">';
            echo '<head>';
            echo '<meta charset="UTF-8">';
            echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
            echo '<title>Không có quyền</title>';
            echo '<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">';
            echo '<style>';
            echo 'body{background:#f4f7fb;font-family:Arial,Helvetica,sans-serif;}';
            echo '.box{max-width:650px;margin:100px auto;background:#fff;padding:35px;border-radius:20px;text-align:center;box-shadow:0 10px 35px rgba(0,0,0,.08);}';
            echo '.icon{font-size:70px;color:#d70018;margin-bottom:15px;}';
            echo 'h2{font-weight:900;color:#111827;margin-bottom:12px;}';
            echo 'p{color:#6b7280;font-size:17px;}';
            echo '.btn-red{background:#d70018;color:#fff;border-radius:12px;padding:12px 22px;font-weight:800;text-decoration:none;display:inline-block;margin-top:15px;}';
            echo '.btn-red:hover{color:#fff;text-decoration:none;background:#b91c1c;}';
            echo '</style>';
            echo '</head>';
            echo '<body>';
            echo '<div class="box">';
            echo '<div class="icon">🚫</div>';
            echo '<h2>Bạn không có quyền truy cập chức năng quản trị.</h2>';
            echo '<p>Chức năng này chỉ dành cho tài khoản Admin.</p>';
            echo '<a class="btn-red" href="/index.php?url=Product">Quay lại trang chủ</a>';
            echo '</div>';
            echo '</body>';
            echo '</html>';

            exit;
        }
    }

    public static function flash($key)
    {
        self::start();

        $value = $_SESSION[$key] ?? null;
        unset($_SESSION[$key]);

        return $value;
    }
}
?>