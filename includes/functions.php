<?php
require_once __DIR__ . '/../config/db.php';

/**
 * Format price currency
 */
function formatPrice($price) {
    return number_format($price, 2) . ' ₺';
}

/**
 * Sanitize input
 */
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Redirect helper
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Handle Image Upload
 * Returns file path on success, false on failure or error message
 */
function uploadImage($file) {
    $target_dir = __DIR__ . "/../uploads/";
    
    // Create uploads directory if it doesn't exist
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $target_file = $target_dir . basename($file["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Check if image file is a actual image or fake image
    $check = getimagesize($file["tmp_name"]);
    if($check === false) {
        return "File is not an image.";
    }

    // Generate unique name
    $new_filename = uniqid() . '.' . $imageFileType;
    $target_path = $target_dir . $new_filename;
    $db_path = 'uploads/' . $new_filename; // Path to store in DB

    // Allow certain file formats
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
    && $imageFileType != "gif" && $imageFileType != "webp") {
        return "Sorry, only JPG, JPEG, PNG, GIF, & WEBP files are allowed.";
    }

    if (move_uploaded_file($file["tmp_name"], $target_path)) {
        return $db_path;
    } else {
        return "Sorry, there was an error uploading your file.";
    }
}
?>
