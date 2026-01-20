<?php
require_once __DIR__ . '/includes/header.php';

if (!isset($_GET['id'])) {
    redirect('index.php');
}

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM listings WHERE id = ?");
$stmt->execute([$id]);
$listing = $stmt->fetch();

if (!$listing) {
    echo "<div class='container' style='margin-top: 50px;'><h2>İlan bulunamadı.</h2></div>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}
?>

<main class="container">
    <div class="listing-detail">
        <div class="detail-header">
            <div>
                <h1 style="margin-bottom: 8px;"><?php echo htmlspecialchars($listing['title']); ?></h1>
                <span style="color: var(--text-light);"><?php echo date('d.m.Y H:i', strtotime($listing['created_at'])); ?></span>
            </div>
            <div class="detail-price">
                <?php echo formatPrice($listing['price']); ?>
            </div>
        </div>

        <?php if (!empty($listing['image_path'])): ?>
            <img src="<?php echo htmlspecialchars($listing['image_path']); ?>" alt="<?php echo htmlspecialchars($listing['title']); ?>" class="detail-img">
        <?php endif; ?>

        <div class="detail-desc">
            <h3>Açıklama</h3>
            <p><?php echo nl2br(htmlspecialchars($listing['description'])); ?></p>
        </div>
        
        <div style="margin-top: 40px;">
            <a href="index.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> &nbsp; Listeye Geri Dön</a>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
