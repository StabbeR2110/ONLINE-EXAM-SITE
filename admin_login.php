<?php
session_start();
include "db.php";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admins WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $admin = $result->fetch_assoc();
        if(password_verify($password, $admin['password'])){
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_name'] = $admin['name'];
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Admin not found!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{height:100vh;display:flex;justify-content:center;align-items:center;background:linear-gradient(135deg,#74ebd5,#ACB6E5);}
.login-box{width:350px;padding:40px;background:#fff;border-radius:15px;box-shadow:0 20px 40px rgba(0,0,0,0.2);text-align:center;}
.login-box h2{margin-bottom:30px;color:#333;font-weight:700;font-size:26px;}
.login-box input[type="email"],
.login-box input[type="password"]{width:100%;padding:15px;margin-bottom:20px;border:2px solid #eee;border-radius:10px;font-size:16px;}
.login-box input[type="submit"]{width:100%;padding:15px;background:linear-gradient(135deg,#4a6fdc,#6a11cb);border:none;border-radius:10px;color:#fff;font-weight:600;font-size:16px;cursor:pointer;transition:0.3s;}
.login-box input[type="submit"]:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(74,111,220,0.5);}
.error{color:#e74c3c;margin-bottom:20px;font-weight:500;text-align:left;}
</style>
</head>
<body>
<div class="login-box">
<h2>Admin Login</h2>
<?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
<form method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<input type="submit" name="login" value="Login">
</form>
</div>
</body>
</html>
