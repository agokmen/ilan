<?php
require_once __DIR__ . '/../includes/functions.php';

// Check if already logged in
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (isLoggedIn()) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = cleanInput($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        redirect('dashboard.php');
    } else {
        $error = 'Geçersiz kullanıcı adı veya şifre.';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetici Girişi</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background-color: #f3f4f6;">

<div class="login-card">
    <h2 class="login-title">Yönetici Girişi</h2>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label class="form-label"><i class="fa-solid fa-user"></i> Kullanıcı Adı</label>
            <input type="text" name="username" class="form-control" required style="padding-left: 15px;">
        </div>
        <div class="form-group">
            <label class="form-label"><i class="fa-solid fa-key"></i> Şifre</label>
            <input type="password" name="password" class="form-control" required style="padding-left: 15px;">
        </div>
        <button type="submit" class="btn" style="width: 100%; justify-content: center;"><i class="fa-solid fa-right-to-bracket"></i> &nbsp; Giriş Yap</button>
    </form>
    <div style="text-align: center; margin-top: 20px;">
        <a href="../index.php" style="color: var(--primary-color); font-size: 0.9rem;">← Siteye Dön</a>
    </div>
</div>

</body>
</html>
