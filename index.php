<?php
session_start();
include "db.php"; // your DB connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            // Check if user is admin (adjust according to your DB structure)
            if (isset($user['role']) && $user['role'] === 'admin') {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['name'] = $user['name'];
                $_SESSION['user_id'] = $user['id'];

                header("Location: admin.php"); // redirect admins to admin panel
                exit();
            } else {
                // Regular user login
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];

                header("Location: dashboard.php"); // redirect regular users to dashboard
                exit();
            }
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "No account found with this email!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Login - Online Exam System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .container {
        width: 100%;
        max-width: 450px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        overflow: hidden;
    }

    .header {
        background: #4a6fdc;
        color: white;
        text-align: center;
        padding: 25px 20px;
    }

    .header h1 {
        font-size: 24px;
        margin-bottom: 5px;
    }

    .header p {
        font-size: 14px;
        opacity: 0.9;
    }

    .header i {
        font-size: 40px;
        margin-bottom: 15px;
        color: #fff;
        background: #5d7de0;
        width: 80px;
        height: 80px;
        line-height: 80px;
        border-radius: 50%;
        text-align: center;
    }

    .form-container {
        padding: 25px 30px;
    }

    .input-group {
        margin-bottom: 20px;
        position: relative;
    }

    .input-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #444;
        font-size: 14px;
    }

    .input-group input {
        width: 100%;
        padding: 14px 15px 14px 45px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 15px;
        transition: all 0.3s;
    }

    .input-group input:focus {
        outline: none;
        border-color: #4a6fdc;
        box-shadow: 0 0 0 2px rgba(74, 111, 220, 0.2);
    }

    .input-group i {
        position: absolute;
        left: 15px;
        top: 40px;
        color: #777;
    }

    button {
        width: 100%;
        padding: 14px;
        background: #4a6fdc;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s;
    }

    button:hover {
        background: #3b5fc7;
    }

    .register-link {
        text-align: center;
        margin-top: 20px;
        font-size: 14px;
        color: #666;
    }

    .register-link a {
        color: #4a6fdc;
        text-decoration: none;
        font-weight: 600;
    }

    .register-link a:hover {
        text-decoration: underline;
    }

    .error-message {
        background: #ffebee;
        color: #d32f2f;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        display: <?php echo isset($error) ? 'block' : 'none'; ?>;
    }

    .remember-forgot {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .remember {
        display: flex;
        align-items: center;
    }

    .remember input {
        margin-right: 8px;
    }

    .forgot-password {
        color: #4a6fdc;
        text-decoration: none;
    }

    .forgot-password:hover {
        text-decoration: underline;
    }

    @media (max-width: 500px) {
        .container {
            max-width: 100%;
        }
        
        .form-container {
            padding: 20px;
        }
        
        .remember-forgot {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
    }
</style>
</head>
<body>
    <div class="container">
        <div class="header">
            <i class="fas fa-graduation-cap"></i>
            <h1>Welcome Back</h1>
            <p>Sign in to continue to your exam dashboard</p>
        </div>
        
        <div class="form-container">
            <div class="error-message" id="errorMessage">
                <?php if(isset($error)) echo htmlspecialchars($error); ?>
            </div>
            
            <form method="POST" id="loginForm">
                <div class="input-group">
                    <label for="email">Email Address</label>
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>
                
                <div class="input-group">
                    <label for="password">Password</label>
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
                
                <div class="remember-forgot">
                    <label class="remember">
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                    <a href="forgot-password.php" class="forgot-password">Forgot Password?</a>
                </div>
                
                <button type="submit">Login</button>
            </form>
            
            <div class="register-link">
                Don't have an account? <a href="register.php">Register now</a>
            </div>
        </div>
    </div>

    <script>
        // Simple form validation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const errorDiv = document.getElementById('errorMessage');
            
            if (!email || !password) {
                e.preventDefault();
                errorDiv.textContent = 'Please fill in all fields';
                errorDiv.style.display = 'block';
            }
        });
    </script>
</body>
</html>
