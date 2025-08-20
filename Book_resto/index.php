<?php
session_start();
include "koneksi.php";

$error = "";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $q = $koneksi->prepare("SELECT * FROM users WHERE username=? AND password=?");
    $q->bind_param("ss", $username, $password);
    $q->execute();
    $res = $q->get_result();

    if ($res->num_rows > 0) {
        $u = $res->fetch_assoc();
        $_SESSION['user_id']  = $u['id'];
        $_SESSION['username'] = $u['username'];
        $_SESSION['level']    = $u['level'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username / Password salah.";
    }
}
?>
<link rel="stylesheet" href="style.css">
<div class="container">
  <h2>Login Booking Resto</h2>
  <?php if($error) echo "<p style='color:#dc2626;'>$error</p>"; ?>
  <form method="post">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>
  <div class="footer-hint">Belum punya akun? <a href="register.php">Register</a></div>
</div>
