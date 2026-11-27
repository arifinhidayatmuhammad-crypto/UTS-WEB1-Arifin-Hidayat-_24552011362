<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
$user_name = $_SESSION['nama'] ?? 'Sarah Smith';
$user_handle = $_SESSION['username'] ?? 'admin_klinik';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cliniva - Klinik Sehat Sentosa</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="brand">
      <div class="brand-icon"><i class="fa-solid fa-plus"></i></div>
      <span>Cliniva</span>
    </div>

    <div class="nav-label">Navigation</div>
    <ul class="nav-menu">
      <li><a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>"><i class="fa-solid fa-table-cells-large"></i> Dashboard</a></li>
      <li><a href="menu.php" class="<?= $current_page == 'menu.php' ? 'active' : '' ?>"><i class="fa-regular fa-calendar-check"></i> Appointments</a></li>
      <li><a href="detail.php" class="<?= $current_page == 'detail.php' ? 'active' : '' ?>"><i class="fa-solid fa-user-doctor"></i> Doctors</a></li>
      <li><a href="#"><i class="fa-solid fa-users"></i> Staff</a></li>
    </ul>

    <div class="nav-label" style="margin-top: 16px;">Settings</div>
    <ul class="nav-menu">
      <li><a href="#"><i class="fa-solid fa-hospital-user"></i> Patients</a></li>
      <li><a href="#"><i class="fa-regular fa-comment-dots"></i> Messages</a></li>
      <li><a href="logout.php" style="color: #ff8a8a;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
    </ul>
  </aside>

  <!-- Main Content -->
  <div class="main-wrapper">
    <header class="topbar">
      <div class="search-box">
        <i class="fa-solid fa-magnifying-glass" style="color:#7b847e;"></i>
        <input type="text" placeholder="Search....">
        <span class="shortcut-badge">⌘ + Space</span>
      </div>

      <div class="topbar-actions">
        <div class="theme-toggle">
          <span><i class="fa-regular fa-moon"></i></span>
          <span class="active"><i class="fa-regular fa-sun"></i></span>
        </div>
        <div class="icon-btn"><i class="fa-regular fa-bell"></i></div>
        <div class="user-profile">
          <img src="https://ui-avatars.com/api/?name=<?= urlencode($user_name) ?>&background=243817&color=fff" alt="Profile">
          <div class="user-info">
            <h4><?= htmlspecialchars($user_name) ?></h4>
            <p>@<?= htmlspecialchars($user_handle) ?></p>
          </div>
          <i class="fa-solid fa-chevron-down" style="font-size:11px; color:#7b847e; margin-left:4px;"></i>
        </div>
      </div>
    </header>