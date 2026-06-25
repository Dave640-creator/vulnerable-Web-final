<?php
require_once __DIR__ . '/includes/session.php';
$product_id = (int)($_GET['product_id'] ?? 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $author = $_POST['author'] ?? 'Anonymous';
    $comment = $_POST['comment'] ?? '';
    // VULNERABLE: no escaping on insert (also injectable) AND no escaping on output (stored XSS)
    $sql = "INSERT INTO comments (product_id, author, comment) VALUES ($product_id, '$author', '$comment')";
    mysqli_query($conn, $sql);
}

$res = mysqli_query($conn, "SELECT author, comment, created_at FROM comments WHERE product_id = $product_id ORDER BY id DESC");
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Comments - VulnMart</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<h2>Product Comments</h2>
<form method="POST">
  Name: <input name="author"><br>
  Comment: <textarea name="comment"></textarea><br>
  <button type="submit">Post</button>
</form>
<div class="comments">
<?php while ($row = mysqli_fetch_assoc($res)): ?>
  <!-- VULNERABLE: stored XSS - comment is rendered raw, every visitor's browser executes it -->
  <p><b><?= $row['author'] ?>:</b> <?= $row['comment'] ?> <small><?= $row['created_at'] ?></small></p>
<?php endwhile; ?>
</div>
<p class="hint">💡 Post a comment with <code>&lt;img src=x onerror=alert('stored-xss')&gt;</code> — it fires for every visitor who views this page, not just you.</p>
<a href="index.php">Back</a>
</body></html>
