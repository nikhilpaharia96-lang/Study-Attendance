<?php
// ---- STUDY / DEMO PROJECT ----
session_start();
require_once "config/db.php";

if (!isset($_SESSION["staff_id"])) {
    header("Location: staff.php");
    exit;
}
$staff_id = $_SESSION["staff_id"];
$msg = "";

// नई हाज़िरी सेव करना
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student = trim($_POST["student_name"] ?? "");
    $status = $_POST["status"] ?? "Present";
    $date = date("Y-m-d");

    if ($student !== "") {
        $stmt = $conn->prepare(
            "INSERT INTO attendance (staff_id, student_name, att_date, status) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("isss", $staff_id, $student, $date, $status);
        $stmt->execute();
        $stmt->close();
        $msg = "हाज़िरी सेव हो गई: " . htmlspecialchars($student) . " — " . htmlspecialchars($status);
    }
}

$today = date("Y-m-d");
$stmt = $conn->prepare(
    "SELECT student_name, status FROM attendance WHERE staff_id = ? AND att_date = ? ORDER BY id DESC"
);
$stmt->bind_param("is", $staff_id, $today);
$stmt->execute();
$rows = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="hi">
<head>
<meta charset="UTF-8">
<title>Dashboard — Study Attendance Demo</title>
<style>
  body { font-family: Arial, sans-serif; background: #eef1f5; margin: 0; }
  .banner { background: #1b3a6b; color: #fff; padding: 14px 24px; display:flex; justify-content:space-between; align-items:center; }
  .wrap { max-width: 700px; margin: 30px auto; padding: 0 16px; }
  .card { background: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 1px 4px rgba(0,0,0,.15); margin-bottom: 20px; }
  input, select { padding: 8px; margin: 6px 6px 12px 0; }
  button { background: #1b3a6b; color: #fff; border: none; padding: 9px 16px; border-radius: 4px; cursor: pointer; }
  table { width: 100%; border-collapse: collapse; }
  td, th { padding: 8px; border-bottom: 1px solid #eee; text-align: left; font-size: 14px; }
  .msg { color: #1a7a33; }
  a.logout { color: #ffd966; text-decoration:none; font-size: 14px;}
</style>
</head>
<body>
  <div class="banner">
    <strong>Welcome, <?= htmlspecialchars($_SESSION["full_name"]) ?></strong>
    <a class="logout" href="logout.php">Logout</a>
  </div>

  <div class="wrap">
    <div class="card">
      <h3>आज की हाज़िरी मार्क करें (<?= $today ?>)</h3>
      <?php if ($msg): ?><p class="msg"><?= $msg ?></p><?php endif; ?>
      <form method="post">
        <input type="text" name="student_name" placeholder="Student Name" required>
        <select name="status">
          <option value="Present">Present</option>
          <option value="Absent">Absent</option>
        </select>
        <button type="submit">Save</button>
      </form>
    </div>

    <div class="card">
      <h3>आज की लिस्ट</h3>
      <table>
        <tr><th>Student</th><th>Status</th></tr>
        <?php while ($r = $rows->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($r["student_name"]) ?></td>
            <td><?= htmlspecialchars($r["status"]) ?></td>
          </tr>
        <?php endwhile; ?>
      </table>
    </div>
  </div>
</body>
</html>
