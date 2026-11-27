<?php
session_start();

// Jika belum login, arahkan ke halaman login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once '../config/database.php';

// Ambil statistik dinamis dari database
$total_services = 0;
$total_users = 0;
$recent_services = [];

try {
    $total_services = (int) $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
    $total_users = (int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $stmt = $pdo->query("SELECT * FROM services ORDER BY id DESC LIMIT 5");
    $recent_services = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Fallback jika tabel belum terisi
    $recent_services = [];
}

include 'includes/header.php';
?>

<!-- Hero Banner dengan 4 Kartu Statistik -->
<section class="hero-banner">
  <h1>Dashboard</h1>
  <p>A modern dashboard for efficient hospital and clinic management.</p>

  <div class="stats-grid">
    <!-- Kartu 1: Total Pengguna / Pasien -->
    <div class="stat-card">
      <div class="stat-header"><i class="fa-solid fa-user-plus"></i> Total Users</div>
      <div class="stat-bottom">
        <div class="stat-number"><?= $total_users > 0 ? $total_users : 129 ?></div>
        <div class="sparkline">
          <span style="height: 12px; opacity:0.5;"></span>
          <span style="height: 18px; opacity:0.7;"></span>
          <span style="height: 14px;"></span>
          <span style="height: 26px;"></span>
          <span style="height: 22px;"></span>
          <span style="height: 30px;"></span>
        </div>
      </div>
    </div>

    <!-- Kartu 2: Total Layanan / Appointments -->
    <div class="stat-card">
      <div class="stat-header"><i class="fa-regular fa-calendar"></i> Services / Poli</div>
      <div class="stat-bottom">
        <div class="stat-number"><?= $total_services > 0 ? $total_services : 650 ?></div>
        <div class="sparkline">
          <span style="height: 14px; background:#60a5fa;"></span>
          <span style="height: 22px; background:#60a5fa;"></span>
          <span style="height: 18px; background:#60a5fa;"></span>
          <span style="height: 28px; background:#818cf8;"></span>
          <span style="height: 24px; background:#818cf8;"></span>
          <span style="height: 32px; background:#a78bfa;"></span>
        </div>
      </div>
    </div>

    <!-- Kartu 3: Earning -->
    <div class="stat-card">
      <div class="stat-header"><i class="fa-solid fa-sack-dollar"></i> Earning</div>
      <div class="stat-bottom">
        <div class="stat-number">201</div>
        <div class="sparkline">
          <span style="height: 16px; background:#38bdf8;"></span>
          <span style="height: 24px; background:#38bdf8;"></span>
          <span style="height: 18px; background:#38bdf8;"></span>
          <span style="height: 28px; background:#818cf8;"></span>
          <span style="height: 20px; background:#818cf8;"></span>
          <span style="height: 30px; background:#a78bfa;"></span>
        </div>
      </div>
    </div>

    <!-- Kartu 4: Operations -->
    <div class="stat-card">
      <div class="stat-header"><i class="fa-solid fa-heart-pulse"></i> Operations</div>
      <div class="stat-bottom">
        <div class="stat-number">54</div>
        <div class="sparkline">
          <span style="height: 12px; background:#fb923c;"></span>
          <span style="height: 20px; background:#fb923c;"></span>
          <span style="height: 15px; background:#f97316;"></span>
          <span style="height: 28px; background:#f97316;"></span>
          <span style="height: 22px; background:#ea580c;"></span>
          <span style="height: 30px; background:#ea580c;"></span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Grid 3 Kolom Tengah -->
<section class="dashboard-grid">
  <!-- Kolom 1: Patient Chart -->
  <div class="card">
    <div class="card-header">
      <h3>Patient Chart</h3>
    </div>
    <div class="chart-wrapper">
      <div class="donut-box">
        <canvas id="patientDonutChart"></canvas>
        <div class="donut-center">
          <strong>75</strong>
          <small>Total People</small>
        </div>
      </div>
      <ul class="chart-legend">
        <li><span><i class="dot" style="background:#f97316;"></i>Dengue</span><strong>22%</strong></li>
        <li><span><i class="dot" style="background:#84cc16;"></i>Malaria</span><strong>20%</strong></li>
        <li><span><i class="dot" style="background:#38bdf8;"></i>Typhoid</span><strong>15%</strong></li>
        <li><span><i class="dot" style="background:#7c3aed;"></i>Cold</span><strong>18%</strong></li>
      </ul>
    </div>
  </div>

  <!-- Kolom 2: Appointments -->
  <div class="card">
    <div class="card-header">
      <h3>Appointments</h3>
      <span>November 2026</span>
    </div>
    <div class="calendar-days">
      <div></div>
      <div>Mon<br><strong>23</strong></div>
      <div>Tue<br><strong>24</strong></div>
      <div>Wed<br><strong>25</strong></div>
      <div>Thu<br><strong>26</strong></div>
      <div>Fri<br><strong>27</strong></div>
      <div>Sat<br><strong>28</strong></div>
    </div>
    <div class="timeline-row">
      <span>09:00 AM</span>
      <div class="event-pill" style="margin-left: 24px;">
        <img src="https://ui-avatars.com/api/?name=Dr+Arifin&background=9ef03c&color=10170c" alt="">
        <span>Konsultasi Poli Umum</span>
      </div>
    </div>
    <div class="timeline-row">
      <span>10:00 AM</span>
    </div>
    <div class="timeline-row">
      <span>11:00 AM</span>
      <div class="event-pill" style="margin-left: 75px;">
        <img src="https://ui-avatars.com/api/?name=Dr+Siti&background=9ef03c&color=10170c" alt="">
        <span>Pemeriksaan Poli Gigi</span>
      </div>
    </div>
  </div>

  <!-- Kolom 3: AI Smart Insights -->
  <div class="card">
    <div class="card-header">
      <h3>AI Smart insights</h3>
    </div>
    <div class="insight-list">
      <div class="insight-item">
        <div class="insight-icon"><i class="fa-solid fa-bolt"></i></div>
        <div><strong>AI Insight:</strong> Aktivitas klinik hari ini terpantau tinggi dengan total <?= $total_services ?> layanan aktif tersedia.</div>
      </div>
      <div class="insight-item">
        <div class="insight-icon"><i class="fa-solid fa-bolt"></i></div>
        <div>Pastikan jadwal dokter pada Poli Umum dan Poli Gigi diperbarui sebelum jam operasional dimulai.</div>
      </div>
      <div class="insight-item">
        <div class="insight-icon"><i class="fa-solid fa-bolt"></i></div>
        <div>Gunakan menu <strong>Appointments</strong> di sidebar untuk melihat daftar layanan lengkap dan detail biaya.</div>
      </div>
    </div>
  </div>
</section>

<!-- Bagian Bawah: Operations (Data Dinamis dari Tabel services) -->
<section class="card">
  <div class="card-header">
    <h3>Operations</h3>
    <a href="menu.php" style="font-size:12px; color:#5a9a18; font-weight:700; text-decoration:none;">View All &rarr;</a>
  </div>
  <table class="table-responsive">
    <thead>
      <tr>
        <th>Layanan / Poli</th>
        <th>Kategori</th>
        <th>Dokter / Jadwal</th>
        <th>Tarif</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($recent_services) > 0): ?>
        <?php foreach ($recent_services as $srv): ?>
          <tr>
            <td>
              <a href="detail.php?id=<?= $srv['id'] ?>" style="color:#161c18; font-weight:700; text-decoration:none;">
                <?= htmlspecialchars($srv['name'] ?? $srv['title'] ?? 'Layanan Klinik') ?>
              </a>
            </td>
            <td><?= htmlspecialchars($srv['category'] ?? 'Umum') ?></td>
            <td><?= htmlspecialchars($srv['doctor'] ?? $srv['schedule'] ?? '-') ?></td>
            <td>Rp <?= number_format((float)($srv['price'] ?? 0), 0, ',', '.') ?></td>
            <td><span class="badge-status">Aktif</span></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="5" style="text-align:center; padding:18px; color:#7b847e;">
            Belum ada data layanan. Silakan impor file <code>database/klinik_sehat_sentosa.sql</code> di phpMyAdmin.
          </td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</section>

<?php
include 'includes/footer.php';
?>