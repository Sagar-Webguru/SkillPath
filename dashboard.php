<?php
include "db.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch latest career result
$res = mysqli_query($conn, "
    SELECT r.career_id, c.name, c.category, c.description
    FROM results r
    JOIN careers c ON r.career_id = c.career_id
    WHERE r.user_id = $user_id
    ORDER BY r.date DESC
    LIMIT 1
");
$career = mysqli_fetch_assoc($res);
if (!$career) {
    echo "<p style='text-align:center;color:#555;'>No career recommendation found. <a href='quiz.php'>Take the quiz</a></p>";
    exit;
}
$career_id = $career['career_id'];

// Load roadmap progress
$steps_res = mysqli_query($conn, "
    SELECT rm.step_number, rm.step_text, COALESCE(pr.status, 'Not Started') AS status
    FROM roadmap rm
    LEFT JOIN progress pr
        ON rm.step_number = pr.step_number
        AND rm.career_id = pr.career_id
        AND pr.user_id = $user_id
    WHERE rm.career_id = $career_id
    ORDER BY rm.step_number
");

$steps = [];
$completed = 0;
$total_steps = 0;
while ($row = mysqli_fetch_assoc($steps_res)) {
    $steps[] = $row;
    $total_steps++;
    if ($row['status'] === 'Completed') $completed++;
}
$progress_percent = $total_steps > 0 ? round(($completed / $total_steps) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard</title>
<style>
:root {
  --brand: #1976d2;
  --brand-light: #90caf9;
  --bg: #f3f6fc;
  --card: #fff;
  --text: #1e293b;
  --muted: #64748b;
  --success: #2e7d32;
}
* { box-sizing: border-box; }
body {
  margin: 0;
  font-family: "Segoe UI", Arial, sans-serif;
  background: var(--bg);
  color: var(--text);
  display: flex;
  min-height: 100vh;
}
.sidebar {
  width: 240px;
  background: linear-gradient(180deg, var(--brand) 0%, #1565c0 100%);
  color: white;
  padding: 25px 20px;
  display: flex;
  flex-direction: column;
  align-items: flex-start;
}
.sidebar h2 {
  font-size: 1.4rem;
  margin: 0 0 25px;
  text-align: left;
}
.sidebar a {
  color: white;
  text-decoration: none;
  padding: 12px 15px;
  width: 100%;
  border-radius: 8px;
  margin-bottom: 8px;
  font-weight: 500;
  transition: background 0.3s;
}
.sidebar a:hover {
  background: rgba(255,255,255,0.15);
}
.main {
  flex: 1;
  padding: 30px 40px;
}
.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 25px;
}
.header h1 {
  font-size: 1.6rem;
  margin: 0;
  color: var(--brand);
}
.btn {
  background: var(--brand);
  color: white;
  text-decoration: none;
  padding: 10px 16px;
  border-radius: 8px;
  font-weight: 600;
  transition: 0.3s;
}
.btn:hover {
  filter: brightness(0.9);
}
.card {
  background: var(--card);
  border-radius: 14px;
  padding: 22px 26px;
  box-shadow: 0 6px 18px rgba(0,0,0,0.06);
  margin-bottom: 25px;
}
.card h3 {
  margin: 0 0 14px;
  font-size: 1.2rem;
  color: var(--text);
  border-bottom: 2px solid #e5e7eb;
  padding-bottom: 8px;
}
.career-info strong {
  font-size: 1.2rem;
  color: var(--brand);
}
.career-info p {
  margin: 8px 0;
  color: var(--muted);
}
.progress-container {
  background: #e0e7ff;
  height: 24px;
  border-radius: 12px;
  overflow: hidden;
  margin-top: 10px;
}
.progress-bar {
  height: 100%;
  background: var(--success);
  width: <?= $progress_percent ?>%;
  text-align: center;
  color: white;
  font-weight: 600;
  font-size: 0.9rem;
  line-height: 24px;
  transition: width 0.6s ease;
}
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
}
th, td {
  padding: 12px 15px;
  text-align: left;
  border-bottom: 1px solid #eee;
}
th {
  background: #f1f5f9;
  color: #1e293b;
}
tr:hover {
  background: #f8fafc;
}
select {
  padding: 6px 8px;
  border-radius: 6px;
  border: 1px solid #ccc;
  background: white;
}
@media(max-width: 800px) {
  body { flex-direction: column; }
  .sidebar {
    width: 100%;
    flex-direction: row;
    justify-content: space-around;
  }
  .main {
    padding: 20px;
  }
}
</style>
</head>
<body>
  <div class="sidebar">
    <h2>Career Portal</h2>
    <a href="dashboard.php">🏠 Home</a>
    <a href="quiz.php">📝 Retake Quiz</a>
    <a href="logout.php">🚪 Logout</a>
  </div>

  <div class="main">
    <div class="header">
      <h1>Welcome, <?= htmlspecialchars($_SESSION['name']); ?> 👋</h1>
      <a href="quiz.php" class="btn">Take Quiz Again</a>
    </div>

    <div class="card">
      <h3>🎯 Career Recommendation</h3>
      <div class="career-info">
        <strong><?= htmlspecialchars($career['name']); ?></strong>
        <p><em>Category:</em> <?= htmlspecialchars($career['category']); ?></p>
        <p><?= nl2br(htmlspecialchars($career['description'])); ?></p>
      </div>
    </div>

    <div class="card">
      <h3>📈 Your Progress</h3>
      <div class="progress-container">
        <div class="progress-bar"><?= $progress_percent ?>%</div>
      </div>
    </div>

    <div class="card">
      <h3>🗺️ Roadmap</h3>
      <table>
        <thead>
          <tr>
            <th>Step</th>
            <th>Description</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($steps as $step): ?>
            <tr>
              <td><?= $step['step_number']; ?></td>
              <td><?= htmlspecialchars($step['step_text']); ?></td>
              <td>
                <form method="POST" action="update_progress.php">
                  <input type="hidden" name="career_id" value="<?= $career_id; ?>">
                  <input type="hidden" name="step_number" value="<?= $step['step_number']; ?>">
                  <select name="status" onchange="this.form.submit()">
                    <option value="Not Started" <?= $step['status']=='Not Started'?'selected':'' ?>>Not Started</option>
                    <option value="In Progress" <?= $step['status']=='In Progress'?'selected':'' ?>>In Progress</option>
                    <option value="Completed" <?= $step['status']=='Completed'?'selected':'' ?>>Completed</option>
                  </select>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
