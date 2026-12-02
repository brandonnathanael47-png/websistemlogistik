<?php
require_once '../config/database.php';

// Script untuk setup ulang admin
// Jalankan sekali via browser: http://localhost:8000/setup_admin.php

echo "<h3>Setup Admin SPK AHP-TOPSIS</h3>";

// Hash untuk password "admin123" (bcrypt)
$passwordHash = password_hash('admin123', PASSWORD_DEFAULT);
echo "<p>Hash password untuk 'admin123':<br><code>$passwordHash</code></p>";

// Update atau insert admin user
$stmt = Database::getInstance()->prepare("
    INSERT INTO users (username, password, role) 
    VALUES ('admin', ?, 'admin')
    ON DUPLICATE KEY UPDATE password = ?
");

$result = $stmt->execute([$passwordHash, $passwordHash]);

if ($result) {
    echo "<div style='color:green; padding:10px; background:#d4edda; border:1px solid #c3e6cb;'>";
    echo "<strong>✓ Admin berhasil di-setup!</strong><br>";
    echo "Username: <strong>admin</strong><br>";
    echo "Password: <strong>admin123</strong>";
    echo "</div>";
    
    // Test login
    $stmt = Database::getInstance()->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->execute(['admin']);
    $user = $stmt->fetch();
    
    if ($user && password_verify('admin123', $user['password'])) {
        echo "<p style='color:green;'>✓ Verifikasi password berhasil!</p>";
    } else {
        echo "<p style='color:red;'>✗ Verifikasi password gagal!</p>";
    }
} else {
    echo "<div style='color:red;'>Gagal setup admin</div>";
}
?>