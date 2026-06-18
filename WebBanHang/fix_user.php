<?php
require_once 'app/config/database.php';

$db = (new Database())->getConnection();

$email = 'user@gmail.com';
$plainPassword = '123456';
$newHash = password_hash($plainPassword, PASSWORD_DEFAULT);

$stmt = $db->prepare("
    UPDATE users
    SET 
        password = :password,
        role = 'user',
        is_active = 1,
        email_verified_at = NOW(),
        verify_token = NULL,
        remember_token = NULL,
        reset_token = NULL,
        reset_expires = NULL
    WHERE email = :email
");

$stmt->bindParam(':password', $newHash);
$stmt->bindParam(':email', $email);

if ($stmt->execute()) {
    echo "<pre>";
    echo "Da cap nhat user thanh cong\n";
    echo "Email: user@gmail.com\n";
    echo "Mat khau moi: 123456\n";
    echo "Kiem tra password_verify: ";
    var_dump(password_verify('123456', $newHash));
    echo "</pre>";
} else {
    echo "Cap nhat that bai";
}
