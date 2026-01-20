<?php
require_once __DIR__ . '/includes/header.php';

// Fetch listings
try {
    $stmt = $pdo->query("SELECT * FROM listings ORDER BY created_at DESC");
    $listings = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Veritabanı hatası: " . $e->getMessage());
}
?>

<section class="hero">
    <div class="container">
        <h1>Seçkin İlanlar, Özel Fırsatlar</h1>
        <p>Hayalinizdeki ürüne ulaşmanın en şık ve güvenilir yolu.</p>
    </div>
</section>

<main class="container">
    <div class="listings-grid">
        <?php if (count($listings) > 0): ?>
            <?php foreach ($listings as $listing): ?>
                <a href="view.php?id=<?php echo $listing['id']; ?>" class="listing-card">
                    <?php 
                        $imagePath = !empty($listing['image_path']) ? $listing['image_path'] : 'assets/images/placeholder.jpg';
                        // Fix for viewing - assume upload saves relative to root or we adjust here
                        // In uploadImage function, we saved 'uploads/filename.ext'. 
                        // If current page is root, that works.
                    ?>
                    <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="<?php echo htmlspecialchars($listing['title']); ?>" class="listing-image">
                    <div class="listing-content">
                        <h3 class="listing-title"><?php echo htmlspecialchars($listing['title']); ?></h3>
                        <div class="listing-price"><?php echo formatPrice($listing['price']); ?></div>
                        <div class="listing-date"><?php echo date('d.m.Y', strtotime($listing['created_at'])); ?></div>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Henüz ilan eklenmemiş.</p>
        <?php endif; ?>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
