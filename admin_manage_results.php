<?php
session_start();
include "db.php"; // database connection

// Check admin login
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: admin_login.php");
    exit();
}

// Handle delete result
if(isset($_GET['delete_id'])){
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM results WHERE id=?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin_manage_results.php");
    exit();
}

// Fetch all results with user and exam info
$query = "SELECT r.id, r.user_id, r.exam_id, r.marks, r.status, r.created_at,
                 u.name as student_name, e.exam_name
          FROM results r
          JOIN users u ON r.user_id = u.id
          JOIN exams e ON r.exam_id = e.id
          ORDER BY r.created_at DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Results - Admin</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background:#f0f4ff; margin:0; padding:0;}
.container { max-width: 1200px; margin:50px auto; background:white; padding:30px; border-radius:12px; box-shadow:0 5px 20px rgba(0,0,0,0.1);}
h1 { text-align:center; color:#4a6fdc; margin-bottom:30px;}
table { width:100%; border-collapse:collapse; }
table th, table td { padding:12px; border:1px solid #ddd; text-align:center;}
table th { background:#4a6fdc; color:white;}
a.btn { padding:6px 12px; text-decoration:none; border-radius:6px; font-size:14px;}
a.btn-delete { background:#e74c3c; color:white;}
a.btn-delete:hover { background:#c0392b;}
a.btn-view { background:#27ae60; color:white;}
a.btn-view:hover { background:#1e8449;}
.status-passed { color:#27ae60; font-weight:bold;}
.status-failed { color:#e74c3c; font-weight:bold;}
</style>
</head>
<body>
<div class="container">
    <h1>Manage Exam Results</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>Exam Name</th>
            <th>Marks</th>
            <th>Status</th>
            <th>Date Taken</th>
            <th>Actions</th>
        </tr>
        <?php if($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['exam_name']); ?></td>
                    <td><?php echo $row['marks']; ?></td>
                    <td class="status-<?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td>
                        <a href="admin_view_result.php?id=<?php echo $row['id']; ?>" class="btn btn-view">View</a>
                        <a href="admin_manage_results.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure to delete this result?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7">No results found.</td></tr>
        <?php endif; ?>
    </table>
</div>
</body>
</html>
