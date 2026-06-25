<?php
require_once __DIR__ . '/includes/session.php';
if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }
$user_id = (int)$_SESSION['user']['id'];

$check = mysqli_query($conn, "SELECT id FROM basket WHERE user_id = $user_id");
if (mysqli_num_rows($check) === 0) {
    mysqli_query($conn, "INSERT INTO basket (user_id, product_id, quantity) VALUES ($user_id, 1, 2)");
}

$res = mysqli_query($conn, "SELECT b.id AS basket_id, p.name, p.price, b.quantity
                             FROM basket b JOIN products p ON b.product_id = p.id
                             WHERE b.user_id = $user_id");
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Basket - VulnMart</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<h2>My Basket</h2>
<table border="1" cellpadding="6">
<tr><th>Basket ID</th><th>Item</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr>
<?php $total = 0; while ($r = mysqli_fetch_assoc($res)): $sub = $r['price'] * $r['quantity']; $total += $sub; ?>
<tr><td><?= $r['basket_id'] ?></td><td><?= $r['name'] ?></td><td><?= $r['price'] ?></td><td><?= $r['quantity'] ?></td><td><?= $sub ?></td></tr>
<?php endwhile; ?>
</table>
<p>Total: &#8369;<?= $total ?></p>

<p class="hint">💡 Open the console on this page and run:
<pre>fetch('api/basket-update.php', {
  method: 'POST',
  headers: {'Content-Type':'application/json'},
  body: JSON.stringify({basket_id: 1, quantity: -50})
}).then(r=>r.json()).then(console.log)</pre>
basket_id is NOT checked against your own user_id (IDOR), and quantity is NOT validated to be positive (business logic flaw / "negative price" style bug). Reload this page after.</p>
<a href="index.php">Back</a>
</body></html>
