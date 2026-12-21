<?php
// ---- STUDY / DEMO PROJECT — यह असली कॉलेज की साइट नहीं है ----
session_start();
require_once "config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = trim($_POST["user_id"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT id, password, full_name FROM staff WHERE user_id = ?");
    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row["password"])) {
            $_SESSION["staff_id"] = $row["id"];
            $_SESSION["full_name"] = $row["full_name"];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid User Id or Password";
        }
    } else {
        $error = "Invalid User Id or Password";
    }
    $stmt->close();
}

// नोटिस-बोर्ड के लिए डेटा
$notices = $conn->query("SELECT title, notice_date, file_path FROM notices ORDER BY notice_date DESC");
?>
<!DOCTYPE html>
<html lang="hi">
<head>
<meta charset="UTF-8">
<title>Study Attendance Demo — Staff Login</title>
<style>
  body { font-family: Arial, sans-serif; background: #eef1f5; margin: 0; }
  .banner { background: #1b3a6b; color: #fff; padding: 16px 24px; text-align: center; }
  .banner small { display:block; color:#ffd966; font-size: 13px; margin-top: 4px;}
  .wrap { display: flex; gap: 24px; max-width: 900px; margin: 30px auto; padding: 0 16px; flex-wrap: wrap; }
  .card { background: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 1px 4px rgba(0,0,0,.15); flex: 1; min-width: 260px; }
  input { width: 100%; padding: 8px; margin: 6px 0 12px; box-sizing: border-box; }
  button { background: #1b3a6b; color: #fff; border: none; padding: 10px 18px; border-radius: 4px; cursor: pointer; }
  .error { color: #c0392b; font-size: 14px; }
  .notice { border-bottom: 1px solid #eee; padding: 8px 0; font-size: 14px; }
</style>
</head>
<body>
  <div class="banner">
    <strong>Study Attendance Demo — College Automation (सीखने के लिए)</strong>
    <small>यह एक सीखने/टेस्ट करने के लिए बना डेमो प्रोजेक्ट है, किसी असली संस्थान की साइट नहीं</small>
  </div>

  <div class="wrap">
    <div class="card">
      <h3>Staff Login</h3>
      <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
      <form method="post">
        <label>User Id</label>
        <input type="text" name="user_id" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Login</button>
      </form>
      <p style="font-size:12px;color:#777">टेस्ट लॉगिन: teacher1 / demo123</p>
    </div>

    <div class="card">
      <h3>Notice Board</h3>
      <?php while ($n = $notices->fetch_assoc()): ?>
        <div class="notice">
          <strong><?= htmlspecialchars($n["title"]) ?></strong><br>
          <span style="color:#777"><?= htmlspecialchars($n["notice_date"]) ?></span>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</body>
</html>
