<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

// Fetch all results for this user
$stmt = $conn->prepare("
    SELECT r.id AS result_id, r.marks, r.status, r.created_at,
           e.id AS exam_id, e.exam_name, e.passing_score, c.course_name
    FROM results r
    JOIN exams e ON r.exam_id = e.id
    LEFT JOIN courses c ON e.course_id = c.id
    WHERE r.user_id = ?
    ORDER BY r.created_at DESC
");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result_set = $stmt->get_result();
$results = $result_set->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Results</title>
<style>
body{font-family:'Segoe UI',sans-serif;background:#f0f4ff;margin:0;padding:0;}
.container{max-width:900px;margin:50px auto;background:white;padding:30px;border-radius:12px;box-shadow:0 5px 20px rgba(0,0,0,0.1);}
h1{text-align:center;color:#4a6fdc;margin-bottom:30px;}
table{width:100%;border-collapse:collapse;}
th, td{padding:12px;border:1px solid #ddd;text-align:center;}
th{background:#4a6fdc;color:white;}
.status-passed{color:#27ae60;font-weight:bold;}
.status-failed{color:#e74c3c;font-weight:bold;}
a.btn{padding:6px 12px;text-decoration:none;border-radius:6px;font-size:14px;}
a.btn-certificate{background:#27ae60;color:white;}
a.btn-certificate:hover{background:#1e8449;}
</style>
</head>
<body>
<div class="container">
<h1>My Exam Results</h1>
<table>
<tr>
    <th>Exam Name</th>
    <th>Course</th>
    <th>Score (%)</th>
    <th>Status</th>
    <th>Date Taken</th>
    <th>Certificate</th>
</tr>
<?php if(!empty($results)): ?>
    <?php foreach($results as $row): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['exam_name']); ?></td>
            <td><?php echo htmlspecialchars($row['course_name']); ?></td>
            <td><?php echo $row['marks']; ?></td>
            <td class="status-<?php echo strtolower($row['status']); ?>"><?php echo ucfirst($row['status']); ?></td>
            <td><?php echo $row['created_at']; ?></td>
            <td>
                <?php if($row['status']=='passed'): ?>
                    <a href="certificate.php?exam_id=<?php echo $row['exam_id']; ?>" class="btn btn-certificate">View Certificate</a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr><td colspan="6">No results found.</td></tr>
<?php endif; ?>
</table>
<a href="exams.php" style="display:inline-block;margin-top:20px;padding:10px 20px;background:#34495e;color:white;text-decoration:none;border-radius:6px;">Back to Exams</a>
</div>
</body>
</html>
