<?php
require_once 'app/config/database.php';

$db = (new Database())->getConnection();

$email = 'admin@gmail.com';
$plainPassword = '123456';
$newHash = password_hash($plainPassword, PASSWORD_DEFAULT);

$stmt = $db->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
$stmt->bindParam(':email', $email);
$stmt->execute();

$admin = $stmt->fetch(PDO::FETCH_OBJ);

if ($admin) {
    $stmt = $db->prepare("
        UPDATE users
        SET 
            name = 'Administrator',
            password = :password,
            role = 'admin',
            is_active = 1,
            email_verified_at = NOW(),
            verify_token = NULL,
            remember_token = NULL,
            reset_token = NULL,
            reset_expires = NULL
        WHERE email = :email
    ");
} else {
    $stmt = $db->prepare("
        INSERT INTO users
        (name, email, password, role, is_active, email_verified_at)
        VALUES
        ('Administrator', :email, :password, 'admin', 1, NOW())
    ");
}

$stmt->bindParam(':password', $newHash);
$stmt->bindParam(':email', $email);
$stmt->execute();

echo "<pre>";
echo "Da tao/cap nhat admin thanh cong\n";
echo "Email: admin@gmail.com\n";
echo "Mat khau: 123456\n";
echo "Kiem tra password_verify: ";
var_dump(password_verify('123456', $newHash));
echo "</pre>";