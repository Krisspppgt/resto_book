<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }
?>
<link rel="stylesheet" href="style.css">
<div class="container">
  <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['username']) ?> 👋</h2>
  <p>Level Anda:
    <span class="badge <?= $_SESSION['level'] ?>">
      <?= strtoupper($_SESSION['level']) ?>
    </span>
  </p>
  <div class="nav">
    <a href="booking_form.php">📅 Booking Resto</a>
    <a href="laporan.php">📄 Laporan Booking Saya</a>
    <a href="logout.php">🚪 Logout</a>
  </div>
  <div class="footer-hint">
    Aturan level: Reguler jika total transaksi ≥ Rp1.000.000, Gold jika ≥ Rp5.000.000.
  </div>
</div>
