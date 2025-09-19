<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

// Simulated user data (replace with DB query)
$user = [
    'name' => $_SESSION['name'],
    'email' => $_SESSION['email'] ?? 'user@example.com'
];

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // Handle profile update
    if(isset($_POST['update_profile'])){
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        if($name && $email){
            $user['name'] = $name;
            $user['email'] = $email;
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
            $success = "Profile updated successfully!";
        } else {
            $error = "Name and email cannot be empty.";
        }
    }

    // Handle password change
    if(isset($_POST['change_password'])){
        $old = $_POST['old_password'];
        $new = $_POST['new_password'];
        $confirm = $_POST['confirm_password'];

        // Dummy password check (replace with DB verification)
        $current_password = '123456';
        if($old !== $current_password){
            $error = "Old password is incorrect.";
        } elseif($new !== $confirm){
            $error = "New passwords do not match.";
        } else {
            // Update password in DB here
            $success = "Password changed successfully!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Settings</title>
<style>
body{font-family:'Segoe UI';background:#f5f7ff;color:#34495e;padding:30px;}
.container{max-width:600px;margin:auto;background:white;padding:30px;border-radius:12px;box-shadow:0 5px 20px rgba(0,0,0,0.1);}
h1{color:#4a6fdc;margin-bottom:20px;}
label{display:block;margin:10px 0 5px;}
input{width:100%;padding:10px;margin-bottom:15px;border:1px solid #ccc;border-radius:6px;}
button{padding:10px 20px;background:#4a6fdc;color:white;border:none;border-radius:6px;cursor:pointer;}
button:hover{background:#3b5fc7;}
.success{color:#27ae60;margin-bottom:15px;}
.error{color:#e74c3c;margin-bottom:15px;}
</style>
</head>
<body>
<div class="container">
    <h1>Account Settings</h1>

    <?php if($success) echo "<div class='success'>$success</div>"; ?>
    <?php if($error) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <h2>Update Profile</h2>
        <label>Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        <button type="submit" name="update_profile">Update Profile</button>
    </form>

    <hr style="margin:30px 0;">

    <form method="POST">
        <h2>Change Password</h2>
        <label>Old Password</label>
        <input type="password" name="old_password" required>
        <label>New Password</label>
        <input type="password" name="new_password" required>
        <label>Confirm New Password</label>
        <input type="password" name="confirm_password" required>
        <button type="submit" name="change_password">Change Password</button>
    </form>
</div>
</body>
</html>
