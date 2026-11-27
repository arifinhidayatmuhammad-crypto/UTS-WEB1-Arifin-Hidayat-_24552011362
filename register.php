<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

$error = '';
$success = '';
$db_ready = false;

if (file_exists('../config/database.php')) {
    try {
        require_once '../config/database.php';
        if (isset($pdo) && $pdo instanceof PDO) {
            $db_ready = true;
        }
    } catch (Throwable $e) {
        $error = 'Koneksi database bermasalah: ' . $e->getMessage();
    }
} else {
    $error = 'File config/database.php tidak ditemukan.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db_ready) {
    $name = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($name !== '' && $username !== '' && $password !== '') {
        try {
            $cek = $pdo->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
            $cek->execute([$username]);

            if ($cek->fetch()) {
                $error = 'Username sudah terdaftar, silakan pilih username lain.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, username, email, password) VALUES (?, ?, ?, ?)");
                if ($stmt->execute([$name, $username, $email, $hash])) {
                    $success = 'Registrasi berhasil! Silakan masuk menggunakan akun baru Anda.';
                } else {
                    $error = 'Gagal menyimpan data pengguna.';
                }
            }
        } catch (Throwable $e) {
            $error = 'Error database: ' . $e->getMessage();
        }
    } else {
        $error = 'Harap lengkapi Nama Lengkap, Username, dan Password.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrasi - Cliniva Klinik Sehat Sentosa</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    html, body {
      width: 100%;
      min-height: 100vh;
      background: #141d0f;
      background-image: radial-gradient(circle at top right, #2e4a1c 0%, #141d0f 60%, #0b1008 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .auth-container {
      background: #ffffff;
      color: #161c18;
      width: 100%;
      max-width: 430px;
      border-radius: 22px;
      padding: 34px 30px;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.55);
      position: relative;
      z-index: 10;
    }

    .auth-brand {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 20px;
    }

    .brand-icon {
      width: 34px;
      height: 34px;
      background: #9ef03c;
      color: #10170c;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      font-size: 16px;
    }

    .auth-brand span {
      font-size: 20px;
      font-weight: 800;
      color: #161c18;
    }

    .auth-badge {
      display: inline-block;
      background: #eff8e3;
      color: #4b830d;
      font-size: 11px;
      font-weight: 700;
      padding: 5px 10px;
      border-radius: 20px;
      margin-bottom: 10px;
    }

    .auth-container h2 {
      font-size: 24px;
      font-weight: 700;
      margin-bottom: 6px;
    }

    .auth-subtitle {
      font-size: 13px;
      color: #6b7280;
      margin-bottom: 22px;
    }

    .form-group {
      margin-bottom: 14px;
    }

    .form-group label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      margin-bottom: 6px;
    }

    .input-wrapper {
      position: relative;
      display: flex;
      align-items: center;
    }

    .input-wrapper i {
      position: absolute;
      left: 14px;
      color: #7b847e;
      font-size: 14px;
    }

    .input-wrapper input {
      width: 100%;
      padding: 11px 14px 11px 40px;
      border: 1.5px solid #d1d5db;
      border-radius: 12px;
      font-size: 14px;
      outline: none;
      background: #f9fafb;
      color: #111827;
    }

    .input-wrapper input:focus {
      border-color: #6cb81b;
      background: #ffffff;
    }

    .btn-cliniva {
      width: 100%;
      background: #9ef03c;
      color: #10170c;
      border: none;
      padding: 13px;
      border-radius: 12px;
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
      margin-top: 8px;
    }

    .btn-cliniva:hover {
      background: #8be028;
    }

    .auth-alert {
      background: #fee2e2;
      color: #b91c1c;
      padding: 10px 14px;
      border-radius: 10px;
      font-size: 13px;
      margin-bottom: 16px;
      border: 1px solid #fecaca;
    }

    .auth-success {
      background: #dcfce7;
      color: #15803d;
      padding: 10px 14px;
      border-radius: 10px;
      font-size: 13px;
      margin-bottom: 16px;
      border: 1px solid #bbf7d0;
    }

    .auth-footer {
      text-align: center;
      margin-top: 16px;
      font-size: 13px;
      color: #6b7280;
    }

    .auth-footer a {
      color: #4b830d;
      font-weight: 700;
      text-decoration: none;
    }
  </style>
</head>
<body>

  <div class="auth-container">
    <div class="auth-brand">
      <div class="brand-icon"><i class="fa-solid fa-plus"></i></div>
      <span>Cliniva</span>
    </div>

    <span class="auth-badge">PENDAFTARAN AKUN</span>
    <h2>Buat akun baru</h2>
    <p class="auth-subtitle">Daftarkan akun untuk mengakses dashboard Klinik Sehat Sentosa.</p>

    <?php if ($error): ?>
      <div class="auth-alert"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="auth-success">
        <i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success) ?>
        <div style="margin-top:6px;"><a href="login.php" style="color:#15803d; font-weight:700;">Klik di sini untuk Login &rarr;</a></div>
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="form-group">
        <label for="name">Nama Lengkap</label>
        <div class="input-wrapper">
          <i class="fa-regular fa-id-card"></i>
          <input type="text" id="name" name="name" placeholder="Contoh: Dr. Arifin Hidayat" required>
        </div>
      </div>

      <div class="form-group">
        <label for="username">Username</label>
        <div class="input-wrapper">
          <i class="fa-regular fa-user"></i>
          <input type="text" id="username" name="username" placeholder="Masukkan username" required>
        </div>
      </div>

      <div class="form-group">
        <label for="email">Email (Opsional)</label>
        <div class="input-wrapper">
          <i class="fa-regular fa-envelope"></i>
          <input type="email" id="email" name="email" placeholder="nama@klinik.com">
        </div>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <div class="input-wrapper">
          <i class="fa-solid fa-lock"></i>
          <input type="password" id="password" name="password" placeholder="Buat password" required>
        </div>
      </div>

      <button type="submit" class="btn-cliniva">Daftar Sekarang</button>
    </form>

    <div class="auth-footer">
      Sudah punya akun? <a href="login.php">Masuk di sini</a>
    </div>
  </div>

</body>
</html>