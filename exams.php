<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch exams with course names
$sql = "SELECT e.id, e.exam_name, e.duration, e.total_questions, e.status, c.course_name
        FROM exams e
        LEFT JOIN courses c ON e.course_id = c.id
        ORDER BY e.id DESC";
$result = $conn->query($sql);

$exams = [];
while($row = $result->fetch_assoc()){
    $exam_id = $row['id'];

    // Fetch user result
    $res_q = $conn->prepare("SELECT * FROM results WHERE user_id=? AND exam_id=?");
    $res_q->bind_param("ii", $user_id, $exam_id);
    $res_q->execute();
    $res = $res_q->get_result()->fetch_assoc();
    $res_q->close();

    // Fetch certificate if exists
    $cert_q = $conn->prepare("SELECT * FROM certificates WHERE user_id=? AND exam_id=?");
    $cert_q->bind_param("ii", $user_id, $exam_id);
    $cert_q->execute();
    $cert = $cert_q->get_result()->fetch_assoc();
    $cert_q->close();

    $exams[] = [
        'id' => $exam_id,
        'exam_name' => $row['exam_name'],
        'course_name' => $row['course_name'] ?? 'Unknown Course',
        'duration_minutes' => $row['duration'],
        'total_questions' => $row['total_questions'],
        'status' => $row['status'],
        'result' => $res,
        'certificate' => $cert
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Exams</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body{font-family:'Segoe UI',sans-serif;background:#f0f4ff;margin:0;padding:0;}
.container{max-width:1000px;margin:40px auto;}
.exam-card{background:white;padding:20px;margin-bottom:20px;border-radius:12px;box-shadow:0 5px 15px rgba(0,0,0,0.1);}
.exam-card h3{margin:0;color:#4a6fdc;}
.exam-card p{margin:5px 0;}
.btn{padding:10px 15px;border-radius:6px;text-decoration:none;color:white;font-weight:600;margin-right:10px;}
.btn-primary{background:#4a6fdc;}
.btn-primary:hover{background:#3b5fc7;}
.btn-outline{background:#fff;color:#4a6fdc;border:1px solid #4a6fdc;}
.btn-outline:hover{background:#4a6fdc;color:white;}
.status-passed{color:green;font-weight:bold;}
.status-failed{color:red;font-weight:bold;}
</style>
</head>
<body>
<div class="container">
    <h1>Available Exams</h1>
    <?php foreach($exams as $exam): ?>
        <div class="exam-card">
            <h3><?php echo htmlspecialchars($exam['exam_name']); ?></h3>
            <p>Course: <?php echo htmlspecialchars($exam['course_name']); ?></p>
            <p>Duration: <?php echo $exam['duration_minutes']; ?> minutes</p>
            <p>Total Questions: <?php echo $exam['total_questions']; ?></p>

            <?php if($exam['result']): ?>
                <p class="status-<?php echo $exam['result']['status']; ?>">
                    <?php echo ucfirst($exam['result']['status']); ?> - Score: <?php echo $exam['result']['marks']; ?>%
                </p>
                <?php if($exam['certificate']): ?>
                    <a href="<?php echo $exam['certificate']['certificate_link']; ?>" class="btn btn-primary" target="_blank">
                        <i class="fas fa-certificate"></i> Download Certificate
                    </a>
                <?php else: ?>
                    <p>Certificate not available</p>
                <?php endif; ?>
            <?php else: ?>
                <?php if($exam['status']=='available'): ?>
                    <a href="exam-start.php?exam_id=<?php echo $exam['id']; ?>" class="btn btn-primary">
                        <i class="fas fa-play"></i> Start Exam
                    </a>
                <?php else: ?>
                    <span>Status: <?php echo ucfirst($exam['status']); ?></span>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
</body>
</html>
