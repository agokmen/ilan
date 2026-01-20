<?php
require_once __DIR__ . '/../includes/functions.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isLoggedIn()) {
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $title = cleanInput($_POST['title']);
    $price = (float)$_POST['price'];
    $description = cleanInput($_POST['description']);
    $image_path = null;

    // Handle Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $uploadResult = uploadImage($_FILES['image']);
        // Verify if uploadResult is a path (contains /) or error message
        if (strpos($uploadResult, '/') !== false) {
             $image_path = $uploadResult;
        } else {
            // Upload error - simplistic handling: die
            die("Resim yükleme hatası: " . $uploadResult);
        }
    }

    if (!empty($id)) {
        // Update
        $sql = "UPDATE listings SET title = ?, price = ?, description = ?";
        $params = [$title, $price, $description];
        
        if ($image_path) {
            $sql .= ", image_path = ?";
            $params[] = $image_path;
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $id;
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $msg = "İlan güncellendi.";
    } else {
        // Insert
        // If no image uploaded, image_path is null, verify DB allows null (yes defined in sql)
        $stmt = $pdo->prepare("INSERT INTO listings (title, price, description, image_path) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $price, $description, $image_path]);
        $msg = "İlan başarıyla eklendi.";
    }

    redirect('dashboard.php?msg=' . urlencode($msg));
}
?>
