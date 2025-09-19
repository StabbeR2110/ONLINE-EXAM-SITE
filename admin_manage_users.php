<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true){
    header("Location: admin_login.php");
    exit();
}

// Delete user
if(isset($_GET['delete_id'])){
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i",$delete_id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin_manage_users.php");
    exit();
}

// Fetch all users
$result = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Manage Users</title>
<style>
body{font-family:'Segoe UI',sans-serif;background:#f0f4ff;margin:0;padding:0;}
.container{max-width:1200px;margin:50px auto;background:white;padding:30px;border-radius:12px;box-shadow:0 5px 20px rgba(0,0,0,0.1);}
h1{text-align:center;color:#4a6fdc;margin-bottom:30px;}
table{width:100%;border-collapse:collapse;}
table th, table td{padding:12px;border:1px solid #ddd;text-align:center;}
table th{background:#4a6fdc;color:white;}
a.btn{padding:6px 12px;text-decoration:none;border-radius:6px;font-size:14px;}
a.btn-delete{background:#e74c3c;color:white;}
a.btn-delete:hover{background:#c0392b;}
a.btn-edit{background:#27ae60;color:white;}
a.btn-edit:hover{background:#1e8449;}
</style>
</head>
<body>
<div class="container">
<h1>Manage Users</h1>
<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Actions</th>
</tr>
<?php if($result->num_rows>0): ?>
<?php while($row=$result->fetch_assoc()): ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><?php echo htmlspecialchars($row['email']); ?></td>
<td>
<a href="admin_edit_user.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">Edit</a>
<a href="admin_manage_users.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure?');">Delete</a>
</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="4">No users found.</td></tr>
<?php endif; ?>
</table>
</div>
</body>
</html>
