<?php
session_start();
require 'db.php'; // your database connection

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

// Check if exam_id is provided
if(!isset($_GET['exam_id'])){
    echo "Exam not found.";
    exit();
}

$exam_id = intval($_GET['exam_id']);

// Fetch exam details
$stmt = $conn->prepare("SELECT e.id, e.exam_name, e.duration, e.total_questions, e.passing_score, c.course_name
                        FROM exams e
                        LEFT JOIN courses c ON e.course_id = c.id
                        WHERE e.id = ?");
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$exam_result = $stmt->get_result();

if($exam_result->num_rows == 0){
    echo "Exam not found.";
    exit();
}

$exam = $exam_result->fetch_assoc();
$stmt->close();

// Fetch exam questions
$stmt = $conn->prepare("SELECT * FROM questions WHERE exam_id=? ORDER BY id ASC LIMIT ?");
$stmt->bind_param("ii", $exam_id, $exam['total_questions']);
$stmt->execute();
$questions_result = $stmt->get_result();
$questions = $questions_result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$score = null;

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $correct_count = 0;
    foreach($questions as $q){
        $qid = $q['id'];
        if(isset($_POST['question_'.$qid]) && $_POST['question_'.$qid] === $q['correct_option']){
            $correct_count++;
        }
    }

    $score = round(($correct_count / count($questions)) * 100, 2);

    // Insert or update result in database
    $status = $score >= $exam['passing_score'] ? 'passed' : 'failed';

    $stmt = $conn->prepare("INSERT INTO results (user_id, exam_id, marks, status) VALUES (?, ?, ?, ?)
                            ON DUPLICATE KEY UPDATE marks=?, status=?");
    $stmt->bind_param("iiisis", $_SESSION['user_id'], $exam_id, $score, $status, $score, $status);
    $stmt->execute();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($exam['exam_name']); ?></title>
<style>
body{font-family:'Segoe UI',sans-serif;background:#f0f4ff;margin:0;padding:0;}
.container{max-width:900px;margin:50px auto;background:white;padding:30px;border-radius:12px;box-shadow:0 5px 20px rgba(0,0,0,0.1);}
h1{color:#4a6fdc;margin-bottom:20px;text-align:center;}
form .question{margin-bottom:25px;padding:15px;border:1px solid #ddd;border-radius:10px;background:#fafafa;}
form .question p{margin-bottom:10px;font-weight:600;}
form .options label{display:block;margin-bottom:8px;cursor:pointer;}
input[type=radio]{margin-right:10px;}
button{padding:12px 25px;background:#4a6fdc;color:white;border:none;border-radius:8px;font-size:16px;cursor:pointer;transition:0.3s;}
button:hover{background:#3b5fc7;}
.score-box{margin-top:30px;padding:20px;background:#27ae60;color:white;text-align:center;font-size:22px;border-radius:10px;}
a.btn{display:inline-block;margin-top:20px;padding:10px 20px;background:#34495e;color:white;text-decoration:none;border-radius:6px;}
a.btn:hover{background:#2c3e50;}
</style>
</head>
<body>
<div class="container">
<h1><?php echo htmlspecialchars($exam['exam_name']); ?> (<?php echo htmlspecialchars($exam['course_name']); ?>)</h1>

<?php if($score !== null): ?>
    <div class="score-box">Your Score: <?php echo $score; ?>%</div>
    <?php if($score >= $exam['passing_score']): ?>
        <a href="certificate.php?exam_id=<?php echo $exam_id; ?>" class="btn">Get Certificate</a>
    <?php else: ?>
        <div style="color:red; margin-top:15px;">You did not pass this exam. Certificate not available.</div>
    <?php endif; ?>
    <a href="exams.php" class="btn">Back to Exams</a>
<?php else: ?>
    <form method="POST">
        <?php foreach($questions as $idx => $q): ?>
            <div class="question">
                <p>Q<?php echo $idx+1; ?>: <?php echo htmlspecialchars($q['question']); ?></p>
                <div class="options">
                    <label><input type="radio" name="question_<?php echo $q['id']; ?>" value="A" required> <?php echo htmlspecialchars($q['option_a']); ?></label>
                    <label><input type="radio" name="question_<?php echo $q['id']; ?>" value="B"> <?php echo htmlspecialchars($q['option_b']); ?></label>
                    <label><input type="radio" name="question_<?php echo $q['id']; ?>" value="C"> <?php echo htmlspecialchars($q['option_c']); ?></label>
                    <label><input type="radio" name="question_<?php echo $q['id']; ?>" value="D"> <?php echo htmlspecialchars($q['option_d']); ?></label>
                </div>
            </div>
        <?php endforeach; ?>
        <button type="submit">Submit Exam</button>
    </form>
<?php endif; ?>
</div>
</body>
</html>
