<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin_logged_in'])){
    header("Location: admin_login.php");
    exit();
}

// Delete certificate
if(isset($_GET['delete_id'])){
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM certificates WHERE id=?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin_manage_certificates.php");
    exit();
}

// Fetch all certificates
$query = "SELECT c.id, c.user_id, c.exam_id, c.certificate_code, c.created_at,
                 u.name as student_name, e.exam_name
          FROM certificates c
          JOIN users u ON c.user_id = u.id
          JOIN exams e ON c.exam_id = e.id
          ORDER BY c.created_at DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Manage Certificates</title>
<style>
body{font-family:'Segoe UI',sans-serif;background:#f0f4ff;padding:30px;}
table{width:100%;border-collapse:collapse;background:white;border-radius:12px;overflow:hidden;box-shadow:0 5px 20px rgba(0,0,0,0.1);}
th,td{padding:12px;border:1px solid #ddd;text-align:center;}
th{background:#4a6fdc;color:white;}
a.btn{padding:6px 12px;text-decoration:none;border-radius:6px;font-size:14px;}
.btn-delete{background:#e74c3c;color:white;}
.btn-delete:hover{background:#c0392b;}
.btn-view{background:#27ae60;color:white;}
.btn-view:hover{background:#1e8449;}
</style>
</head>
<body>
<h1>Manage Certificates</h1>
<table>
<tr>
    <th>ID</th>
    <th>Student</th>
    <th>Exam</th>
    <th>Certificate Code</th>
    <th>Date</th>
    <th>Actions</th>
</tr>
<?php if($result->num_rows>0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
        <td><?php echo htmlspecialchars($row['exam_name']); ?></td>
        <td><?php echo htmlspecialchars($row['certificate_code']); ?></td>
        <td><?php echo $row['created_at']; ?></td>
        <td>
            <a href="certificate.php?user_id=<?php echo $row['user_id']; ?>&exam_id=<?php echo $row['exam_id']; ?>" target="_blank" class="btn btn-view">View</a>
            <a href="admin_manage_certificates.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
<tr><td colspan="6">No certificates found.</td></tr>
<?php endif; ?>
</table>
</body>
</html>
