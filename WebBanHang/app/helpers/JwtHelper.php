<?php
class JwtHelper
{
    private static $secretKey = 'shoptech_secret_key_2026';
    private static $expireTime = 86400; // 1 ngày

    private static function base64UrlEncode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64UrlDecode($data)
    {
        $padding = 4 - (strlen($data) % 4);

        if ($padding < 4) {
            $data .= str_repeat('=', $padding);
        }

        return base64_decode(strtr($data, '-_', '+/'));
    }

    public static function createToken($user)
    {
        $header = [
            'typ' => 'JWT',
            'alg' => 'HS256'
        ];

        $payload = [
            'iss' => 'ShopTech',
            'iat' => time(),
            'exp' => time() + self::$expireTime,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role
            ]
        ];

        $base64Header = self::base64UrlEncode(json_encode($header));
        $base64Payload = self::base64UrlEncode(json_encode($payload));

        $signature = hash_hmac(
            'sha256',
            $base64Header . "." . $base64Payload,
            self::$secretKey,
            true
        );

        $base64Signature = self::base64UrlEncode($signature);

        return $base64Header . "." . $base64Payload . "." . $base64Signature;
    }

    public static function verifyToken()
    {
        $headers = function_exists('getallheaders') ? getallheaders() : [];

        $authHeader = $headers['Authorization'] 
            ?? $headers['authorization'] 
            ?? $_SERVER['HTTP_AUTHORIZATION'] 
            ?? '';

        if (!$authHeader || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            self::jsonError('Unauthorized: Thiếu token', 401);
        }

        $token = $matches[1];
        $parts = explode('.', $token);

        if (count($parts) !== 3) {
            self::jsonError('Unauthorized: Token không hợp lệ', 401);
        }

        [$base64Header, $base64Payload, $base64Signature] = $parts;

        $signatureCheck = hash_hmac(
            'sha256',
            $base64Header . "." . $base64Payload,
            self::$secretKey,
            true
        );

        $base64SignatureCheck = self::base64UrlEncode($signatureCheck);

        if (!hash_equals($base64SignatureCheck, $base64Signature)) {
            self::jsonError('Unauthorized: Chữ ký token không hợp lệ', 401);
        }

        $payload = json_decode(self::base64UrlDecode($base64Payload));

        if (!$payload || !isset($payload->user)) {
            self::jsonError('Unauthorized: Payload không hợp lệ', 401);
        }

        if (isset($payload->exp) && time() > $payload->exp) {
            self::jsonError('Unauthorized: Token đã hết hạn', 401);
        }

        return $payload->user;
    }

    public static function requireAdmin()
    {
        $user = self::verifyToken();

        if (($user->role ?? '') !== 'admin') {
            self::jsonError('Forbidden: Không có quyền Admin', 403);
        }

        return $user;
    }

    public static function jsonError($message, $code)
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode([
            'success' => false,
            'message' => $message
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }
}
?>