<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user_id'])) { die("Anda harus login."); }
$user_id = $_SESSION['user_id'];
$notif = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $waktu_booking = str_replace('T',' ', $_POST['waktu_booking']); // HTML datetime-local → MySQL DATETIME
    $tipe_ruangan  = $_POST['tipe_ruangan']; // Biasa/VIP/Outdoor
    $paket_id      = (int) $_POST['paket_id'];
    $jumlah_orang  = (int) $_POST['jumlah_orang'];

    // Ambil paket
    $q = $koneksi->prepare("SELECT nama_paket, harga FROM paket_menu WHERE id=?");
    $q->bind_param("i", $paket_id);
    $q->execute();
    $paket = $q->get_result()->fetch_assoc();
    $nama_paket  = $paket['nama_paket'];
    $harga_paket = (int)$paket['harga'];

    // Surcharge ruangan
    $surcharge = 0;
    if ($tipe_ruangan === 'VIP')     $surcharge = 100000;
    if ($tipe_ruangan === 'Outdoor') $surcharge = 50000;

    // Hitung
    $total_asli = ($harga_paket * $jumlah_orang) + $surcharge;

    $cashback = 0;
    if ($_SESSION['level'] == "reguler") $cashback = $total_asli * 0.02;
    if ($_SESSION['level'] == "gold")    $cashback = $total_asli * 0.05;

    $total_bayar = $total_asli - $cashback;

    // Simpan
    $ins = $koneksi->prepare("INSERT INTO booking
        (user_id, waktu_booking, tipe_ruangan, paket_id, jumlah_orang, total_bayar, cashback, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, 'Booked')");
    // i s s i i d d
    $ins->bind_param("issiidd", $user_id, $waktu_booking, $tipe_ruangan, $paket_id, $jumlah_orang, $total_bayar, $cashback);

    if ($ins->execute()) {
        // Cek total transaksi user → update level
        $sum = $koneksi->prepare("SELECT SUM(total_bayar) AS total FROM booking WHERE user_id=?");
        $sum->bind_param("i", $user_id);
        $sum->execute();
        $total = ($sum->get_result()->fetch_assoc()['total']) ?? 0;

        if ($total >= 5000000) {
            $koneksi->query("UPDATE users SET level='gold' WHERE id=$user_id");
            $_SESSION['level'] = 'gold';
        } elseif ($total >= 1000000) {
            $koneksi->query("UPDATE users SET level='reguler' WHERE id=$user_id");
            $_SESSION['level'] = 'reguler';
        }

        $notif = "✅ Booking berhasil!<br>
                  Waktu: <b>".htmlspecialchars($waktu_booking)."</b><br>
                  Ruangan: <b>".htmlspecialchars($tipe_ruangan)."</b>, Paket: <b>".htmlspecialchars($nama_paket)."</b><br>
                  Orang: <b>{$jumlah_orang}</b> | Total sebelum diskon: <b>Rp".number_format($total_asli,0,',','.')."</b><br>
                  Cashback: <b>Rp".number_format($cashback,0,',','.')."</b><br>
                  <span style='color:#2563eb'>Total bayar: <b>Rp".number_format($total_bayar,0,',','.')."</b></span>";
    } else {
        $notif = "❌ Error: " . $ins->error;
    }
}
?>
<link rel="stylesheet" href="style.css">
<div class="container">
  <h2>Form Booking Resto</h2>
  <form method="post">
    <label>Waktu Booking</label>
    <input type="datetime-local" name="waktu_booking" required>

    <label>Tipe Ruangan</label>
    <select name="tipe_ruangan" required>
      <option value="Biasa">Biasa (+Rp0)</option>
      <option value="VIP">VIP (+Rp100.000)</option>
      <option value="Outdoor">Outdoor (+Rp50.000)</option>
    </select>

    <label>Paket Menu</label>
    <select name="paket_id" required>
      <?php
      $rows = $koneksi->query("SELECT * FROM paket_menu");
      while($r = $rows->fetch_assoc()){
        echo "<option value='{$r['id']}'>".$r['nama_paket']." - Rp".number_format($r['harga'],0,',','.')."/orang</option>";
      }
      ?>
    </select>

    <label>Jumlah Orang</label>
    <input type="number" name="jumlah_orang" min="1" required>

    <button type="submit">Booking</button>
  </form>
  <div class="nav" style="margin-top:14px;">
    <a href="dashboard.php">⬅ Kembali</a>
    <a href="laporan.php">📄 Laporan Saya</a>
  </div>
</div>

<?php if($notif): ?>
<div class="notif"><?= $notif ?></div>
<?php endif; ?>
