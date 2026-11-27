<?php
require_once '../config/database.php';
include 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ? LIMIT 1");
    $stmt->execute([$id]);
    $service = $stmt->fetch(PDO::FETCH_ASSOC);
} else {
    // Jika dibuka langsung dari sidebar tanpa ?id=, tampilkan layanan pertama
    $stmt = $pdo->query("SELECT * FROM services ORDER BY id ASC LIMIT 1");
    $service = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<section class="hero-banner" style="padding: 20px 24px;">
  <h1>Detail Layanan & Dokter</h1>
  <p>Informasi lengkap mengenai poliklinik, dokter penanggung jawab, dan biaya pemeriksaan.</p>
</section>

<?php if ($service): ?>
  <section class="card" style="max-width: 720px;">
    <div class="card-header">
      <h3><?= htmlspecialchars($service['name'] ?? $service['title'] ?? 'Detail Layanan') ?></h3>
      <span class="badge-status"><?= htmlspecialchars($service['category'] ?? 'Poli Klinik') ?></span>
    </div>

    <div style="display:flex; flex-direction:column; gap:14px; font-size:14px; color:#36403a; margin-bottom:22px;">
      <div><strong>Dokter Penanggung Jawab:</strong> <?= htmlspecialchars($service['doctor'] ?? '-') ?></div>
      <div><strong>Jadwal Praktik:</strong> <?= htmlspecialchars($service['schedule'] ?? '-') ?></div>
      <div><strong>Biaya / Tarif:</strong> Rp <?= number_format((float)($service['price'] ?? 0), 0, ',', '.') ?></div>
      <div>
        <strong>Deskripsi Layanan:</strong>
        <p style="margin-top:6px; line-height:1.6; color:#5a655e;">
          <?= nl2br(htmlspecialchars($service['description'] ?? 'Tidak ada deskripsi tambahan.')) ?>
        </p>
      </div>
    </div>

    <a href="menu.php" style="display:inline-block; background:#172112; color:#ffffff; padding:10px 18px; border-radius:10px; font-size:13px; font-weight:600; text-decoration:none;">
      &larr; Kembali ke Daftar Layanan
    </a>
  </section>
<?php else: ?>
  <section class="card">
    <p style="color:#7b847e;">Data layanan tidak ditemukan.</p>
    <a href="menu.php" style="display:inline-block; margin-top:12px; color:#4b830d; font-weight:700;">Kembali ke Daftar Layanan</a>
  </section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>