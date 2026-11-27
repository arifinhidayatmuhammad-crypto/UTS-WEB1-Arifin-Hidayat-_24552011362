<?php
require_once '../config/database.php';
include 'includes/header.php';

// Ambil semua data layanan dari tabel services
$stmt = $pdo->query("SELECT * FROM services ORDER BY id DESC");
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="hero-banner" style="padding: 20px 24px;">
  <h1>Layanan & Janji Temu Klinik</h1>
  <p>Pilih layanan poliklinik yang tersedia untuk melihat detail jadwal dan dokter.</p>
</section>

<section class="card">
  <div class="card-header">
    <h3>Daftar Layanan Tersedia (<?= count($services) ?>)</h3>
  </div>

  <table class="table-responsive">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nama Layanan</th>
        <th>Kategori</th>
        <th>Dokter / Jadwal</th>
        <th>Tarif</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($services) > 0): ?>
        <?php foreach ($services as $row): ?>
          <tr>
            <td>#<?= htmlspecialchars($row['id']) ?></td>
            <td><strong><?= htmlspecialchars($row['name'] ?? $row['title'] ?? 'Layanan Klinik') ?></strong></td>
            <td><span class="badge-status"><?= htmlspecialchars($row['category'] ?? 'Umum') ?></span></td>
            <td><?= htmlspecialchars($row['doctor'] ?? $row['schedule'] ?? '-') ?></td>
            <td>Rp <?= number_format((float)($row['price'] ?? 0), 0, ',', '.') ?></td>
            <td>
              <a href="detail.php?id=<?= $row['id'] ?>" style="background:#9ef03c; color:#10170c; padding:6px 12px; border-radius:8px; font-size:12px; font-weight:700; text-decoration:none;">
                Lihat Detail
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="6" style="text-align:center; padding:20px; color:#7b847e;">Belum ada data layanan di database.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</section>

<?php include 'includes/footer.php'; ?>