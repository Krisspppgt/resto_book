<?php
session_start();
include "koneksi.php";
if (!isset($_SESSION['user_id'])) { die("Anda harus login."); }
$user_id = $_SESSION['user_id'];

$stmt = $koneksi->prepare("
  SELECT b.waktu_booking, b.tipe_ruangan, pm.nama_paket, pm.harga,
         b.jumlah_orang,
         (b.total_bayar + b.cashback) AS total_asli,
         b.cashback, b.total_bayar, b.status
  FROM booking b
  JOIN paket_menu pm ON b.paket_id = pm.id
  WHERE b.user_id = ?
  ORDER BY b.id DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$rows = $stmt->get_result();

$sum = $koneksi->prepare("SELECT SUM(total_bayar) AS total FROM booking WHERE user_id=?");
$sum->bind_param("i", $user_id);
$sum->execute();
$total = ($sum->get_result()->fetch_assoc()['total']) ?? 0;
?>
<link rel="stylesheet" href="style.css">
<div class="container table-container">
  <h2>Laporan Booking Saya</h2>
  <table>
    <tr>
      <th>No</th>
      <th>Waktu</th>
      <th>Ruangan</th>
      <th>Paket</th>
      <th>Jml Orang</th>
      <th>Total Asli</th>
      <th>Cashback</th>
      <th>Total Bayar</th>
      <th>Status</th>
    </tr>
    <?php $no=1; while($r = $rows->fetch_assoc()): ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= htmlspecialchars($r['waktu_booking']) ?></td>
      <td><?= htmlspecialchars($r['tipe_ruangan']) ?></td>
      <td><?= htmlspecialchars($r['nama_paket']) ?></td>
      <td><?= (int)$r['jumlah_orang'] ?></td>
      <td>Rp<?= number_format($r['total_asli'],0,',','.') ?></td>
      <td>Rp<?= number_format($r['cashback'],0,',','.') ?></td>
      <td>Rp<?= number_format($r['total_bayar'],0,',','.') ?></td>
      <td><?= htmlspecialchars($r['status']) ?></td>
    </tr>
    <?php endwhile; ?>
  </table>

  <p style="margin-top:12px;"><b>Total Transaksi Saya:</b> Rp<?= number_format($total,0,',','.') ?></p>
  <p>
    Status: 
    <?php
      if ($total >= 5000000) echo '<span class="badge gold">GOLD</span>';
      elseif ($total >= 1000000) echo '<span class="badge reguler">REGULER</span>';
      else echo '<span class="badge non">NON</span>';
    ?>
  </p>

  <div class="nav" style="margin-top:10px;">
    <a href="dashboard.php">⬅ Kembali</a>
  </div>
</div>
