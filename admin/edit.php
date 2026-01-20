<?php
require_once __DIR__ . '/../includes/header.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$listing = [
    'id' => '',
    'title' => '',
    'description' => '',
    'price' => '',
    'image_path' => ''
];

$isEdit = false;
$titleText = "Yeni İlan Ekle";

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM listings WHERE id = ?");
    $stmt->execute([$id]);
    $fetched = $stmt->fetch();
    if ($fetched) {
        $listing = $fetched;
        $isEdit = true;
        $titleText = "İlanı Düzenle";
    }
}
?>

<div class="container" style="margin-top: 40px; margin-bottom: 60px; max-width: 800px;">
    <div class="admin-header">
        <h1><?php echo $titleText; ?></h1>
        <a href="dashboard.php" class="btn-secondary"><i class="fa-solid fa-arrow-left"></i> Geri Dön</a>
    </div>

    <div style="background: white; padding: 40px; border-radius: var(--radius); box-shadow: var(--shadow-soft);">
        <form action="save_listing.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $listing['id']; ?>">
            
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
                <div class="form-group">
                    <label class="form-label"><i class="fa-solid fa-heading"></i> Başlık</label>
                    <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($listing['title']); ?>" placeholder="Örn: iPhone 14 Pro Max" required>
                </div>

                <div class="form-group">
                    <label class="form-label"><i class="fa-solid fa-tag"></i> Fiyat (TL)</label>
                    <input type="number" step="0.01" name="price" class="form-control" value="<?php echo htmlspecialchars($listing['price']); ?>" placeholder="0.00" required>
                </div>
            </div>

            <div class="form-group" style="background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px dashed #cbd5e1;">
                <label class="form-label" style="margin-bottom: 12px;"><i class="fa-solid fa-image"></i> Görsel</label>
                
                <div style="display: flex; align-items: center; gap: 20px;">
                    <?php if ($listing['image_path']): ?>
                        <div style="position: relative;">
                            <img src="/test3/<?php echo htmlspecialchars($listing['image_path']); ?>" alt="Mevcut Görsel" style="height: 100px; width: 100px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0;">
                            <span style="position: absolute; bottom: -20px; left: 0; width: 100%; text-align: center; font-size: 0.75rem; color: #64748b;">Mevcut</span>
                        </div>
                    <?php endif; ?>
                    
                    <div style="flex-grow: 1;">
                        <input type="file" name="image" class="form-control" accept="image/*" style="background: white;">
                        <p style="font-size: 0.85rem; color: #94a3b8; margin-top: 8px;"><i class="fa-solid fa-circle-info"></i> JPG, PNG veya WEBP formatında görsel yükleyebilirsiniz.</p>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label"><i class="fa-solid fa-align-left"></i> Açıklama</label>
                <textarea name="description" class="form-control" rows="8" placeholder="İlanın tüm detaylarını, özelliklerini ve durumunu buraya yazın..." style="resize: vertical;"><?php echo htmlspecialchars($listing['description']); ?></textarea>
            </div>

            <div style="margin-top: 32px; display: flex; gap: 16px;">
                <button type="submit" class="btn" style="flex: 2; justify-content: center; font-size: 1.1rem; padding: 16px;">
                    <?php echo $isEdit ? '<i class="fa-solid fa-check"></i> &nbsp; Değişiklikleri Kaydet' : '<i class="fa-solid fa-paper-plane"></i> &nbsp; İlanı Yayınla'; ?>
                </button>
                <a href="dashboard.php" class="btn btn-danger" style="flex: 1; justify-content: center; background-color: #ef4444; color: white;"><i class="fa-solid fa-xmark"></i> &nbsp; İptal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
