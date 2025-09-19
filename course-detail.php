<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "No course selected.";
    exit();
}

$course_id = $_GET['id'];

$sql = "SELECT * FROM courses WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $course_id);
$stmt->execute();
$result = $stmt->get_result();
$course = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $course['course_name']; ?></title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #1f1c2c, #928DAB);
            color: #fff;
            margin: 0;
            padding: 40px;
        }
        .course-detail {
            max-width: 700px;
            margin: auto;
            background: rgba(255,255,255,0.05);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
        }
        h2 {
            font-size: 32px;
            margin-bottom: 15px;
            color: #ffcc70;
        }
        p {
            font-size: 18px;
            line-height: 1.6;
        }
        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background: #ffcc70;
            color: #000;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="course-detail">
        <h2><?php echo $course['course_name']; ?></h2>
        <p><strong>Instructor:</strong> <?php echo $course['instructor']; ?></p>
        <p><strong>Duration:</strong> <?php echo $course['duration']; ?></p>
        <p><strong>Description:</strong> <?php echo $course['description']; ?></p>
        <a href="mycourses.php" class="back-btn">⬅ Back to My Courses</a>
    </div>
</body>
</html>
