<?php
require_once 'app/config/database.php';

$db = (new Database())->getConnection();

$email = 'admin@gmail.com';
$password = 'password';

$stmt = $db->query("SELECT DATABASE() AS dbname");
$dbname = $stmt->fetch(PDO::FETCH_OBJ)->dbname;

$stmt = $db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
$stmt->bindParam(':email', $email);
$stmt->execute();

$user = $stmt->fetch(PDO::FETCH_OBJ);

echo "<pre>";
echo "DATABASE DANG DUNG: " . $dbname . "\n\n";

if (!$user) {
    echo "LOI: Khong tim thay admin@gmail.com trong database\n";
    exit;
}

echo "ID: " . $user->id . "\n";
echo "Name: " . $user->name . "\n";
echo "Email: " . $user->email . "\n";
echo "Role: " . $user->role . "\n";
echo "Is active: " . $user->is_active . "\n";
echo "Email verified: " . $user->email_verified_at . "\n";
echo "Password length: " . strlen($user->password) . "\n";
echo "Password hash: " . $user->password . "\n\n";

echo "Test mat khau 'password': ";
var_dump(password_verify($password, $user->password));

echo "</pre>";