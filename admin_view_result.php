<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin_logged_in'])){
    header("Location: admin_login.php");
    exit();
}

// Check if result ID is provided
if(!isset($_GET['id']) || empty($_GET['id'])){
    echo "Result ID not specified.";
    exit();
}

$result_id = intval($_GET['id']);

// Fetch result info
$stmt = $conn->prepare("
    SELECT r.*, u.name as student_name, e.exam_name, e.id as exam_id
    FROM results r
    JOIN users u ON r.user_id = u.id
    JOIN exams e ON r.exam_id = e.id
    WHERE r.id = ?
");
$stmt->bind_param("i", $result_id);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows == 0){
    echo "Result not found.";
    exit();
}

$result = $res->fetch_assoc();
$exam_id = $result['exam_id'];

// Fetch questions and answers for this exam
$stmt2 = $conn->prepare("
    SELECT q.question, q.option_a, q.option_b, q.option_c, q.option_d, q.correct_option, ra.selected_option
    FROM questions q
    LEFT JOIN result_answers ra ON q.id = ra.question_id AND ra.result_id = ?
    WHERE q.exam_id = ?
");
$stmt2->bind_param("ii", $result_id, $exam_id);
$stmt2->execute();
$questions = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Result - Admin</title>
<style>
body { font-family:'Segoe UI',sans-serif; background:#f0f4ff; margin:0; padding:0; }
.container { max-width:900px; margin:50px auto; background:white; padding:30px; border-radius:12px; box-shadow:0 5px 20px rgba(0,0,0,0.1); }
h1,h2 { text-align:center; color:#4a6fdc; }
.result-summary { margin:30px 0; text-align:center; font-size:18px; }
.result-summary span { font-weight:bold; }
.question-box { margin-bottom:25px; padding:15px; border:1px solid #ddd; border-radius:10px; background:#fafafa; }
.question-box p { margin-bottom:10px; font-weight:600; }
.option { padding:5px 10px; border-radius:6px; margin-bottom:5px; display:block; }
.correct { background:#27ae60; color:white; }
.incorrect { background:#e74c3c; color:white; }
.unanswered { background:#bdc3c7; color:white; }
.back-btn { display:inline-block; margin-top:20px; padding:10px 20px; background:#34495e; color:white; text-decoration:none; border-radius:6px; }
.back-btn:hover { background:#2c3e50; }
</style>
</head>
<body>
<div class="container">
<h1>Result for: <?php echo htmlspecialchars($result['student_name']); ?></h1>
<h2>Exam: <?php echo htmlspecialchars($result['exam_name']); ?></h2>

<div class="result-summary">
    <p>Score: <span><?php echo $result['marks']; ?>%</span></p>
    <p>Status: <span><?php echo ucfirst($result['status']); ?></span></p>
</div>

<?php foreach($questions as $idx => $q): ?>
<div class="question-box">
    <p>Q<?php echo $idx+1; ?>. <?php echo htmlspecialchars($q['question']); ?></p>
    <?php
    $options = ['A'=>$q['option_a'], 'B'=>$q['option_b'], 'C'=>$q['option_c'], 'D'=>$q['option_d']];
    foreach($options as $key => $val){
        $class = '';
        if($q['selected_option'] === $key && $q['correct_option'] === $key) $class='correct';
        elseif($q['selected_option'] === $key && $q['correct_option'] !== $key) $class='incorrect';
        elseif($q['correct_option'] === $key) $class='correct';
        elseif(is_null($q['selected_option'])) $class='unanswered';
        echo "<div class='option $class'>$key. $val</div>";
    }
    ?>
</div>
<?php endforeach; ?>

<a href="admin_manage_results.php" class="back-btn">Back to Results</a>
</div>
</body>
</html>
