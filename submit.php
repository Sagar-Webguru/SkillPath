<?php
// submit.php
session_start();
require_once "db.php";

// -- Guard: must be logged in
if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// ----- Safe defaults -----
$user_name        = "User";
$scores           = ["IT"=>0,"Commerce"=>0,"Arts"=>0,"Science"=>0,"Education"=>0];
$selected_careers = [];
$all_resources    = [];
$all_roadmaps     = [];
$error_msg        = "";

// ----- Fetch user name -----
if ($stmt = mysqli_prepare($conn, "SELECT name FROM users WHERE user_id = ? LIMIT 1")) {
    mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($res)) {
        $user_name = $row['name'];
    }
    mysqli_stmt_close($stmt);
}

// ----- Require answers -----
if ($_SERVER["REQUEST_METHOD"] !== "POST" || empty($_POST['answers']) || !is_array($_POST['answers'])) {
    $error_msg = "No answers submitted.";
} else {
    $answers = $_POST['answers'];

    // Load all question IDs
    $qids = [];
    $q_res = mysqli_query($conn, "SELECT question_id FROM questions");
    while ($r = mysqli_fetch_assoc($q_res)) {
        $qids[] = (int)$r['question_id'];
    }

    // Validate all questions answered
    foreach ($qids as $qid) {
        if (!isset($answers[$qid]) || $answers[$qid] === "") {
            $error_msg = "Please answer all questions.";
            break;
        }
    }

    // Score calculation
    if ($error_msg === "") {
        $score_stmt = mysqli_prepare(
            $conn,
            "SELECT choice_id, question_id, score_it, score_commerce, score_arts, score_science, score_education
             FROM choices WHERE choice_id = ? LIMIT 1"
        );

        foreach ($answers as $qid => $choice_id_raw) {
            $qid       = (int)$qid;
            $choice_id = (int)$choice_id_raw;

            mysqli_stmt_bind_param($score_stmt, "i", $choice_id);
            mysqli_stmt_execute($score_stmt);
            $res = mysqli_stmt_get_result($score_stmt);
            $choice_row = mysqli_fetch_assoc($res);

            if (!$choice_row || (int)$choice_row['question_id'] !== $qid) {
                $error_msg = "Invalid selection detected.";
                break;
            }

            $scores['IT']        += (int)$choice_row['score_it'];
            $scores['Commerce']  += (int)$choice_row['score_commerce'];
            $scores['Arts']      += (int)$choice_row['score_arts'];
            $scores['Science']   += (int)$choice_row['score_science'];
            $scores['Education'] += (int)$choice_row['score_education'];
        }
        mysqli_stmt_close($score_stmt);

        // Get top categories + careers + persist result
        if ($error_msg === "") {
            $max_score       = max($scores);
            $best_categories = array_keys($scores, $max_score);

            if ($career_stmt = mysqli_prepare($conn, "SELECT career_id, name, category, description FROM careers WHERE category = ? LIMIT 1")) {
                foreach ($best_categories as $cat) {
                    mysqli_stmt_bind_param($career_stmt, "s", $cat);
                    mysqli_stmt_execute($career_stmt);
                    $cres = mysqli_stmt_get_result($career_stmt);
                    if ($row = mysqli_fetch_assoc($cres)) {
                        $selected_careers[] = $row;
                    }
                }
                mysqli_stmt_close($career_stmt);
            }

            if (!empty($selected_careers)) {

                // ✅ Delete old result so new one replaces it
                $del = mysqli_prepare($conn, "DELETE FROM results WHERE user_id = ?");
                mysqli_stmt_bind_param($del, "i", $_SESSION['user_id']);
                mysqli_stmt_execute($del);
                mysqli_stmt_close($del);

                // ✅ Save new quiz result
                $primary = $selected_careers[0];
                if ($ins = mysqli_prepare($conn, "INSERT INTO results (user_id, career_id, date) VALUES (?, ?, NOW())")) {
                    mysqli_stmt_bind_param($ins, "ii", $_SESSION['user_id'], $primary['career_id']);
                    mysqli_stmt_execute($ins);
                    mysqli_stmt_close($ins);
                }

                // Fetch resources & roadmap for the new career
                foreach ($selected_careers as $c) {
                    $cid = (int)$c['career_id'];

                    $r_res = mysqli_query($conn, "SELECT DISTINCT title, url, type FROM resources WHERE career_id = $cid");
                    while ($rr = mysqli_fetch_assoc($r_res)) {
                        $all_resources[$cid][] = $rr;
                    }

                    $road_res = mysqli_query($conn, "SELECT DISTINCT step_number, step_text FROM roadmap WHERE career_id = $cid ORDER BY step_number ASC");
                    while ($rd = mysqli_fetch_assoc($road_res)) {
                        $all_roadmaps[$cid][] = $rd;
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Career Quiz Results</title>
  <style>
    :root{
      --brand:#1976d2;
      --bg-grad-start:#e0f2ff;
      --bg-grad-end:#f8fbff;
      --card:#ffffff;
      --text:#2f3342;
      --muted:#6b7280;
      --chip:#f1f5f9;
    }
    *{box-sizing:border-box;}
    body{
      margin:0;
      font-family:'Segoe UI', Arial, sans-serif;
      color:var(--text);
      background: linear-gradient(135deg, var(--bg-grad-start), var(--bg-grad-end));
      min-height:100vh;
      padding:32px 16px;
      display:flex;
      align-items:flex-start;
      justify-content:center;
    }
    .wrap{width:100%;max-width:1000px;}
    .hero{
      background:var(--card);
      border-radius:16px;
      padding:24px 28px;
      box-shadow:0 10px 25px rgba(0,0,0,.08);
      display:flex;
      align-items:center;
      gap:16px;
      margin-bottom:20px;
    }
    .avatar{
      width:56px;height:56px;border-radius:50%;
      background:linear-gradient(135deg, #90caf9, #42a5f5);
      display:flex;align-items:center;justify-content:center;
      color:#fff;font-weight:700;font-size:22px;
      box-shadow:0 6px 14px rgba(25,118,210,.25);
      flex:0 0 56px;
    }
    .hero h1{margin:0;font-size:22px;color:var(--brand);}
    .hero p{margin:2px 0 0;color:var(--muted)}
    .grid{display:grid;grid-template-columns:360px 1fr;gap:20px;}
    @media(max-width:900px){.grid{grid-template-columns:1fr;}}
    .card{
      background:var(--card);
      border-radius:16px;
      box-shadow:0 8px 20px rgba(0,0,0,.06);
      padding:18px 20px;
    }
    .card h2{margin:0 0 12px;font-size:18px;color:#1f2937;}
    .scores{display:grid;grid-template-columns:repeat(2,minmax(120px,1fr));gap:10px;}
    .score-chip{
      background:var(--chip);
      border-radius:12px;
      padding:10px 12px;
      display:flex;align-items:center;justify-content:space-between;
      font-weight:600;
    }
    .score-chip span{color:var(--muted);font-weight:500}
    .career{
      border-left:6px solid var(--brand);
      border-radius:12px;
      padding:14px 16px;
      background:#f9fbff;
      margin-bottom:16px;
    }
    .career .title{font-size:20px;font-weight:700;color:var(--brand);margin-bottom:4px;}
    .career .cat{
      display:inline-block;background:var(--chip);color:#475569;
      font-size:12px;padding:4px 8px;border-radius:999px;margin-bottom:10px;
    }
    .career .desc{color:#4b5563;line-height:1.6;margin:8px 0 10px;}
    .section{margin-top:10px;}
    .section h3{margin:0 0 6px;font-size:16px;color:#111827;}
    ol{margin:6px 0 0 20px;}
    ul{margin:6px 0 0 20px;}
    .actions{margin-top:18px;display:flex;gap:12px;flex-wrap:wrap}
    .btn{
      background:var(--brand);color:#fff;text-decoration:none;
      padding:10px 14px;border-radius:10px;font-weight:600;
      box-shadow:0 6px 14px rgba(25,118,210,.25); display:inline-block;
    }
    .btn:hover{filter:brightness(.95)}
    .empty{
      padding:14px;border-radius:12px;background:#fff7ed;color:#9a3412;border:1px solid #fdba74;
    }
    .error{
      padding:14px;border-radius:12px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca;margin-bottom:16px;
    }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="hero">
      <div class="avatar"><?php echo strtoupper(substr($user_name,0,1)); ?></div>
      <div>
        <h1>Hi <?php echo htmlspecialchars($user_name); ?> 👋</h1>
        <p>Your personalized career recommendations are ready.</p>
      </div>
    </div>

    <?php if ($error_msg !== ""): ?>
      <div class="card error">
        <strong>Oops!</strong> <?php echo htmlspecialchars($error_msg); ?>
        <div class="actions" style="margin-top:10px">
          <a class="btn" href="quiz.php">Go back to Quiz</a>
        </div>
      </div>
    <?php else: ?>
      <div class="grid">
        <!-- Left: Scores -->
        <div class="card">
          <h2>📊 Score Breakdown</h2>
          <div class="scores">
            <?php foreach ($scores as $cat => $val): ?>
              <div class="score-chip">
                <div><?php echo htmlspecialchars($cat); ?></div>
                <span><?php echo (int)$val; ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Right: Recommendations -->
        <div class="card">
          <h2>🎯 Your Top Recommendation<?php echo count($selected_careers)>1 ? 's' : ''; ?></h2>

          <?php if (empty($selected_careers)): ?>
            <div class="empty">No career suggestions available yet. Please retake the quiz.</div>
          <?php else: ?>
            <?php foreach ($selected_careers as $career): ?>
              <div class="career">
                <div class="title"><?php echo htmlspecialchars($career['name']); ?></div>
                <div class="cat"><?php echo htmlspecialchars($career['category']); ?></div>
                <div class="desc"><?php echo nl2br(htmlspecialchars($career['description'])); ?></div>

                <?php if (!empty($all_roadmaps[$career['career_id']])): ?>
                  <div class="section">
                    <h3>📍 Roadmap</h3>
                    <ol>
                      <?php foreach ($all_roadmaps[$career['career_id']] as $step): ?>
                        <li><?php echo htmlspecialchars($step['step_text']); ?></li>
                      <?php endforeach; ?>
                    </ol>
                  </div>
                <?php endif; ?>

                <?php if (!empty($all_resources[$career['career_id']])): ?>
                  <div class="section">
                    <h3>📚 Resources</h3>
                    <ul>
                      <?php foreach ($all_resources[$career['career_id']] as $res): ?>
                        <li>
                          <a href="<?php echo htmlspecialchars($res['url']); ?>" target="_blank" rel="noopener">
                            <?php echo htmlspecialchars($res['title']); ?>
                          </a> (<?php echo htmlspecialchars($res['type']); ?>)
                        </li>
                      <?php endforeach; ?>
                    </ul>
                  </div>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>

            <div class="actions">
              <a class="btn" href="quiz.php">🔄 Take Again</a>
              <a class="btn" href="dashboard.php">🏠 Go to Dashboard</a>
            </div>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
