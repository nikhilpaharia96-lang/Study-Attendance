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
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Study Attendance Demo — Staff Login</title>
<style>
  :root {
    --navy: #14325c;
    --navy-dark: #0c2240;
    --accent: #f5a524;
    --accent-dark: #d88f10;
    --green: #2e8b4f;
    --ink: #1f2937;
    --muted: #6b7280;
    --line: #e5e7eb;
    --bg: #eef1f5;
  }
  * { box-sizing: border-box; }
  body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: var(--bg);
    margin: 0;
    color: var(--ink);
  }
  .topbar {
    height: 10px;
    background: linear-gradient(180deg, #1b2a44 0%, #3f7fc1 55%, #6fa8dc 100%);
  }
  .banner {
    background: #fff;
    border-bottom: 1px solid var(--line);
    padding: 14px 24px;
    text-align: center;
  }
  .banner strong { display: block; font-size: 15px; color: var(--navy); }
  .banner small { display: block; color: var(--muted); font-size: 12px; margin-top: 4px; }

  .app-btn-row { text-align: center; margin: 22px 0 6px; }
  .app-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--accent);
    color: #1a1a1a;
    font-weight: 600;
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 6px;
    font-size: 14px;
  }
  .app-btn:hover { background: var(--accent-dark); }

  .wrap {
    display: flex;
    gap: 28px;
    max-width: 920px;
    margin: 20px auto 40px;
    padding: 0 16px;
    align-items: flex-start;
    flex-wrap: wrap;
    justify-content: center;
  }

  .login-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 10px;
    padding: 28px 32px 32px;
    flex: 1 1 320px;
    max-width: 380px;
  }
  .login-card h3 {
    text-align: center;
    color: var(--green);
    letter-spacing: .5px;
    margin: 0 0 20px;
    font-size: 18px;
  }
  .field { margin-bottom: 16px; }
  .field label {
    display: block;
    font-size: 14px;
    color: var(--ink);
    margin-bottom: 6px;
  }
  .field input {
    width: 100%;
    padding: 8px 2px;
    border: none;
    border-bottom: 1px solid var(--line);
    background: transparent;
    font-size: 14px;
    color: var(--ink);
  }
  .field input::placeholder { color: #9aa3ae; }
  .field input:focus { outline: none; border-bottom-color: var(--navy); }

  .login-btn {
    display: block;
    width: 100%;
    background: #111;
    color: #fff;
    border: none;
    padding: 11px 18px;
    border-radius: 6px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    margin-top: 10px;
  }
  .login-btn:hover { background: #000; }

  .error {
    color: #c0392b;
    font-size: 13px;
    text-align: center;
    margin-bottom: 14px;
  }
  .hint { font-size: 12px; color: var(--muted); text-align: center; margin-top: 14px; }

  .notice-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 10px;
    padding: 20px 22px;
    flex: 1 1 340px;
    max-width: 420px;
    max-height: 480px;
    overflow-y: auto;
  }
  .notice-card h3 {
    margin: 0 0 12px;
    font-size: 18px;
    color: var(--navy);
  }
  .notice-card hr {
    border: none;
    border-top: 1px solid var(--line);
    margin: 0 0 14px;
  }
  .notice {
    border-bottom: 1px solid #f0f0f0;
    padding: 10px 0;
    font-size: 14px;
    line-height: 1.5;
  }
  .notice:last-child { border-bottom: none; }
  .notice .date { color: var(--muted); font-size: 12px; display: block; margin-bottom: 2px; }
  .notice .title { color: #2563a8; }
  .notice-empty { color: var(--muted); font-size: 13px; }

  footer {
    background: #111;
    color: #fff;
    text-align: center;
    padding: 18px;
    font-size: 14px;
  }
  footer .powered { color: #ddd; }

  @media (max-width: 480px) {
    .wrap { flex-direction: column; align-items: stretch; }
    .login-card, .notice-card { max-width: 100%; }
  }
</style>
</head>
<body>
  <div class="topbar"></div>
  <div class="banner">
    <strong>Study Attendance Demo — College Automation</strong>
    <small>यह एक सीखने/टेस्ट करने के लिए बना डेमो प्रोजेक्ट है, किसी असली संस्थान की साइट नहीं</small>
  </div>

  <div class="app-btn-row">
    <a class="app-btn" href="#">⬇ Download Demo App</a>
  </div>

  <div class="wrap">
    <div class="login-card">
      <h3>STAFF LOGIN</h3>
      <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
      <form method="post">
        <div class="field">
          <label>User Id</label>
          <input type="text" name="user_id" placeholder="Enrolled Mobile Number" required>
        </div>
        <div class="field">
          <label>Password</label>
          <input type="password" name="password" placeholder="Password" required>
        </div>
        <button type="submit" class="login-btn">LogIn</button>
      </form>
      <p class="hint">टेस्ट लॉगिन: teacher1 / demo123</p>
    </div>

    <div class="notice-card">
      <h3>Notice Board</h3>
      <hr>
      <?php if ($notices && $notices->num_rows > 0): ?>
        <?php while ($n = $notices->fetch_assoc()): ?>
          <div class="notice">
            <span class="date"><?= htmlspecialchars($n["notice_date"]) ?></span>
            <span class="title"><?= htmlspecialchars($n["title"]) ?></span>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="notice-empty">अभी कोई नोटिस नहीं है।</p>
      <?php endif; ?>
    </div>
  </div>

  <footer>
    Powered by: <span class="powered">Study Attendance Demo</span>
  </footer>
</body>
</html>
