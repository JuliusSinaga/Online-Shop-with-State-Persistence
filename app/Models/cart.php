<?php
session_start();
$cart = $_SESSION['cart'] ?? [];
$total = array_sum(array_column($cart, 'price'));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Keranjang Belanja</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Keranjang Belanja</h1>

<?php if(empty($cart)): ?>
  <p>Keranjang kosong.</p>
  <a href="index.php">Kembali belanja</a>
<?php else: ?>
  <ul>
  <?php foreach($cart as $item): ?>
    <li><?= $item['name'] ?> - Rp<?= number_format($item['price'],0,',','.') ?></li>
  <?php endforeach; ?>
  </ul>
  <h3>Total: Rp<?= number_format($total,0,',','.') ?></h3>
  <a href="checkout.php"><button>Lanjutkan ke Checkout</button></a>
<?php endif; ?>
</body>
</html> 
