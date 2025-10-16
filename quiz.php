<?php
include "db.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); 
    exit;
}

$questions = [];
$q_sql = "SELECT question_id, text FROM questions ORDER BY question_id";
$q_res = mysqli_query($conn, $q_sql);
while ($row = mysqli_fetch_assoc($q_res)) {
    $questions[$row['question_id']] = $row['text'];
}

$choices = [];
$c_sql = "SELECT choice_id, question_id, choice_text FROM choices ORDER BY question_id, choice_id";
$c_res = mysqli_query($conn, $c_sql);
while ($row = mysqli_fetch_assoc($c_res)) {
    $choices[$row['question_id']][] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Career Quiz</title>
<style>
    body {
        font-family: Arial, sans-serif;
        max-width: 700px;
        margin: 20px auto;
        padding: 15px;
        background: #f9f9f9;
    }
    .question-box {
        display: none;
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        margin-bottom: 15px;
    }
    .question-box.active {
        display: block;
        animation: fadeIn 0.4s ease-in-out;
    }
    @keyframes fadeIn {
        from {opacity: 0;}
        to {opacity: 1;}
    }
    h2 {
        text-align: center;
    }
    .btn {
        padding: 10px 16px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin: 5px;
    }
    .btn-next {
        background: #1976d2;
        color: white;
    }
    .btn-prev {
        background: #555;
        color: white;
    }
    .btn-submit {
        background: #2e7d32;
        color: white;
    }
</style>
</head>
<body>

<h2>Welcome, <?php echo htmlspecialchars($_SESSION['name'] ?? ''); ?> — Career Quiz</h2>

<form method="POST" action="submit.php" id="quizForm">

<?php
$qIndex = 0;
foreach ($questions as $qid => $qtext):
    $qIndex++;
?>
    <div class="question-box <?php echo $qIndex === 1 ? 'active' : ''; ?>" id="q<?php echo $qIndex; ?>">
        <h3><?php echo $qIndex . ". " . htmlspecialchars($qtext); ?></h3>

        <?php if (!empty($choices[$qid])): ?>
            <?php foreach ($choices[$qid] as $choice): ?>
                <label style="display:block; margin:8px 0;">
                    <input type="radio"
                           name="answers[<?php echo $qid; ?>]"
                           value="<?php echo (int)$choice['choice_id']; ?>"
                           required>
                    <?php echo htmlspecialchars($choice['choice_text']); ?>
                </label>
            <?php endforeach; ?>
        <?php endif; ?>

        <div style="margin-top:15px;">
            <?php if ($qIndex > 1): ?>
                <button type="button" class="btn btn-prev" onclick="showQuestion(<?php echo $qIndex - 1; ?>)">Back</button>
            <?php endif; ?>
            <?php if ($qIndex < count($questions)): ?>
                <button type="button" class="btn btn-next" onclick="showQuestion(<?php echo $qIndex + 1; ?>)">Next</button>
            <?php else: ?>
                <button type="submit" class="btn btn-submit">Submit Quiz</button>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>
</form>

<script>
let currentQuestion = 1;
const totalQuestions = <?php echo count($questions); ?>;

function showQuestion(qNum) {
    document.querySelector(`#q${currentQuestion}`).classList.remove('active');
    document.querySelector(`#q${qNum}`).classList.add('active');
    currentQuestion = qNum;
}
</script>
</body>
</html>
