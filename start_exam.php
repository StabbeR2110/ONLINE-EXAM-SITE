<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$exam_id = $_GET['exam_id'] ?? '';

// Validate exam id and load questions from your DB or static array...

// For now, just a placeholder:
echo "<h1>Exam started: " . htmlspecialchars($exam_id) . "</h1>";
// Here you would fetch questions and start the exam interface
?>
