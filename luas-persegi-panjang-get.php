<?php
$hasil = "";
if (isset($_GET['panjang']) && isset($_GET['lebar'])) {
    $p = $_GET['panjang'];
    $l = $_GET['lebar'];
    if ($p > 0 && $l > 0) {
        $hasil = "Luas Persegi Panjang = $p × $l = " . ($p * $l);
    } else {
        $hasil = "Input tidak valid!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Luas Persegi Panjang (GET)</title>
  <style>
    body {font-family: Arial, sans-serif; background: linear-gradient(135deg,#a1c4fd,#c2e9fb); display:flex; justify-content:center; align-items:center; height:100vh; margin:0;}
    .container {background:#fff; padding:30px; border-radius:15px; box-shadow:0 8px 16px rgba(0,0,0,0.2); width:400px; text-align:center;}
    h2 {margin-bottom:20px; color:#333;}
    form {display:flex; flex-direction:column; gap:12px;}
    input {padding:10px; border:1px solid #ccc; border-radius:8px;}
    button {background:#2980b9; color:white; border:none; padding:12px; border-radius:8px; cursor:pointer; transition:0.3s;}
    button:hover {background:#21618c;}
    .result {margin-top:20px; padding:12px; background:#f4f4f4; border-radius:8px; font-weight:bold;}
  </style>
</head>
<body>
<div class="container">
  <h2>Hitung Luas Persegi Panjang (GET)</h2>
  <form method="get">
    <input type="number" name="panjang" placeholder="Masukkan panjang" required>
    <input type="number" name="lebar" placeholder="Masukkan lebar" required>
    <button type="submit">Hitung</button>
  </form>
  <?php if ($hasil): ?><div class="result"><?= $hasil; ?></div><?php endif; ?>
</div>
</body>
</html>
