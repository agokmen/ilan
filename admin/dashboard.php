<?php
require_once __DIR__ . '/../includes/header.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

// Fetch all listings
$stmt = $pdo->query("SELECT * FROM listings ORDER BY created_at DESC");
$listings = $stmt->fetchAll();
?>

<div class="container" style="margin-top: 40px; margin-bottom: 60px;">
    <div class="admin-header">
        <h1>İlan Yönetimi</h1>
        <a href="edit.php" class="btn"><i class="fa-solid fa-plus"></i> &nbsp; Yeni İlan Ekle</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert" style="background-color: #d1fae5; color: #065f46; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <?php if (count($listings) > 0): ?>
        <div style="overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th style="width: 100px;">Görsel</th>
                        <th>Başlık</th>
                        <th>Fiyat</th>
                        <th>Tarih</th>
                        <th style="width: 200px; text-align: center;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($listings as $listing): ?>
                        <tr>
                            <td>#<?php echo $listing['id']; ?></td>
                            <td>
                                <?php if ($listing['image_path']): ?>
                                    <img src="/test3/<?php echo htmlspecialchars($listing['image_path']); ?>" alt="img" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                <?php else: ?>
                                    <span style="color: #9ca3af;">Yok</span>
                                <?php endif; ?>
                            </td>
                            <td style="font-weight: 500;"><?php echo htmlspecialchars($listing['title']); ?></td>
                            <td><?php echo formatPrice($listing['price']); ?></td>
                            <td><?php echo date('d.m.Y', strtotime($listing['created_at'])); ?></td>
                            <td style="text-align: center; white-space: nowrap;">
                                <a href="../view.php?id=<?php echo $listing['id']; ?>" target="_blank" class="btn-secondary" title="Görüntüle" style="padding: 8px 12px;"><i class="fa-solid fa-eye"></i></a>
                                <a href="edit.php?id=<?php echo $listing['id']; ?>" class="btn" title="Düzenle" style="padding: 8px 12px; background-color: var(--accent-color);"><i class="fa-solid fa-pen-to-square"></i></a>
                                <a href="delete_listing.php?id=<?php echo $listing['id']; ?>" class="btn btn-danger" title="Sil" style="padding: 8px 12px;" onclick="return confirm('Bu ilanı silmek istediğinize emin misiniz?');"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 40px; background: white; border-radius: 8px;">
            <p>Henüz hiç ilan eklenmemiş.</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
