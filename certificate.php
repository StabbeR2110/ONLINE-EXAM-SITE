<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

if(!isset($_GET['exam_id'])){
    echo "No exam selected.";
    exit();
}

$exam_id = intval($_GET['exam_id']);

// Fetch result for this user & exam
$stmt = $conn->prepare("
    SELECT r.marks, r.status, e.exam_name, c.course_name
    FROM results r
    JOIN exams e ON r.exam_id = e.id
    LEFT JOIN courses c ON e.course_id = c.id
    WHERE r.user_id = ? AND r.exam_id = ?
");
$stmt->bind_param("ii", $_SESSION['user_id'], $exam_id);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows==0){
    echo "Result not found.";
    exit();
}

$row = $res->fetch_assoc();
$stmt->close();

if($row['status'] != 'passed'){
    echo "You did not pass this exam. Certificate not available.";
    exit();
}

// Certificate HTML (can be styled or converted to PDF)
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Certificate - <?php echo htmlspecialchars($row['exam_name']); ?></title>
<style>
body{font-family:'Segoe UI',sans-serif;background:#f0f4ff;margin:0;padding:0;}
.certificate-container{max-width:800px;margin:50px auto;background:white;padding:50px;border-radius:20px;text-align:center;box-shadow:0 10px 30px rgba(0,0,0,0.15);}
h1{color:#4a6fdc;margin-bottom:20px;}
h2{color:#2ecc71;margin-bottom:40px;}
p{font-size:18px;margin-bottom:10px;}
.btn{display:inline-block;margin-top:30px;padding:10px 20px;background:#34495e;color:white;text-decoration:none;border-radius:6px;}
</style>
</head>
<body>
<div class="certificate-container">
<h1>Certificate of Achievement</h1>
<h2><?php echo htmlspecialchars($row['exam_name']); ?></h2>
<p>Course: <?php echo htmlspecialchars($row['course_name']); ?></p>
<p>Student: <?php echo htmlspecialchars($_SESSION['name']); ?></p>
<p>Score: <?php echo $row['marks']; ?>%</p>
<p>Status: <?php echo ucfirst($row['status']); ?></p>
<a href="results.php" class="btn">Back to Results</a>
</div>
</body>
</html>
