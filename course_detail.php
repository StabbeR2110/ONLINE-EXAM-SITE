<?php
include 'db.php';

if (!isset($_GET['id'])) {
    die("Course ID not provided.");
}

$course_id = intval($_GET['id']); // secure

$sql = "SELECT * FROM courses WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $course_id);
$stmt->execute();
$result = $stmt->get_result();
$course = $result->fetch_assoc();

if (!$course) {
    die("Course not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $course['course_name']; ?></title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #232526, #414345);
            margin: 0;
            padding: 0;
            color: #fff;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            background: rgba(0,0,0,0.6);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
        }
        h2 {
            font-size: 32px;
            margin-bottom: 20px;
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
            font-weight: bold;
            text-decoration: none;
            border-radius: 12px;
        }
        .back-btn:hover {
            background: #e6b85c;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><?php echo $course['course_name']; ?></h2>
        <p><strong>Instructor:</strong> <?php echo $course['instructor']; ?></p>
        <p><strong>Duration:</strong> <?php echo $course['duration']; ?></p>
        <p><?php echo $course['description']; ?></p>
        <a href="mycourse.php" class="back-btn">⬅ Back to My Courses</a>
    </div>
</body>
</html>
