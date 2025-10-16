<?php
session_start();

$products = [
    ["id"=>1, "name"=>"Kaos Batak", "price"=>80000, "img"=> "D:\laragon\www\Online-Shop-with-State-Persistence\resources\img\logo del.jpg"],
    ["id"=>2, "name"=>"Ulos Tradisional", "price"=>150000, "img"=>"D:\laragon\www\Online-Shop-with-State-Persistence\resources\img\logo del.jpg"],
    ["id"=>3, "name"=>"Gantungan Kunci Toba", "price"=>25000, "img"=>"D:\laragon\www\Online-Shop-with-State-Persistence\resources\img\logo del.jpg"],
    ["id"=>4, "name"=>"Topi Samosir", "price"=>50000, "img"=>"D:\laragon\www\Online-Shop-with-State-Persistence\resources\img\logo del.jpg"]
];

$filter = $_GET['filter'] ?? 'default';

if ($filter == 'asc') {
    usort($products, fn($a,$b) => $a['price'] - $b['price']);
} elseif ($filter == 'desc') {
    usort($products, fn($a,$b) => $b['price'] - $a['price']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Online Shop</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>🛍️ Online Shop</h1>
  <a href="cart.php">Lihat Keranjang (<?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>)</a>
</header>

<section class="filter">
  <form method="get">
    <label>Urutkan Harga: </label>
    <select name="filter" onchange="this.form.submit()">
      <option value="default" <?= $filter=='default'?'selected':'' ?>>Default</option>
      <option value="asc" <?= $filter=='asc'?'selected':'' ?>>Murah → Mahal</option>
      <option value="desc" <?= $filter=='desc'?'selected':'' ?>>Mahal → Murah</option>
    </select>
  </form>
</section>

<div class="grid">
  <?php foreach($products as $p): ?>
    <div class="card">
      <img src="<?= $p['img'] ?>" alt="<?= $p['name'] ?>">
      <h3><?= $p['name'] ?></h3>
      <p>Rp<?= number_format($p['price'],0,',','.') ?></p>
      <form action="add_to_cart.php" method="post">
        <input type="hidden" name="id" value="<?= $p['id'] ?>">
        <input type="hidden" name="name" value="<?= $p['name'] ?>">
        <input type="hidden" name="price" value="<?= $p['price'] ?>">
        <button type="submit">Tambah ke Keranjang</button>
      </form>
    </div>
  <?php endforeach; ?>
</div>
</body>
</html>
