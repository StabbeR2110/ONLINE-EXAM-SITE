<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: admin_login.php");
    exit();
}

include "db.php";

// Delete certificate
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM certificates WHERE id=$id");
    header("Location: admin_certificates.php");
    exit();
}

// Fetch all certificates
$certificates = $conn->query("
    SELECT c.id, u.name AS user_name, e.name AS exam_name, c.certificate_link
    FROM certificates c
    LEFT JOIN users u ON c.user_id = u.id
    LEFT JOIN exams e ON c.exam_id = e.id
    ORDER BY c.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Certificates</title>
<style>
body { font-family:'Segoe UI',sans-serif; background:#f0f2f5; margin:0; padding:20px; }
h2 { text-align:center; margin-bottom:20px; }
table { width:100%; border-collapse: collapse; background:#fff; border-radius:10px; overflow:hidden; box-shadow:0 5px 15px rgba(0,0,0,0.1);}
th, td { padding:12px; text-align:left; border-bottom:1px solid #ddd;}
th { background: linear-gradient(135deg,#4a6fdc,#6a11cb); color:#fff;}
tr:hover { background:#f1f1f1; }
a { color:#e74c3c; text-decoration:none; }
a:hover { text-decoration:underline; }
.back { margin-bottom:20px; display:inline-block; }
</style>
</head>
<body>

<h2>Manage Certificates</h2>
<a href="admin_dashboard.php" class="back">← Back to Dashboard</a>

<table>
    <tr>
        <th>ID</th>
        <th>User</th>
        <th>Exam</th>
        <th>Certificate</th>
        <th>Actions</th>
    </tr>
    <?php if($certificates->num_rows > 0): ?>
        <?php while($row = $certificates->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                <td><?php echo htmlspecialchars($row['exam_name']); ?></td>
                <td>
                    <?php if($row['certificate_link']): ?>
                        <a href="<?php echo $row['certificate_link']; ?>" target="_blank">View</a>
                    <?php else: ?>
                        N/A
                    <?php endif; ?>
                </td>
                <td>
                    <a href="admin_certificates.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this certificate?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="5" style="text-align:center;">No certificates found</td></tr>
    <?php endif; ?>
</table>

</body>
</html>
