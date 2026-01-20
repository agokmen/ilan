<?php
require_once __DIR__ . '/../includes/functions.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isLoggedIn()) {
    redirect('login.php');
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Optional: Delete image file from server
    $stmt = $pdo->prepare("SELECT image_path FROM listings WHERE id = ?");
    $stmt->execute([$id]);
    $listing = $stmt->fetch();
    
    if ($listing && $listing['image_path']) {
        $file = __DIR__ . '/../' . $listing['image_path'];
        if (file_exists($file)) {
            unlink($file);
        }
    }

    $stmt = $pdo->prepare("DELETE FROM listings WHERE id = ?");
    $stmt->execute([$id]);
    
    redirect('dashboard.php?msg=' . urlencode('İlan silindi.'));
} else {
    redirect('dashboard.php');
}
?>
