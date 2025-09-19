<?php
session_start();
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true){
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<style>
body{font-family:'Segoe UI',sans-serif;background:#f0f4ff;margin:0;padding:0;}
.container{max-width:1200px;margin:50px auto;padding:20px;}
h1{text-align:center;color:#4a6fdc;margin-bottom:40px;}
.dashboard{display:flex;flex-wrap:wrap;justify-content:center;gap:30px;}
.card{width:250px;height:150px;background:#fff;border-radius:15px;box-shadow:0 15px 30px rgba(0,0,0,0.1);display:flex;justify-content:center;align-items:center;flex-direction:column;transition:0.5s;transform-style:preserve-3d;cursor:pointer;}
.card:hover{transform:rotateY(20deg) rotateX(10deg) scale(1.05);box-shadow:0 20px 40px rgba(0,0,0,0.2);}
.card h3{color:#4a6fdc;margin-bottom:10px;}
.card a{text-decoration:none;color:#34495e;font-weight:600;}
.logout{position:absolute;top:20px;right:30px;padding:10px 20px;background:#e74c3c;color:white;border-radius:8px;text-decoration:none;}
.logout:hover{background:#c0392b;}
</style>
</head>
<body>
<a href="admin_logout.php" class="logout">Logout</a>
<div class="container">
<h1>Welcome, <?php echo $_SESSION['admin_name']; ?></h1>
<div class="dashboard">
<div class="card">
<h3>Manage Users</h3>
<a href="admin_manage_users.php">Go</a>
</div>
<div class="card">
<h3>Manage Exams</h3>
<a href="admin_manage_exams.php">Go</a>
</div>
<div class="card">
<h3>Manage Results</h3>
<a href="admin_manage_results.php">Go</a>
</div>
<div class="card">
<h3>Manage Certificates</h3>
<a href="admin_manage_certificates.php">Go</a>
</div>
</div>
</div>
</body>
</html>
