<?php
session_start();
include 'db.php'; // your database connection

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch all results with user info
$sql = "SELECT r.id, u.name as user_name, u.email as user_email, r.exam_name, r.course_name, r.score, r.passing_score, r.date_taken
        FROM results r
        JOIN users u ON r.user_id = u.id
        ORDER BY r.date_taken DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Results - Admin Panel</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body{font-family:'Segoe UI',sans-serif;background:#f0f4ff;margin:0;padding:0;}
.container{max-width:1200px;margin:50px auto;padding:20px;}
h1{color:#4a6fdc;margin-bottom:30px;text-align:center;}
table{width:100%;border-collapse:collapse;background:white;box-shadow:0 5px 20px rgba(0,0,0,0.1);}
table th, table td{padding:12px 15px;text-align:left;border-bottom:1px solid #ddd;}
table th{background:#4a6fdc;color:white;}
table tr:hover{background:#f1f1f1;}
.btn{padding:6px 12px;border:none;border-radius:5px;color:white;text-decoration:none;cursor:pointer;}
.btn-view{background:#27ae60;}
.btn-delete{background:#e74c3c;}
.btn-view:hover{background:#219150;}
.btn-delete:hover{background:#c0392b;}
</style>
</head>
<body>
<div class="container">
<h1>Manage Exam Results</h1>
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>User Name</th>
            <th>Email</th>
            <th>Exam Name</th>
            <th>Course Name</th>
            <th>Score</th>
            <th>Passing Score</th>
            <th>Date Taken</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php if($result->num_rows > 0): 
        $i=1;
        while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo htmlspecialchars($row['user_name']); ?></td>
            <td><?php echo htmlspecialchars($row['user_email']); ?></td>
            <td><?php echo htmlspecialchars($row['exam_name']); ?></td>
            <td><?php echo htmlspecialchars($row['course_name']); ?></td>
            <td><?php echo $row['score']; ?>%</td>
            <td><?php echo $row['passing_score']; ?>%</td>
            <td><?php echo $row['date_taken']; ?></td>
            <td>
                <a href="admin_view_result.php?id=<?php echo $row['id']; ?>" class="btn btn-view"><i class="fas fa-eye"></i> View</a>
                <a href="admin_delete_result.php?id=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i> Delete</a>
            </td>
        </tr>
    <?php endwhile; else: ?>
        <tr><td colspan="9" style="text-align:center;">No results found.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
</body>
</html>
