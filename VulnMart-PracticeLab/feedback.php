<?php
require_once __DIR__ . '/includes/session.php';
$a = rand(1, 9);
$b = rand(1, 9);
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // VULNERABLE: the "correct" captcha answer is trusted from a hidden
    // field that was sent back to the client - it never lives server-side
    // (e.g. in session), so it can just be read and replayed.
    if (($_POST['captcha_answer'] ?? '') === ($_POST['expected_answer'] ?? '')) {
        $message = mysqli_real_escape_string($conn, $_POST['message'] ?? '');
        $answer = mysqli_real_escape_string($conn, $_POST['captcha_answer'] ?? '');
        mysqli_query($conn, "INSERT INTO feedback (message, captcha_answer) VALUES ('$message', '$answer')");
        $msg = "Feedback submitted!";
    } else {
        $msg = "Wrong captcha answer.";
    }
}
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Feedback - VulnMart</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<h2>Customer Feedback</h2>
<?php if ($msg): ?><p><?= $msg ?></p><?php endif; ?>
<form method="POST" id="fbForm">
  Message: <textarea name="message"></textarea><br>
  What is <?= $a ?> + <?= $b ?>? <input name="captcha_answer"><br>
  <input type="hidden" name="expected_answer" value="<?= $a + $b ?>">
  <button type="submit">Submit</button>
</form>
<p class="hint">💡 Open F12 → Network, intercept the POST, and notice the answer sits right in <code>expected_answer</code>. Script 10+ replays within 20 seconds using fetch() in the console to simulate the captcha-bypass challenge.</p>
<a href="index.php">Back</a>
</body></html>
