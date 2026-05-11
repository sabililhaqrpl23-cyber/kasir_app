<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Core/Database.php';

$db = Database::getInstance()->getConnection();

// Password baru: admin123
$newPassword = 'admin123';
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

// Update password admin
$sql = "UPDATE admin SET password = '$hashedPassword' WHERE email = 'admin@gmail.com'";

if ($db->query($sql)) {
    echo "<h2 style='color:green'>✅ Password admin berhasil diupdate!</h2>";
    echo "Email: admin@gmail.com<br>";
    echo "Password: admin123<br>";
} else {
    echo "<h2 style='color:red'>❌ Gagal update: " . $db->error . "</h2>";
}

// Tampilkan data admin
$result = $db->query("SELECT id, email, password FROM admin WHERE email = 'admin@gmail.com'");
if ($row = $result->fetch_assoc()) {
    echo "<hr>";
    echo "<h3>Data Admin:</h3>";
    echo "ID: " . $row['id'] . "<br>";
    echo "Email: " . $row['email'] . "<br>";
    echo "Password Hash: " . $row['password'] . "<br>";
}

echo "<hr>";
echo "<a href='/auth/login'>Klik disini untuk login</a>";
?>