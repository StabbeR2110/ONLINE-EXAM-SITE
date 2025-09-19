<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: admin_login.php");
    exit();
}

include "db.php";

// Delete user if requested
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: admin_users.php");
    exit();
}

// Fetch all users
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Users</title>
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

<h2>Manage Users</h2>
<a href="admin_dashboard.php" class="back">← Back to Dashboard</a>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Actions</th>
    </tr>
    <?php if($users->num_rows > 0): ?>
        <?php while($row = $users->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td>
                    <a href="admin_users.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this user?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="4" style="text-align:center;">No users found</td></tr>
    <?php endif; ?>
</table>

</body>
</html>
