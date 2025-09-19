<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

if(!isset($_GET['exam_id'])){
    echo "Invalid exam.";
    exit();
}

// All exams
$exams = [
    1 => [
        'name' => 'Mathematics Final Exam',
        'duration' => 120,
        'total_questions' => 5,
        'instructions' => [
            "Read each question carefully before answering.",
            "Do not use any calculators or external help.",
            "You must complete the exam within the allotted time.",
            "Answers cannot be changed once submitted."
        ]
    ],
    2 => [
        'name' => 'Web Development Quiz',
        'duration' => 45,
        'total_questions' => 5,
        'instructions' => [
            "This quiz contains 25 multiple-choice questions.",
            "Each correct answer gives 1 point.",
            "Time allowed: 45 minutes.",
            "No negative marking.",
            "Make sure to read each question carefully before answering."
        ]
    ]
];

$exam_id = $_GET['exam_id'];
if(!isset($exams[$exam_id])){
    echo "Exam not found.";
    exit();
}

$exam = $exams[$exam_id];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $exam['name']; ?> - Instructions</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body{font-family:'Segoe UI',sans-serif;background:#f5f7ff;color:#34495e;padding:20px;}
.container{max-width:700px;margin:auto;background:white;padding:30px;border-radius:12px;box-shadow:0 5px 20px rgba(0,0,0,0.1);}
h1{color:#4a6fdc;margin-bottom:10px;}
ul{margin-top:15px;margin-bottom:20px;}
li{margin-bottom:10px;}
.btn{padding:10px 20px;border:none;border-radius:6px;font-size:16px;cursor:pointer;text-decoration:none;color:white;background:#4a6fdc;display:inline-block;}
.btn:hover{background:#3b5fc7;}
</style>
</head>
<body>
<div class="container">
    <h1><i class="fas fa-file-alt"></i> <?php echo $exam['name']; ?></h1>
    <p><strong>Duration:</strong> <?php echo $exam['duration']; ?> mins | <strong>Questions:</strong> <?php echo $exam['total_questions']; ?></p>

    <h3>Instructions:</h3>
    <ul>
        <?php foreach($exam['instructions'] as $instr): ?>
            <li><i class="fas fa-check-circle" style="color:#27ae60;"></i> <?php echo $instr; ?></li>
        <?php endforeach; ?>
    </ul>

    <a href="exam-start.php?exam_id=<?php echo $exam_id; ?>" class="btn"><i class="fas fa-play"></i> Start Exam</a>
</div>
</body>
</html>
