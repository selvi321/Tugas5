<?php
$hasil = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $r = $_POST['jari'];
    if ($r > 0) {
        $hasil = "Luas Lingkaran dengan jari-jari $r = " . round(pi() * $r * $r, 2);
    } else {
        $hasil = "Input tidak valid!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Luas Lingkaran (POST)</title>
  <style>
    body {font-family: Arial, sans-serif; background: linear-gradient(135deg,#f6d365,#fda085); display:flex; justify-content:center; align-items:center; height:100vh; margin:0;}
    .container {background:#fff; padding:30px; border-radius:15px; box-shadow:0 8px 16px rgba(0,0,0,0.2); width:400px; text-align:center;}
    h2 {margin-bottom:20px; color:#333;}
    form {display:flex; flex-direction:column; gap:12px;}
    input {padding:10px; border:1px solid #ccc; border-radius:8px;}
    button {background:#e67e22; color:white; border:none; padding:12px; border-radius:8px; cursor:pointer; transition:0.3s;}
    button:hover {background:#d35400;}
    .result {margin-top:20px; padding:12px; background:#f4f4f4; border-radius:8px; font-weight:bold;}
  </style>
</head>
<body>
<div class="container">
  <h2>Hitung Luas Lingkaran (POST)</h2>
  <form method="post">
    <input type="number" name="jari" placeholder="Masukkan jari-jari" required>
    <button type="submit">Hitung</button>
  </form>
  <?php if ($hasil): ?><div class="result"><?= $hasil; ?></div><?php endif; ?>
</div>
</body>
</html>
