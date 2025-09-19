<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: admin_login.php");
    exit();
}

include "db.php";

// Delete exam
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM exams WHERE id=$id");
    header("Location: admin_exams.php");
    exit();
}

// Fetch all exams
$exams = $conn->query("SELECT * FROM exams ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Exams</title>
<style>
body { font-family:'Segoe UI',sans-serif; background:#f0f2f5; margin:0; padding:20px; }
h2 { text-align:center; margin-bottom:20px; color:#333; }
table { width:100%; border-collapse: collapse; background:#fff; border-radius:10px; overflow:hidden; box-shadow:0 5px 15px rgba(0,0,0,0.1);}
th, td { padding:12px; text-align:left; border-bottom:1px solid #ddd;}
th { background: linear-gradient(135deg,#4a6fdc,#6a11cb); color:#fff;}
tr:hover { background:#f1f1f1; }
a { color:#e74c3c; text-decoration:none; }
a:hover { text-decoration:underline; }
.back { margin-bottom:20px; display:inline-block; font-weight:bold; color:#4a6fdc; }
.add-btn { margin-bottom:20px; display:inline-block; padding:8px 15px; background:#4a6fdc; color:#fff; border-radius:5px; text-decoration:none; }
.add-btn:hover { background:#6a11cb; }
</style>
</head>
<body>

<h2>Manage Exams</h2>
<a href="admin_dashboard.php" class="back">← Back to Dashboard</a>
<a href="admin_add_exam.php" class="add-btn">+ Add New Exam</a>

<table>
    <tr>
        <th>ID</th>
        <th>Course ID</th>
        <th>Exam Name</th>
        <th>Duration</th>
        <th>Total Questions</th>
        <th>Created At</th>
        <th>Actions</th>
    </tr>
    <?php if($exams->num_rows > 0): ?>
        <?php while($row = $exams->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['course_id']; ?></td>
                <td><?php echo htmlspecialchars($row['exam_name']); ?></td>
                <td><?php echo $row['duration']; ?> min</td>
                <td><?php echo $row['total_questions']; ?></td>
                <td><?php echo $row['created_at']; ?></td>
                <td>
                    <a href="admin_edit_exam.php?id=<?php echo $row['id']; ?>">Edit</a> | 
                    <a href="admin_exams.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this exam?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="7" style="text-align:center;">No exams found</td></tr>
    <?php endif; ?>
</table>

</body>
</html>
