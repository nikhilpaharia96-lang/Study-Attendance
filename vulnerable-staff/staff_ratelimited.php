<?php
// ================================================================
// ✅ SECURE VERSION — brute-force से बचाव (rate limiting) के साथ
// असली staff.php की तरह ही, बस failed-attempt tracking जोड़ा गया है
// ================================================================
session_start();
require_once "../config/db.php";

$error = "";
$MAX_ATTEMPTS = 3;          // इतनी बार गलत कोशिश के बाद...
$LOCK_SECONDS = 30;         // ...इतने सेकंड के लिए block

if (!isset($_SESSION["fail_count"]))  $_SESSION["fail_count"] = 0;
if (!isset($_SESSION["lock_until"]))  $_SESSION["lock_until"] = 0;

$locked = time() < $_SESSION["lock_until"];

if ($_SERVER["REQUEST_METHOD"] === "POST" && !$locked) {
    $user_id = trim($_POST["user_id"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT id, password, full_name FROM staff WHERE user_id = ?");
    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if ($row && password_verify($password, $row["password"])) {
        $_SESSION["staff_id"] = $row["id"];
        $_SESSION["full_name"] = $row["full_name"];
        $_SESSION["fail_count"] = 0;
        $error = "✅ Login success";
    } else {
        $_SESSION["fail_count"]++;
        if ($_SESSION["fail_count"] >= $MAX_ATTEMPTS) {
            $_SESSION["lock_until"] = time() + $LOCK_SECONDS;
            $_SESSION["fail_count"] = 0;
            $error = "बहुत ज़्यादा गलत कोशिशें — $LOCK_SECONDS सेकंड के लिए login block है";
        } else {
            $left = $MAX_ATTEMPTS - $_SESSION["fail_count"];
            $error = "Invalid User Id or Password ($left कोशिशें बचीं)";
        }
    }
} elseif ($locked) {
    $error = "⏳ Login temporarily blocked — " . ($_SESSION["lock_until"] - time()) . " सेकंड बाद दोबारा कोशिश करें";
}
?>
<!DOCTYPE html>
<html lang="hi">
<head><meta charset="UTF-8"><title>Rate-Limited Login Demo</title>
<style>
  body{font-family:Arial;background:#102a1a;color:#eee;padding:24px}
  .card{background:#153a24;padding:20px;border-radius:8px;max-width:420px}
  input{width:100%;padding:8px;margin:6px 0 12px}
  button{background:#1b7a40;color:#fff;border:none;padding:10px 18px;border-radius:4px}
  .error{color:#ffd166}
</style></head>
<body>
<div class="card">
  <h3>✅ Secure Login (rate-limited)</h3>
  <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form method="post">
    <label>User Id</label><input name="user_id">
    <label>Password</label><input type="password" name="password">
    <button <?= $locked ? "disabled" : "" ?>>Login</button>
  </form>
  <p style="font-size:12px;color:#9c9">टेस्ट: <?= $MAX_ATTEMPTS ?> गलत कोशिशों के बाद <?= $LOCK_SECONDS ?> सेकंड के लिए block</p>
</div>
</body></html>
