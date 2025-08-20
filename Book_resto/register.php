<?php
include "koneksi.php";
$msg = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $q = $koneksi->prepare("INSERT INTO users (username, password, level) VALUES (?, ?, 'non')");
    $q->bind_param("ss", $username, $password);

    if ($q->execute()) {
        $msg = "Akun berhasil dibuat. <a href='index.php'>Login sekarang</a>";
    } else {
        $msg = "Gagal: " . $q->error;
    }
}
?>
<link rel="stylesheet" href="style.css">
<div class="container">
  <h2>Register Akun</h2>
  <?php if($msg) echo "<p style='color:#065f46;'>$msg</p>"; ?>
  <form method="post">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Register</button>
  </form>
  <div class="footer-hint">Sudah punya akun? <a href="index.php">Login</a></div>
</div>
