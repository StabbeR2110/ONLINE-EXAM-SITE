<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['confirm_logout'])) {
        session_destroy();
        header("Location: index.php");
        exit();
    } elseif (isset($_POST['cancel_logout'])) {
        header("Location: dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Online Exam System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

        .logout-container {
            width: 100%;
            max-width: 500px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            text-align: center;
        }

        .logout-header {
            background: #4a6fdc;
            color: white;
            padding: 30px 20px;
        }

        .logout-header i {
            font-size: 60px;
            margin-bottom: 15px;
            color: #fff;
            background: #5d7de0;
            width: 100px;
            height: 100px;
            line-height: 100px;
            border-radius: 50%;
            text-align: center;
            display: inline-block;
        }

        .logout-header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .logout-header p {
            font-size: 16px;
            opacity: 0.9;
        }

        .logout-content {
            padding: 30px;
        }

        .logout-message {
            margin-bottom: 25px;
            font-size: 18px;
            color: #555;
            line-height: 1.6;
        }

        .user-info {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .user-info i {
            color: #4a6fdc;
            font-size: 18px;
        }

        .user-info span {
            font-weight: 500;
            color: #333;
        }

        .button-group {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .btn {
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-confirm {
            background: #e74c3c;
            color: white;
            flex: 1;
        }

        .btn-confirm:hover {
            background: #c0392b;
        }

        .btn-cancel {
            background: #ecf0f1;
            color: #7f8c8d;
            flex: 1;
        }

        .btn-cancel:hover {
            background: #dde4e6;
            color: #34495e;
        }

        .logout-footer {
            padding: 20px;
            background: #f5f7ff;
            border-top: 1px solid #eee;
            font-size: 14px;
            color: #7f8c8d;
        }

        .countdown {
            font-weight: 600;
            color: #e74c3c;
            font-size: 16px;
        }

        @media (max-width: 500px) {
            .button-group {
                flex-direction: column;
            }
            
            .logout-header h1 {
                font-size: 24px;
            }
            
            .logout-header i {
                width: 80px;
                height: 80px;
                line-height: 80px;
                font-size: 40px;
            }
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <div class="logout-header">
            <i class="fas fa-sign-out-alt"></i>
            <h1>Logout from Exam System</h1>
            <p>Are you sure you want to leave?</p>
        </div>
        
        <div class="logout-content">
            <div class="logout-message">
                You are currently logged in as:
            </div>
            
            <div class="user-info">
                <i class="fas fa-user"></i>
                <span><?php echo isset($_SESSION['name']) ? $_SESSION['name'] : 'User'; ?></span>
            </div>
            
            <form method="POST" id="logoutForm">
                <div class="button-group">
                    <button type="submit" name="confirm_logout" class="btn btn-confirm">
                        <i class="fas fa-check-circle"></i> Yes, Logout
                    </button>
                    <button type="submit" name="cancel_logout" class="btn btn-cancel">
                        <i class="fas fa-times-circle"></i> Cancel
                    </button>
                </div>
            </form>
        </div>
        
        <div class="logout-footer">
            <p>You will be redirected to the login page in <span id="countdown" class="countdown">10</span> seconds</p>
        </div>
    </div>

    <script>
        // Countdown timer for automatic logout
        let seconds = 10;
        const countdownElement = document.getElementById('countdown');
        const countdownInterval = setInterval(function() {
            seconds--;
            countdownElement.textContent = seconds;
            
            if (seconds <= 0) {
                clearInterval(countdownInterval);
                document.getElementById('logoutForm').submit();
            }
        }, 1000);
        
        // Cancel countdown if user interacts with the page
        document.addEventListener('click', function() {
            clearInterval(countdownInterval);
            countdownElement.textContent = '0';
            countdownElement.parentElement.style.display = 'none';
        });
        
        document.addEventListener('keypress', function() {
            clearInterval(countdownInterval);
            countdownElement.textContent = '0';
            countdownElement.parentElement.style.display = 'none';
        });
    </script>
</body>
</html>