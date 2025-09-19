<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT c.id, c.course_name, c.description, c.instructor, c.duration, e.enrolled_at 
        FROM enrollments e
        JOIN courses c ON e.course_id = c.id
        WHERE e.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Courses</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #1f1c2c, #928DAB);
            margin: 0;
            padding: 0;
            color: #fff;
        }
        h2 {
            text-align: center;
            margin-top: 30px;
            font-size: 36px;
            color: #fff;
            text-shadow: 0 4px 10px rgba(0,0,0,0.5);
        }
        .course-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            padding: 40px;
            max-width: 1200px;
            margin: auto;
        }
        .course-card {
            background: linear-gradient(145deg, #4b4b70, #2d2d40);
            color: #fff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 10px 10px 20px rgba(0,0,0,0.4), -5px -5px 15px rgba(255,255,255,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            display: block;
        }
        .course-card:hover {
            transform: translateY(-10px) rotateY(10deg);
            box-shadow: 20px 20px 30px rgba(0,0,0,0.6), -10px -10px 20px rgba(255,255,255,0.1);
        }
        .course-card h3 {
            margin: 0;
            font-size: 24px;
            color: #ffcc70;
        }
        .course-card p {
            margin: 10px 0;
            font-size: 16px;
            color: #ddd;
        }
        .course-card span {
            display: inline-block;
            margin-top: 10px;
            padding: 6px 14px;
            background: #ffcc70;
            color: #000;
            border-radius: 12px;
            font-weight: bold;
            font-size: 14px;
        }
        .footer {
            text-align: center;
            padding: 20px;
            margin-top: 30px;
            background: rgba(255,255,255,0.1);
            border-top: 1px solid rgba(255,255,255,0.3);
        }
    </style>
</head>
<body>
    <h2>🎓 My Courses</h2>
    <div class="course-container">
        <?php while ($row = $result->fetch_assoc()) { ?>
            <a href="course_detail.php?id=<?php echo $row['id']; ?>" class="course-card">
                <h3><?php echo $row['course_name']; ?></h3>
                <p><strong>Instructor:</strong> <?php echo $row['instructor']; ?></p>
                <p><strong>Duration:</strong> <?php echo $row['duration']; ?></p>
                <p><?php echo $row['description']; ?></p>
                <span>Enrolled: <?php echo date("d M Y", strtotime($row['enrolled_at'])); ?></span>
            </a>
        <?php } ?>
    </div>
    <div class="footer">
        © <?php echo date("Y"); ?> MyCourses. All Rights Reserved.
    </div>
</body>
</html>
