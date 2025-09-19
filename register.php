<?php
session_start();
include "db.php"; // Database connection

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch results with exam and course info
$query = "
SELECT 
    r.id AS result_id,
    r.marks,
    r.status,
    r.created_at,
    e.exam_name,
    e.passing_score,
    c.course_name,
    cert.certificate_link
FROM results r
JOIN exams e ON r.exam_id = e.id
JOIN courses c ON e.course_id = c.id
LEFT JOIN certificates cert ON cert.user_id = r.user_id AND cert.exam_id = r.exam_id
WHERE r.user_id = ?
ORDER BY r.created_at DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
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
a.btn{padding:6px 12px;text-decoration:none;border-radius:6px;font-size:14px;background:#34495e;color:white;}
a.btn:hover{background:#2c3e50;}
</style>
</head>
<body>
<div class="container">
<h1>My Exam Results</h1>
<table>
<tr>
    <th>Exam</th>
    <th>Course</th>
    <th>Marks (%)</th>
    <th>Status</th>
    <th>Date Taken</th>
    <th>Certificate</th>
</tr>
<?php if($result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['exam_name']); ?></td>
            <td><?php echo htmlspecialchars($row['course_name']); ?></td>
            <td><?php echo $row['marks']; ?></td>
            <td class="status-<?php echo strtolower($row['status']); ?>"><?php echo ucfirst($row['status']); ?></td>
            <td><?php echo $row['created_at']; ?></td>
            <td>
                <?php if($row['certificate_link'] && $row['status']=='passed'): ?>
                    <a href="<?php echo htmlspecialchars($row['certificate_link']); ?>" class="btn" target="_blank">Get Certificate</a>
                <?php else: ?>
                    N/A
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr><td colspan="6">No results found.</td></tr>
<?php endif; ?>
</table>
</div>
</body>
</html>
