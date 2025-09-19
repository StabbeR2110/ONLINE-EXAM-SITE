<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$exams = [
    'math_final' => [
        'title' => 'Mathematics Final Exam',
        'description' => 'Prepare for topics including derivatives, integrals, and differential equations.',
        'duration' => '90 minutes',
        'questions' => 50,
        'instructor' => 'Dr. Smith',
    ],
    'cs_quiz' => [
        'title' => 'Computer Science Quiz',
        'description' => 'Topics include arrays, linked lists, trees, and sorting algorithms.',
        'duration' => '45 minutes',
        'questions' => 25,
        'instructor' => 'Prof. Johnson',
    ],
    'physics_midterm' => [
        'title' => 'Physics Midterm Exam',
        'description' => 'Focus on Newtonian mechanics, forces, and energy.',
        'duration' => '60 minutes',
        'questions' => 40,
        'instructor' => 'Dr. Albert',
    ],
    'history_quiz' => [
        'title' => 'History Quiz',
        'description' => 'Test your knowledge on WWII events and figures.',
        'duration' => '30 minutes',
        'questions' => 20,
        'instructor' => 'Prof. Lincoln',
    ],
];

$exam_id = $_GET['exam_id'] ?? '';
if (!$exam_id || !isset($exams[$exam_id])) {
    echo "<h1>Invalid exam selected.</h1>";
    echo '<p><a href="dashboard.php">Go back to Dashboard</a></p>';
    exit();
}

$exam = $exams[$exam_id];

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title><?php echo htmlspecialchars($exam['title']); ?> - Preparation</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f5f7ff;
        margin: 0; padding: 20px;
        color: #333;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }
    .container {
        background: white;
        padding: 30px 40px;
        border-radius: 12px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        max-width: 600px;
        text-align: center;
    }
    h1 {
        color: #4a6fdc;
        margin-bottom: 15px;
    }
    p {
        font-size: 16px;
        line-height: 1.5;
    }
    a.back-link {
        display: inline-block;
        margin-top: 25px;
        padding: 10px 20px;
        background: #4a6fdc;
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: background 0.3s;
    }
    a.back-link:hover {
        background: #3b5fc7;
    }
</style>
</head>
<body>
<div class="container">
    <h1>Exam started: <?php echo htmlspecialchars($exam['title']); ?></h1>
    <p><?php echo htmlspecialchars($exam['description']); ?></p>
    <p><strong>Duration:</strong> <?php echo htmlspecialchars($exam['duration']); ?></p>
    <p><strong>Number of Questions:</strong> <?php echo htmlspecialchars($exam['questions']); ?></p>
    <p><strong>Instructor:</strong> <?php echo htmlspecialchars($exam['instructor']); ?></p>
    <a href="dashboard.php" class="back-link">&larr; Back to Dashboard</a>
</div>
</body>
</html>
