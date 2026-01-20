<?php
require_once __DIR__ . '/../config/db.php';

$username = 'admin';
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    // Check if user exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    
    if ($stmt->fetch()) {
        // Update existing
        $sql = "UPDATE users SET password_hash = ? WHERE username = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$hash, $username]);
        echo "Şifre başarıyla güncellendi!<br>";
        echo "Kullanıcı: <b>$username</b><br>";
        echo "Yeni Şifre: <b>$password</b><br>";
    } else {
        // Create if not exists
        $sql = "INSERT INTO users (username, password_hash) VALUES (?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username, $hash]);
        echo "Kullanıcı oluşturuldu ve şifre atandı!<br>";
        echo "Kullanıcı: <b>$username</b><br>";
        echo "Yeni Şifre: <b>$password</b><br>";
    }
    
    echo "<br><a href='login.php'>Giriş Sayfasına Dön</a>";
    
} catch (PDOException $e) {
    echo "Hata: " . $e->getMessage();
}
?>
