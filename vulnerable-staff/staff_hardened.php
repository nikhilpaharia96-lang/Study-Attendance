<?php
// ================================================================
// ✅ HARDENED VERSION — बिना rate-limiting/lockout के
// SQL Injection + आसान automated brute-force से बचाव
// ================================================================
session_start();
require_once "../config/db.php";

// ---- 1) बेसिक security headers ----
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("Referrer-Policy: no-referrer");

// ---- 2) CAPTCHA जनरेट करना (एक नया सवाल हर page-load पर) ----
if (empty($_SESSION["captcha_a"]) || $_SERVER["REQUEST_METHOD"] !== "POST") {
    $_SESSION["captcha_a"] = rand(1, 9);
    $_SESSION["captcha_b"] = rand(1, 9);
}
$captcha_a = $_SESSION["captcha_a"];
$captcha_b = $_SESSION["captcha_b"];

$error = "";
$success = false;

function log_attempt(string $line): void {
    // हर कोशिश एक फ़ाइल में लिख दी जाती है — कोई block नहीं, सिर्फ़ रिकॉर्ड
    $entry = date("Y-m-d H:i:s") . " | " . $_SERVER["REMOTE_ADDR"] . " | $line\n";
    file_put_contents(__DIR__ . "/login_attempts.log", $entry, FILE_APPEND);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // ---- 3) Honeypot: असली इंसान यह field कभी नहीं भरता ----
    // स्क्रीन पर यह field CSS से छुपी रहती है, सिर्फ़ bots उसे भर देते हैं
    if (!empty($_POST["website"] ?? "")) {
        log_attempt("BLOCKED (honeypot triggered)");
        $error = "Invalid User Id or Password"; // bot को पता भी नहीं चलने देना
        goto render; // (PHP में goto ठीक है इतने छोटे flow control के लिए)
    }

    // ---- 4) CAPTCHA जाँचना ----
    $given = (int)($_POST["captcha"] ?? -1);
    if ($given !== ($captcha_a + $captcha_b)) {
        log_attempt("FAILED (captcha wrong)");
        $error = "गलत CAPTCHA answer";
        $_SESSION["captcha_a"] = rand(1, 9); // हर गलती पर नया सवाल
        $_SESSION["captcha_b"] = rand(1, 9);
        goto render;
    }

    // ---- 5) इनपुट की लंबाई सीमित रखना (DoS/abuse से थोड़ा बचाव) ----
    $user_id = substr(trim($_POST["user_id"] ?? ""), 0, 50);
    $password = substr($_POST["password"] ?? "", 0, 100);

    // ---- 6) SQL Injection से बचाव: हमेशा prepared statement ----
    $stmt = $conn->prepare("SELECT id, password, full_name FROM staff WHERE user_id = ?");
    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    // ---- 7) password_verify हमेशा चलाना, चाहे user मिले या न मिले ----
    // (यह "timing attack" से बचाता है — गलत user_id और गलत password को
    //  बाहर से जवाब देने में बराबर समय लगे, ताकि कोई समय नाप कर अंदाज़ा न लगा सके)
    $dummy_hash = '$2y$10$C6UzMDM.H6dfI/f/IKcEeO/rJwKvG6I1iUT7v4Xf4a1x9k1Z1Z1Z1'; // असली hash नहीं, सिर्फ़ bcrypt format में
    $hash_to_check = $row["password"] ?? $dummy_hash;
    $password_ok = password_verify($password, $hash_to_check);

    if ($row && $password_ok) {
        $_SESSION["staff_id"] = $row["id"];
        $_SESSION["full_name"] = $row["full_name"];
        log_attempt("SUCCESS user_id=$user_id");
        $success = true;
    } else {
        log_attempt("FAILED user_id=$user_id");
        // ---- 8) Generic error — यह कभी मत बताना कि "user_id सही है, password गलत है" ----
        $error = "Invalid User Id or Password";
        $_SESSION["captcha_a"] = rand(1, 9);
        $_SESSION["captcha_b"] = rand(1, 9);
    }
}

render:
?>
<!DOCTYPE html>
<html lang="hi">
<head><meta charset="UTF-8"><title>Hardened Login Demo (no rate-limit)</title>
<style>
  body{font-family:Arial;background:#102030;color:#eee;padding:24px}
  .card{background:#16304a;padding:20px;border-radius:8px;max-width:420px}
  input{width:100%;padding:8px;margin:6px 0 12px;box-sizing:border-box}
  button{background:#1b6fa5;color:#fff;border:none;padding:10px 18px;border-radius:4px}
  .error{color:#ffd166}
  .ok{color:#8fdb8f}
  /* honeypot field को इंसान के लिए अदृश्य रखना, पर form में मौजूद रहना */
  .hp{position:absolute;left:-9999px;top:-9999px}
</style></head>
<body>
<div class="card">
  <h3>✅ Hardened Login (CAPTCHA + honeypot, बिना lockout)</h3>
  <?php if ($success): ?><p class="ok">✅ Login success, Welcome <?= htmlspecialchars($_SESSION["full_name"]) ?></p><?php endif; ?>
  <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

  <form method="post">
    <label>User Id</label>
    <input name="user_id" maxlength="50">
    <label>Password</label>
    <input type="password" name="password" maxlength="100">

    <!-- Honeypot: इंसान को नहीं दिखेगा -->
    <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off">

    <label>CAPTCHA: <?= $captcha_a ?> + <?= $captcha_b ?> = ?</label>
    <input name="captcha" type="number">

    <button type="submit">Login</button>
  </form>
  <p style="font-size:12px;color:#9ab">टेस्ट: teacher1 / demo123</p>
</div>
</body></html>
