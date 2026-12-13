<?php
require_once __DIR__ . '/config/koneksi.php';
require_login();

$stmt = $pdo->prepare("
    SELECT * FROM riwayat_analisis
    WHERE user_id = :uid
    ORDER BY vektor_s DESC, created_at DESC
");
$stmt->execute([':uid' => $_SESSION['user_id']]);
$riwayat = $stmt->fetchAll();

$page_title = "Riwayat Analisis Saya — Lokakarya Kuliner Kampus";
require_once __DIR__ . '/includes/layout_header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Riwayat Analisis Lokasi Saya</h3>
        <p class="small mb-0" style="color: var(--text-muted);">
            Diurutkan berdasarkan skor tertinggi untuk memudahkan Anda membandingkan kandidat lokasi terbaik
        </p>
    </div>
    <a href="index.php" class="btn btn-terracotta btn-sm px-3">
        <i class="bi bi-plus-lg me-1"></i> Evaluasi Lokasi Baru
    </a>
</div>

<div class="card-editorial p-3 p-md-4">
    <?php if (empty($riwayat)): ?>
        <div class="text-center py-5">
            <p class="mb-3" style="color: var(--text-muted);">Belum ada riwayat evaluasi lokasi yang tersimpan di akun Anda.</p>
            <a href="index.php" class="btn btn-terracotta btn-sm">Mulai Seleksi Lokasi Pertama</a>
        </div>
    <?php else: ?>
        <p class="small mb-0" style="color: var(--text-muted);">
            Terdapat <?= count($riwayat) ?> riwayat evaluasi tersimpan.
        </p>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/layout_footer.php'; ?>