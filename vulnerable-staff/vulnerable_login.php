<?php
// ================================================================
// ⚠️ जानबूझकर कमज़ोर (VULNERABLE) VERSION — सिर्फ़ सीखने के लिए ⚠️
// इसे कभी भी किसी असली/लाइव/इंटरनेट पर पब्लिक सर्वर पर न डालें।
// सिर्फ़ localhost पर, अपने ही कंप्यूटर पर चलाएँ।
// यह दिखाता है कि prepared statements (bind_param) के बिना क्या होता है।
// ================================================================
session_start();
require_once "../config/db.php";

$error = "";
$debug_query = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = $_POST["user_id"] ?? "";
    $password = $_POST["password"] ?? "";

    // ❌ गलत तरीका: यूज़र का इनपुट सीधे query में जोड़ दिया — यही SQL Injection की जड़ है
    $query = "SELECT id, full_name FROM staff WHERE user_id = '$user_id' AND password_plain = '$password'";
    $debug_query = $query; // सिर्फ़ सीखने के लिए क्वेरी दिखा रहे हैं, असली साइट पर कभी न करें

    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION["staff_id"] = $row["id"];
        $_SESSION["full_name"] = $row["full_name"];
        $error = "✅ LOGIN SUCCESS — bina sahi password ke bhi andar aa gaye!";
    } else {
        $error = "Invalid User Id or Password";
    }
}
?>
<!DOCTYPE html>
<html lang="hi">
<head>
<meta charset="UTF-8">
<title>VULNERABLE Demo — SQL Injection Test</title>
<style>
  body { font-family: Arial, sans-serif; background: #2b1414; color:#eee; margin:0; padding:24px; }
  .warn { background:#7a1f1f; padding:12px 16px; border-radius:6px; margin-bottom:20px; }
  .card { background: #3a1f1f; border-radius: 8px; padding: 20px; max-width: 520px; }
  input { width: 100%; padding: 8px; margin: 6px 0 12px; box-sizing: border-box; }
  button { background: #c0392b; color: #fff; border: none; padding: 10px 18px; border-radius: 4px; cursor: pointer; }
  .query { background:#000; color:#8f8; padding:10px; font-family: monospace; font-size:13px; margin-top:16px; word-break: break-all; }
  .error { color: #ffd166; }
</style>
</head>
<body>
  <div class="warn">⚠️ यह जानबूझकर कमज़ोर कोड है, सिर्फ़ सीखने के लिए — localhost से बाहर कभी इस्तेमाल न करें</div>

  <div class="card">
    <h3>Vulnerable Login (कोई prepared statement नहीं)</h3>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="post">
      <label>User Id</label>
      <input type="text" name="user_id" placeholder="try: ' OR '1'='1' -- ">
      <label>Password</label>
      <input type="text" name="password" placeholder="kuch bhi">
      <button type="submit">Login</button>
    </form>

    <?php if ($debug_query): ?>
      <div class="query">असली query जो डेटाबेस तक गई:<br><?= htmlspecialchars($debug_query) ?></div>
    <?php endif; ?>
  </div>
</body>
</html>
